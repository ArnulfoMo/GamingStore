<?php

namespace App\Services;

use App\Models\Carrito;
use App\Models\DetalleVenta;
use App\Models\MetodoPago;
use App\Models\Pago;
use App\Models\Productos;
use App\Models\Venta;
use App\Models\Sucursal;
use DomainException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use App\Services\FacturacionService;

class CheckoutService
{
    public const TASA_ISV = 0.15;
    public const COSTO_ENVIO = 100.00;

    public const ENVIO = 1;
    public const RETIRO = 2;
    public const DIGITAL = 3;

    public const VENTA_PENDIENTE = 1;
    public const VENTA_PAGADA = 2;
    public const VENTA_EN_PROCESO = 3;
    public const VENTA_CANCELADA = 5;

    public function __construct(
        private InventarioService $inventario,
        private ClaveDigitalService $claves,
        private PrecioPromocionalService $precios,
        private FacturacionService $facturacion
    ) {
    }

    public static function tipoMetodo(MetodoPago $metodo): string
    {
        $nombre = Str::lower($metodo->nombre);

        return match (true) {
            str_contains($nombre, 'tarjeta') => 'tarjeta',
            str_contains($nombre, 'transferencia') => 'transferencia',
            str_contains($nombre, 'paypal') => 'paypal',
            str_contains($nombre, 'efectivo') => 'efectivo',
            default => 'contra_entrega',
        };
    }

    public function lineas(Carrito $carrito): Collection
    {
        $detallesActivos = $this->detallesActivos($carrito);

        if ($detallesActivos->isEmpty()) {
            return collect();
        }

        $variantes = $detallesActivos->pluck('variante')->filter();
        $ids = $variantes->pluck('id')->all();

        $nombres = Productos::whereIn('id', $variantes->pluck('producto_id'))->pluck('nombre', 'id');
        $precios = $this->precios->paraVariantes($ids);
        $preventas = $this->preventas($ids);

        return $detallesActivos->map(function ($d) use ($nombres, $precios, $preventas) {
            $v = $d->variante;
            $original = (float) $v->precio;
            $precio = (float) ($precios[$v->id]['precio'] ?? $original);
            $cantidad = (int) $d->cantidad;

            return [
                'variante' => $v,
                'activo' => (bool) $v->activo,
                'nombre' => $nombres[$v->producto_id] ?? 'Producto',
                'cantidad' => $cantidad,
                'digital' => (int) $v->formato === 2,
                'preventa' => array_key_exists($v->id, $preventas),
                'lanzamiento' => $preventas[$v->id] ?? null,
                'promocion' => $precios[$v->id]['promocion'] ?? null,
                'vence' => $precios[$v->id]['vence'] ?? null,
                'precio_original' => $original,
                'precio' => $precio,
                'bruto' => round($original * $cantidad, 2),
                'descuento' => round(($original - $precio) * $cantidad, 2),
            ];
        })->values();
    }

    public function totales(Collection $lineas, int $tipoEntrega): array
    {
        $subtotal = round($lineas->sum('bruto'), 2);
        $descuento = round($lineas->sum('descuento'), 2);
        $isv = round(($subtotal - $descuento) * self::TASA_ISV, 2);
        $envio = ($tipoEntrega === self::ENVIO && $lineas->contains('digital', false)) ? self::COSTO_ENVIO : 0.0;

        return [
            'subtotal' => $subtotal,
            'descuento' => $descuento,
            'isv' => $isv,
            'envio' => $envio,
            'total' => round($subtotal - $descuento + $isv + $envio, 2),
        ];
    }

    public function sucursalesDisponibles(Collection $lineas): Collection
    {
        $requeridas = $lineas->reject(fn ($l) => $l['preventa']);

        return Sucursal::where('activo', 1)
            ->orderBy('nombre')
            ->get(['id', 'nombre'])
            ->filter(fn ($sucursal) => $requeridas->every(
                fn ($l) => $this->existenciasEn($l, $sucursal->id) >= $l['cantidad']
            ))
            ->values();
    }

    public function disponibilidadPorProducto(Collection $lineas): Collection
    {
        $sucursales = Sucursal::where('activo', 1)->orderBy('nombre')->get(['id', 'nombre']);

        return $lineas->reject(fn ($l) => $l['preventa'])
            ->map(fn ($l) => [
                'nombre' => $l['nombre'],
                'cantidad' => $l['cantidad'],
                'digital' => $l['digital'],
                'sucursales' => $sucursales
                    ->filter(fn ($s) => $this->existenciasEn($l, $s->id) >= $l['cantidad'])
                    ->pluck('nombre')
                    ->values(),
            ])
            ->values();
    }

