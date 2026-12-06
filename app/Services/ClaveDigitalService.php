<?php

namespace App\Services;

use App\Models\ClaveDigital;
use App\Models\Pago;
use App\Models\ProductoVarianteCompra;
use App\Models\Sucursal;
use App\Models\Inventario;
use App\Models\DetalleVenta;
use DomainException;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Builder;

class ClaveDigitalService
{
    /** Formato válido de una clave ya normalizada (mayúsculas, números y guiones). */
    private const PATRON = '/^[A-Z0-9\-]{5,100}$/';

    /**
     * Estados de venta que permiten ver la licencia (confirmar con el integrante 4).
     * Según los seeders: 2, 3 y 4 son ventas válidas.
     */
    public const ESTADOS_VENTA_ENTREGABLES = [2, 3, 4];

    /* ---------------------------------------------------------------
     |  Carga masiva
     * ------------------------------------------------------------- */

    /**
     * Carga un lote de claves para una variante digital en una sucursal.
     * Devuelve un resumen; no devuelve los códigos.
     */
    public function cargarLote(int $varianteId, int $sucursalId, string|array $entrada): array
    {
        $variante = ProductoVarianteCompra::find($varianteId);

        if (! $variante) {
            throw new DomainException('La variante no existe.');
        }
        if ((int) $variante->formato !== 2) {
            throw new DomainException('Solo se pueden cargar claves a variantes digitales.');
        }
        if (! Sucursal::whereKey($sucursalId)->exists()) {
            throw new DomainException('La sucursal no existe.');
        }

        $crudos = $this->extraerCodigos($entrada);

        $validos = [];          // hash => código normalizado
        $invalidos = 0;
        $repetidosEnLote = 0;

        foreach ($crudos as $crudo) {
            $codigo = strtoupper($crudo);

            if (! preg_match(self::PATRON, $codigo)) {
                $invalidos++;
                continue;
            }

            $hash = hash('sha256', $codigo);

            if (isset($validos[$hash])) {
                $repetidosEnLote++;
                continue;
            }

            $validos[$hash] = $codigo;
        }

        // Duplicados contra la base de datos (el hash es único en toda la tabla)
        $existentes = [];
        foreach (array_chunk(array_keys($validos), 500) as $grupo) {
            $existentes = array_merge(
                $existentes,
                ClaveDigital::whereIn('codigo_hash', $grupo)->pluck('codigo_hash')->all()
            );
        }

        $nuevos = array_diff_key($validos, array_flip($existentes));
        $insertados = 0;

        DB::transaction(function () use ($nuevos, $varianteId, $sucursalId, &$insertados) {
            foreach (array_chunk($nuevos, 500, true) as $grupo) {
                $filas = [];

                foreach ($grupo as $codigo) {
                    $filas[] = ClaveDigital::desdeCodigo($codigo, [
                        'producto_variante_id' => $varianteId,
                        'sucursal_id' => $sucursalId,
                    ])->getAttributes() + ['created_at' => now()];
                }

                // insertOrIgnore: si otra carga insertó el mismo hash al mismo tiempo, no falla.
                $insertados += ClaveDigital::query()->insertOrIgnore($filas);
            }
        });
        $this->sincronizarInventario($varianteId, $sucursalId);
        return [
            'recibidos' => count($crudos),
            'insertados' => $insertados,
            'invalidos' => $invalidos,
            'repetidos_en_lote' => $repetidosEnLote,
            'ya_existentes' => count($existentes) + (count($nuevos) - $insertados),
        ];
    }

    /** Separa por saltos de línea, comas, punto y coma o espacios. */
    private function extraerCodigos(string|array $entrada): array
    {
        $texto = is_array($entrada) ? implode("\n", $entrada) : $entrada;

        return preg_split('/[\s,;]+/', $texto, -1, PREG_SPLIT_NO_EMPTY);
    }

    /* ---------------------------------------------------------------
     |  Servicios para el checkout
     * ------------------------------------------------------------- */

    public function disponibles(int $varianteId, int $sucursalId): int
    {
        return ClaveDigital::disponibles()
            ->where('producto_variante_id', $varianteId)
            ->where('sucursal_id', $sucursalId)
            ->count();
    }

