<?php

namespace App\Services;

use App\Models\ClaveDigital;
use App\Models\Pago;
use App\Models\ProductoVarianteCompra;
use App\Models\Sucursal;
use DomainException;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class ClaveDigitalService
{
    /** Formato válido de una clave ya normalizada (mayúsculas, números y guiones). */
    private const PATRON = '/^[A-Z0-9\-]{5,100}$/';

    
    public const ESTADOS_VENTA_ENTREGABLES = [2, 3, 4];

    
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

        return [
            'recibidos' => count($crudos),
            'insertados' => $insertados,
            'invalidos' => $invalidos,
            'repetidos_en_lote' => $repetidosEnLote,
            'ya_existentes' => count($existentes) + (count($nuevos) - $insertados),
        ];
    }

    private function extraerCodigos(string|array $entrada): array
    {
        $texto = is_array($entrada) ? implode("\n", $entrada) : $entrada;

        return preg_split('/[\s,;]+/', $texto, -1, PREG_SPLIT_NO_EMPTY);
    }

    

    public function disponibles(int $varianteId, int $sucursalId): int
    {
        return ClaveDigital::disponibles()
            ->where('producto_variante_id', $varianteId)
            ->where('sucursal_id', $sucursalId)
            ->count();
    }

    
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

            return $claves;
        });
    }

    /** Devuelve a "Disponible" las claves de un detalle que no han sido reveladas. */
    public function liberar(int $detalleVentaId): int
    {
        return ClaveDigital::where('venta_detalle_id', $detalleVentaId)
            ->where('estado', ClaveDigital::VENDIDA)
            ->whereNull('revelada_at')
            ->update([
                'estado' => ClaveDigital::DISPONIBLE,
                'venta_detalle_id' => null,
                'fecha_venta' => null,
            ]);
    }


    /** Licencias pagadas y habilitadas de un usuario. Los códigos nunca se serializan. */
    public function licenciasDeUsuario(int $usuarioId): Collection
    {
        return ClaveDigital::with('productoVariante.producto')
            ->where('estado', ClaveDigital::VENDIDA)
            ->whereHas('detalleVenta.venta', function ($venta) use ($usuarioId) {
                $venta->where('usuario_id', $usuarioId)
                    ->whereIn('estado', self::ESTADOS_VENTA_ENTREGABLES)
                    ->whereHas('pagos', fn ($pago) => $pago->where('estado', Pago::APROBADO));
            })
            ->orderByDesc('fecha_venta')
            ->get();
    }
}