    private function existenciasEn(array $linea, int $sucursalId): int
    {
        return (int) ($linea['digital']
            ? $this->claves->disponibles($linea['variante']->id, $sucursalId)
            : $this->inventario->disponible($sucursalId, $linea['variante']->id));
    }

    public function procesar(int $usuarioId, array $datos, string $tipoMetodo): array
    {
        return DB::transaction(function () use ($usuarioId, $datos, $tipoMetodo) {
            $carrito = Carrito::where('usuario_id', $usuarioId)->where('estado', 1)->lockForUpdate()->first();

            if (! $carrito) {
                throw new DomainException('Tu carrito ya fue procesado o está vacío. Revisa Mis pedidos.');
            }

            $todosDetalles = $carrito->detalles()->with('variante')->get();
            $activosIds = $this->idsVariantesActivas($todosDetalles->pluck('producto_variante_id'));
            $detallesActivos = $todosDetalles->filter(fn ($d) => in_array((int) $d->producto_variante_id, $activosIds, true))->values();
            $detallesDesactivados = $todosDetalles->reject(fn ($d) => in_array((int) $d->producto_variante_id, $activosIds, true))->values();

            $lineas = $this->lineas($carrito);

            if ($lineas->isEmpty()) {
                throw new DomainException('No tienes productos activos y disponibles para pagar.');
            }

            $hayFisico = $lineas->contains('digital', false);
            $tipoEntrega = (int) $datos['tipo_entrega'];

            if ($hayFisico && $tipoEntrega === self::DIGITAL) {
                throw new DomainException('Tu carrito tiene productos físicos: elige envío o retiro en sucursal.');
            }
            if (! $hayFisico) {
                $tipoEntrega = self::DIGITAL;
            }
            if (in_array($tipoMetodo, ['contra_entrega', 'efectivo'], true) && $lineas->contains('digital', true)) {
                throw new DomainException('Los productos digitales requieren pago inmediato: elige tarjeta, transferencia o PayPal.');
            }

            $sucursalId = (int) $datos['sucursal_id'];

            foreach ($lineas as $l) {
                if ($l['preventa']) {
                    continue;
                }

                $hay = $l['digital']
                    ? $this->claves->disponibles($l['variante']->id, $sucursalId)
                    : $this->inventario->disponible($sucursalId, $l['variante']->id);

                if ($hay < $l['cantidad']) {
                    throw new DomainException("No hay existencias suficientes de «{$l['nombre']}» en la sucursal elegida (disponibles: {$hay}).");
                }
            }

            $totales = $this->totales($lineas, $tipoEntrega);
            $resultado = $this->simularPago($tipoMetodo, $datos);
            $rechazado = $resultado['estado'] === Pago::RECHAZADO;

            $estadoVenta = match (true) {
                $rechazado => self::VENTA_CANCELADA,
                $resultado['estado'] === Pago::PENDIENTE => self::VENTA_PENDIENTE,
                $lineas->contains('preventa', true) => self::VENTA_EN_PROCESO,
                default => self::VENTA_PAGADA,
            };

            $venta = Venta::create([
                'usuario_id' => $usuarioId,
                'sucursal_id' => $sucursalId,
                'direccion_id' => $tipoEntrega === self::ENVIO ? (int) $datos['direccion_id'] : null,
                'numero_orden' => $this->siguienteNumeroOrden(),
                'fecha' => now(),
                'tipo_entrega' => $tipoEntrega,
                'subtotal' => $totales['subtotal'],
                'descuento' => $totales['descuento'],
                'tasa_isv' => self::TASA_ISV,
                'ISV' => $totales['isv'],
                'costo_envio' => $totales['envio'],
                'total' => $totales['total'],
                'estado' => $estadoVenta,
            ]);

            $pago = Pago::create([
                'venta_id' => $venta->id,
                'metodo_pago_id' => (int) $datos['metodo_pago_id'],
                'monto' => $totales['total'],
                'estado' => $resultado['estado'],
                'referencia_transaccion' => $resultado['referencia'],
                'fecha_pago' => $resultado['estado'] === Pago::PENDIENTE ? null : now(),
            ]);

            foreach ($lineas as $l) {
                $v = $l['variante'];

                $detalle = DetalleVenta::create([
                    'venta_id' => $venta->id,
                    'producto_variante_id' => $v->id,
                    'nombre_producto' => $l['nombre'],
                    'sku' => $v->sku,
                    'cantidad' => $l['cantidad'],
                    'precio_unitario' => $l['precio_original'],
                    'descuento' => $l['descuento'],
                    'tasa_isv' => self::TASA_ISV,
                    'subtotal' => $l['bruto'],
                    'costo_unitario' => $this->costoUnitario($v->id),
                ]);

                if ($rechazado || $l['preventa']) {
                    continue;
                }

                if ($l['digital']) {
                    $this->claves->asignar($v->id, $sucursalId, $detalle->id, $l['cantidad']);
                } else {
                    $this->inventario->descontar($sucursalId, $v->id, $l['cantidad']);
                }
            }

            if (! $rechazado) {
                if ($detallesActivos->isNotEmpty()) {
                    $carrito->detalles()->whereIn('id', $detallesActivos->pluck('id'))->delete();
                }

                if ($detallesDesactivados->isEmpty()) {
                    $carrito->update(['estado' => 2]);
                } else {
                    $carrito->update(['estado' => 1]);
                }
            }

            if (!$rechazado && $resultado['estado'] === Pago::APROBADO) {
                try {
                    $this->facturacion->generar($venta);
                } catch (DomainException $e) {
                    throw $e;
                }
            }

            return ['venta' => $venta, 'pago' => $pago, 'rechazado' => $rechazado];
        });
    }

