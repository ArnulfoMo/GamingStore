<?php

namespace App\Http\Controllers;

use App\Models\Carrito;
use App\Models\Inventario;
use App\Models\Producto_variantes;
use App\Models\Productos;
use App\Services\PrecioPromocionalService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CarritoController extends Controller
{
    private function carritoActivo(): Carrito
    {
        return Carrito::firstOrCreate([
            'usuario_id' => auth()->id(),
            'estado' => 1,
        ]);
    }

    private function obtenerStockDisponible(Producto_variantes $variante, ?int $sucursalId = null): ?int
    {
        if ((int) $variante->formato === 2) {
            return null;
        }

        if ($sucursalId) {
            return (int) Inventario::where('producto_variante_id', $variante->id)
                ->where('sucursal_id', $sucursalId)
                ->value('stock');
        }

        return (int) Inventario::where('producto_variante_id', $variante->id)
            ->sum('stock');
    }

    private function armarResumen(PrecioPromocionalService $preciosPromocionales, ?int $sucursalId = null): array
    {
        if (auth()->check()) {
            $detalles = $this->carritoActivo()->detalles()->with('variante')->get();
        } else {
            $cantidades = session('carrito_invitado', []);
            $detalles = Producto_variantes::whereIn('id', array_keys($cantidades))->get()
                ->map(function ($variante) use ($cantidades) {
                    return [
                        'id' => $variante->id,
                        'variante' => $variante,
                        'cantidad' => $cantidades[$variante->id],
                    ];
                });
        }

        $productos = Productos::whereIn('id', $detalles->pluck('variante.producto_id'))->get()->keyBy('id');

        $videojuegoIds = $productos->pluck('videojuego_id')->filter()->unique()->values();
        $videojuegosActivos = collect();
        if ($videojuegoIds->isNotEmpty() && Schema::hasTable('videojuegos')) {
            $columnasVj = Schema::getColumnListing('videojuegos');
            if (in_array('activo', $columnasVj, true)) {
                $videojuegosActivos = DB::table('videojuegos')
                    ->whereIn('id', $videojuegoIds)
                    ->pluck('activo', 'id');
            }
        }

        $varianteIds = $detalles->pluck('variante.id');
        $precios = $preciosPromocionales->paraVariantes($varianteIds);

        $stocksPorVariante = $sucursalId
            ? Inventario::whereIn('producto_variante_id', $varianteIds)
                ->where('sucursal_id', $sucursalId)
                ->pluck('stock', 'producto_variante_id')
            : Inventario::whereIn('producto_variante_id', $varianteIds)
                ->selectRaw('producto_variante_id, SUM(stock) as total_stock')
                ->groupBy('producto_variante_id')
                ->pluck('total_stock', 'producto_variante_id');

        $items = $detalles->map(function ($d) use ($productos, $videojuegosActivos, $precios, $stocksPorVariante) {
            $v = $d['variante'];
            $prod = $productos[$v->producto_id] ?? null;

            $varianteActiva = (int) ($v->activo ?? 1) === 1;
            $productoActivo = $prod ? ((int) ($prod->activo ?? 1) === 1) : false;

            $vjId = $prod->videojuego_id ?? null;
            $videojuegoActivo = true;
            if ($vjId && $videojuegosActivos->has($vjId)) {
                $videojuegoActivo = (int) $videojuegosActivos->get($vjId) === 1;
            }

            $desactivado = ! $varianteActiva || ! $productoActivo || ! $videojuegoActivo;

            $precioPromo = $precios[$v->id] ?? [
                'precio' => (float) $v->precio,
                'precio_original' => (float) $v->precio,
                'promocion' => null,
                'vence' => null,
            ];
            $precio = $precioPromo['precio'];

            $stockDisponible = (int) $v->formato === 2
                ? null
                : (int) ($stocksPorVariante[$v->id] ?? 0);

            $cantActual = (int) $d['cantidad'];
            $llegoAlMaximo = ! $desactivado && $stockDisponible !== null && $stockDisponible > 0 && $cantActual >= $stockDisponible;

            $mensajeEstado = null;
            if ($desactivado) {
                if (! $videojuegoActivo) {
                    $mensajeEstado = 'Este videojuego está desactivado actualmente (se mantiene en tu carrito).';
                } elseif (! $productoActivo) {
                    $mensajeEstado = 'Este producto está desactivado actualmente (se mantiene en tu carrito).';
                } else {
                    $mensajeEstado = 'Esta variante está desactivada actualmente (se mantiene en tu carrito).';
                }
            } elseif ($llegoAlMaximo) {
                $mensajeEstado = "Alcanzaste el límite de stock disponible ({$stockDisponible} unidades).";
            }

            return [
                'id' => $d['id'],
                'producto_variante_id' => $v->id,
                'nombre' => $prod->nombre ?? 'Producto',
                'variante' => $v->nombre_variante,
                'sku' => $v->sku,
                'formato' => $v->formato == 1 ? 'Físico' : 'Digital',
                'precio' => $precio,
                'precio_original' => $precioPromo['precio_original'],
                'promocion' => $precioPromo['promocion'],
                'vence_promocion' => $precioPromo['vence'],
                'cantidad' => $cantActual,
                'stock_disponible' => $stockDisponible,
                'activo' => ! $desactivado,
                'desactivado' => $desactivado,
                'llego_al_maximo' => $llegoAlMaximo,
                'mensaje_estado' => $mensajeEstado,
                'subtotal' => round($precio * $cantActual, 2),
            ];
        });

        return [
            'items' => $items->values(),
            'subtotal' => round($items->sum('subtotal'), 2),
            'cantidad' => $items->sum('cantidad'),
        ];
    }

    public function index()
    {
        return view('cliente.carrito.index');
    }

    public function resumen(Request $request)
    {
        $sucursalId = $request->input('sucursal_id') ?? $request->session()->get('sucursal_id');

        return response()->json(
            $this->armarResumen(app(PrecioPromocionalService::class), $sucursalId ? (int) $sucursalId : null)
        );
    }

    public function agregar(Request $request)
    {
        $datos = $request->validate([
            'producto_variante_id' => ['required', 'integer', 'exists:producto_variantes,id'],
            'cantidad' => ['required', 'integer', 'min:1'],
            'sucursal_id' => ['nullable', 'integer', 'exists:sucursales,id'],
        ]);

        $variante = Producto_variantes::where('activo', 1)
            ->findOrFail($datos['producto_variante_id']);

        $sucursalId = $datos['sucursal_id'] ?? $request->session()->get('sucursal_id');
        $sucursalId = $sucursalId ? (int) $sucursalId : null;

        $stockDisponible = $this->obtenerStockDisponible($variante, $sucursalId);

        if ($stockDisponible !== null && $stockDisponible <= 0) {
            return response()->json([
                'message' => 'No hay stock disponible para este producto.',
                'stock_disponible' => 0,
            ], 422);
        }

        if (! auth()->check()) {
            $cantidades = $request->session()->get('carrito_invitado', []);
            $actual = $cantidades[$variante->id] ?? 0;
            $nueva = $actual + $datos['cantidad'];

            if ($stockDisponible !== null && $nueva > $stockDisponible) {
                return response()->json([
                    'message' => "Solo hay {$stockDisponible} unidades disponibles en stock.",
                    'stock_disponible' => $stockDisponible,
                ], 422);
            }

            $cantidades[$variante->id] = $nueva;
            $request->session()->put('carrito_invitado', $cantidades);

            return response()->json(
                $this->armarResumen(app(PrecioPromocionalService::class), $sucursalId)
            );
        }

        $carrito = $this->carritoActivo();

        $detalle = $carrito->detalles()->firstOrNew([
            'producto_variante_id' => $variante->id,
        ]);

        $actual = $detalle->cantidad ?? 0;
        $nueva = $actual + $datos['cantidad'];

        if ($stockDisponible !== null && $nueva > $stockDisponible) {
            return response()->json([
                'message' => "Solo hay {$stockDisponible} unidades disponibles en stock.",
                'stock_disponible' => $stockDisponible,
            ], 422);
        }

        $detalle->cantidad = $nueva;
        $detalle->save();

        return response()->json(
            $this->armarResumen(app(PrecioPromocionalService::class), $sucursalId)
        );
    }

    public function actualizar(Request $request, $detalle)
    {
        $datos = $request->validate([
            'cantidad' => ['required', 'integer', 'min:1'],
            'sucursal_id' => ['nullable', 'integer', 'exists:sucursales,id'],
        ]);

        $sucursalId = $datos['sucursal_id'] ?? $request->session()->get('sucursal_id');
        $sucursalId = $sucursalId ? (int) $sucursalId : null;

        if (auth()->check()) {
            $itemDetalle = $this->carritoActivo()->detalles()->with('variante')->findOrFail($detalle);
            $variante = $itemDetalle->variante;

            $stockDisponible = $this->obtenerStockDisponible($variante, $sucursalId);

            if ($stockDisponible !== null && $datos['cantidad'] > $stockDisponible) {
                return response()->json([
                    'message' => $stockDisponible > 0
                        ? "Solo hay {$stockDisponible} unidades disponibles en stock."
                        : 'No hay stock disponible para este producto.',
                    'stock_disponible' => $stockDisponible,
                ], 422);
            }

            $itemDetalle->update(['cantidad' => $datos['cantidad']]);
        } else {
            $cantidades = $request->session()->get('carrito_invitado', []);
            abort_unless(isset($cantidades[$detalle]), 404);

            $variante = Producto_variantes::findOrFail($detalle);
            $stockDisponible = $this->obtenerStockDisponible($variante, $sucursalId);

            if ($stockDisponible !== null && $datos['cantidad'] > $stockDisponible) {
                return response()->json([
                    'message' => $stockDisponible > 0
                        ? "Solo hay {$stockDisponible} unidades disponibles en stock."
                        : 'No hay stock disponible para este producto.',
                    'stock_disponible' => $stockDisponible,
                ], 422);
            }

            $cantidades[$detalle] = $datos['cantidad'];
            $request->session()->put('carrito_invitado', $cantidades);
        }

        return response()->json(
            $this->armarResumen(app(PrecioPromocionalService::class), $sucursalId)
        );
    }

    public function itemsParaCheckout(?int $sucursalId = null)
    {
        $resumen = $this->armarResumen(app(PrecioPromocionalService::class), $sucursalId);

        return collect($resumen['items'])
            ->filter(function ($item) {
                if (! empty($item['desactivado'])) {
                    return false;
                }

                if ($item['stock_disponible'] !== null && (int) $item['stock_disponible'] <= 0) {
                    return false;
                }

                if ($item['stock_disponible'] !== null && (int) $item['cantidad'] > (int) $item['stock_disponible']) {
                    return false;
                }

                return true;
            })
            ->values();
    }

    public function eliminar(Request $request, $detalle)
    {
        $sucursalId = $request->input('sucursal_id') ?? $request->session()->get('sucursal_id');
        $sucursalId = $sucursalId ? (int) $sucursalId : null;

        if (auth()->check()) {
            $this->carritoActivo()->detalles()->findOrFail($detalle)->delete();
        } else {
            $cantidades = $request->session()->get('carrito_invitado', []);
            abort_unless(isset($cantidades[$detalle]), 404);
            unset($cantidades[$detalle]);
            $request->session()->put('carrito_invitado', $cantidades);
        }

        return response()->json(
            $this->armarResumen(app(PrecioPromocionalService::class), $sucursalId)
        );
    }
}