    /**
     * Reserva $cantidad claves para un detalle de venta.
     * Debe llamarse DENTRO de la transacción del checkout: si algo falla después,
     * el rollback devuelve las claves a "Disponible" automáticamente.
     */
    public function asignar(int $varianteId, int $sucursalId, int $detalleVentaId, int $cantidad = 1): Collection
    {
        if ($cantidad < 1) {
            throw new DomainException('La cantidad debe ser al menos 1.');
        }

        return DB::transaction(function () use ($varianteId, $sucursalId, $detalleVentaId, $cantidad) {
            // Idempotente: si el detalle ya tiene claves (petición repetida), se devuelven las mismas.
            $yaAsignadas = ClaveDigital::where('venta_detalle_id', $detalleVentaId)->get();
            if ($yaAsignadas->isNotEmpty()) {
                return $yaAsignadas;
            }

            // lockForUpdate: otra transacción que pida las mismas claves espera hasta que esta termine.
            $claves = ClaveDigital::disponibles()
                ->where('producto_variante_id', $varianteId)
                ->where('sucursal_id', $sucursalId)
                ->orderBy('id')
                ->limit($cantidad)
                ->lockForUpdate()
                ->get();

            if ($claves->count() < $cantidad) {
                throw new DomainException('No hay claves digitales suficientes para la variante #'.$varianteId.'.');
            }

            foreach ($claves as $clave) {
                $clave->update([
                    'estado' => ClaveDigital::VENDIDA,
                    'venta_detalle_id' => $detalleVentaId,
                    'fecha_venta' => now(),
                ]);
            }
            $this->sincronizarInventario($varianteId, $sucursalId);
            return $claves;
        });
    }

    /** Devuelve a "Disponible" las claves de un detalle que no han sido reveladas. */
    public function liberar(int $detalleVentaId): int
    {
    $consulta = ClaveDigital::where('venta_detalle_id', $detalleVentaId)
        ->where('estado', ClaveDigital::VENDIDA)
        ->whereNull('revelada_at');

    $pares = (clone $consulta)->get(['producto_variante_id', 'sucursal_id'])
        ->unique(fn ($c) => $c->producto_variante_id.'-'.$c->sucursal_id);

    $n = $consulta->update([
        'estado' => ClaveDigital::DISPONIBLE,
        'venta_detalle_id' => null,
        'fecha_venta' => null,
    ]);

    foreach ($pares as $p) {
        if ($p->sucursal_id) {
            $this->sincronizarInventario($p->producto_variante_id, $p->sucursal_id);
        }
    }

    return $n;
    }

        /* ---------------------------------------------------------------
     |  Bóveda del cliente
     * ------------------------------------------------------------- */

    /** Consulta base: licencias vendidas, con pago aprobado y venta habilitada, de UN usuario. */
    private function consultaLicencias(int $usuarioId): Builder
    {
        return ClaveDigital::query()
            ->where('estado', ClaveDigital::VENDIDA)
            ->whereHas('detalleVenta.venta', function ($venta) use ($usuarioId) {
                $venta->where('usuario_id', $usuarioId)
                    ->whereIn('estado', self::ESTADOS_VENTA_ENTREGABLES)
                    ->whereHas('pagos', fn ($pago) => $pago->where('estado', Pago::APROBADO));
            });
    }

    /** Listado de la bóveda. NO selecciona el código cifrado. */
    public function licenciasDeUsuario(int $usuarioId): Collection
    {
        return $this->consultaLicencias($usuarioId)
            ->select(['id', 'producto_variante_id', 'sucursal_id', 'venta_detalle_id', 'estado', 'fecha_venta', 'revelada_at'])
            ->with(['productoVariante.producto', 'productoVariante.plataforma'])
            ->orderByDesc('fecha_venta')
            ->orderByDesc('id')
            ->get();
    }

    /**
     * Descifra una licencia SOLO si es del usuario, está pagada y habilitada.
     * Registra la primera revelación.
     */
    public function revelar(int $usuarioId, int $claveId): string
    {
        $clave = $this->consultaLicencias($usuarioId)->whereKey($claveId)->first();

        if (! $clave) {
            throw new DomainException('La licencia no existe o no está habilitada.');
        }

        if ($clave->revelada_at === null) {
            ClaveDigital::whereKey($clave->id)->whereNull('revelada_at')->update(['revelada_at' => now()]);
        }

        return $clave->descifrar();
    }

    public function sincronizarInventario(int $varianteId, int $sucursalId): void
    {
        $disponibles = ClaveDigital::disponibles()
        ->where('producto_variante_id', $varianteId)
        ->where('sucursal_id', $sucursalId)
        ->count();

        Inventario::updateOrCreate(
        ['sucursal_id' => $sucursalId, 'producto_variante_id' => $varianteId],
        ['stock' => $disponibles]
        );
    }
    public function juegosFisicosDeUsuario(int $usuarioId)
    {
    return DetalleVenta::query()
        ->whereHas('variante', fn ($q) => $q->where('formato', 1))
        ->whereHas('venta', function ($venta) use ($usuarioId) {
            $venta->where('usuario_id', $usuarioId)
                ->whereIn('estado', self::ESTADOS_VENTA_ENTREGABLES)
                ->whereHas('pagos', fn ($p) => $p->where('estado', Pago::APROBADO));
        })
        ->with('venta')
        ->orderByDesc('id')
        ->get();
    }
}