    private function detallesActivos(Carrito $carrito): Collection
    {
        $detalles = $carrito->detalles()->with('variante')->get();
        $activosIds = $this->idsVariantesActivas($detalles->pluck('producto_variante_id'));

        return $detalles->filter(fn ($d) => in_array((int) $d->producto_variante_id, $activosIds, true))->values();
    }

    private function idsVariantesActivas(Collection $varianteIds): array
    {
        $ids = $varianteIds->filter()->unique()->values();

        if ($ids->isEmpty()) {
            return [];
        }

        $query = DB::table('producto_variantes as pv')
            ->join('productos as p', 'p.id', '=', 'pv.producto_id')
            ->whereIn('pv.id', $ids)
            ->where('pv.activo', 1)
            ->where('p.activo', 1);

        if (Schema::hasTable('videojuegos')) {
            $columnasVj = Schema::getColumnListing('videojuegos');
            if (in_array('activo', $columnasVj, true)) {
                $query->leftJoin('videojuegos as vj', 'vj.id', '=', 'p.videojuego_id')
                    ->where(function ($q) {
                        $q->whereNull('p.videojuego_id')
                            ->orWhere('vj.activo', 1);
                    });
            }
        }

        return $query->pluck('pv.id')->map(fn ($id) => (int) $id)->all();
    }

    private function simularPago(string $tipo, array $datos): array
    {
        $codigo = strtoupper(Str::random(8));

        return match ($tipo) {
            'tarjeta' => str_ends_with($datos['tarjeta_numero'], '0000')
                ? ['estado' => Pago::RECHAZADO, 'referencia' => "SIM-TARJETA-{$codigo}-RECHAZADA"]
                : ['estado' => Pago::APROBADO, 'referencia' => "SIM-TARJETA-{$codigo}-****".substr($datos['tarjeta_numero'], -4)],
            'transferencia' => ['estado' => Pago::APROBADO, 'referencia' => 'SIM-TRANSF-'.strtoupper($datos['transferencia_referencia'])],
            'paypal' => ['estado' => Pago::APROBADO, 'referencia' => "SIM-PAYPAL-{$codigo}"],
            'efectivo' => ['estado' => Pago::PENDIENTE, 'referencia' => "SIM-EFECTIVO-{$codigo}"],
            default => ['estado' => Pago::PENDIENTE, 'referencia' => "SIM-CONTRA-ENTREGA-{$codigo}"],
        };
    }

    private function siguienteNumeroOrden(): string
    {
        $prefijo = 'GS-'.now()->year.'-';
        $ultimo = Venta::where('numero_orden', 'like', $prefijo.'%')
            ->lockForUpdate()->orderByDesc('numero_orden')->value('numero_orden');
        $siguiente = $ultimo ? ((int) substr($ultimo, strlen($prefijo))) + 1 : 1;

        return $prefijo.str_pad((string) $siguiente, 4, '0', STR_PAD_LEFT);
    }

    private function costoUnitario(int $varianteId): float
    {
        return (float) DB::table('detalle_compras')
            ->where('producto_variante_id', $varianteId)
            ->orderByDesc('id')
            ->value('costo_unitario');
    }

    private function preventas(array $ids): array
    {
        if (! $ids) {
            return [];
        }

        return DB::table('producto_variantes as pv')
            ->join('productos as p', 'p.id', '=', 'pv.producto_id')
            ->join('videojuegos as v', 'v.id', '=', 'p.videojuego_id')
            ->whereIn('pv.id', $ids)
            ->where('v.es_preventa', 1)
            ->where(fn ($q) => $q->whereNull('v.fecha_lanzamiento')->orWhere('v.fecha_lanzamiento', '>', now()->toDateString()))
            ->pluck('v.fecha_lanzamiento', 'pv.id')
            ->all();
    }
}