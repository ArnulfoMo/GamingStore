<?php

namespace App\Http\Controllers;

use App\Models\Carrito;
use App\Models\Inventario;
use App\Models\ListaDeseo;
use App\Models\Productos;
use App\Models\Producto_variantes;
use App\Services\PrecioPromocionalService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ListaDeseoController extends Controller
{
    public function __construct(private PrecioPromocionalService $precios)
    {
    }

    private function armarResumen(): array
    {
        $deseos = ListaDeseo::where('usuario_id', auth()->id())
            ->with('variante')
            ->latest('created_at')
            ->get();

        $variantes = $deseos->pluck('variante')->filter();
        $ids = $variantes->pluck('id')->all();

        $productos = Productos::whereIn('id', $variantes->pluck('producto_id'))
            ->get()
            ->keyBy('id');

        $nombres = $productos->pluck('nombre', 'id');
        $promos = $this->precios->paraVariantes($ids);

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

        $stocksPorVariante = ! empty($ids) && Schema::hasTable('inventario')
            ? Inventario::whereIn('producto_variante_id', $ids)
                ->selectRaw('producto_variante_id, SUM(stock) as total_stock')
                ->groupBy('producto_variante_id')
                ->pluck('total_stock', 'producto_variante_id')
            : collect();

        $items = $deseos->map(function ($d) use ($productos, $nombres, $promos, $videojuegosActivos, $stocksPorVariante) {
            $v = $d->variante;
            $prod = $productos[$v->producto_id] ?? null;

            $varianteActiva = (int) ($v->activo ?? 1) === 1;
            $productoActivo = $prod ? ((int) ($prod->activo ?? 1) === 1) : false;

            $vjId = $prod->videojuego_id ?? null;
            $videojuegoActivo = true;
            if ($vjId && $videojuegosActivos->has($vjId)) {
                $videojuegoActivo = (int) $videojuegosActivos->get($vjId) === 1;
            }

            $desactivado = ! $varianteActiva || ! $productoActivo || ! $videojuegoActivo;

            $stockDisponible = (int) $v->formato === 2
                ? null
                : (int) ($stocksPorVariante[$v->id] ?? 0);

            $sinStock = ! $desactivado && $stockDisponible !== null && $stockDisponible <= 0;

            $mensajeEstado = null;
            if ($desactivado) {
                if (! $videojuegoActivo) {
                    $mensajeEstado = 'Este videojuego está desactivado actualmente (se mantiene en tu lista de deseos).';
                } elseif (! $productoActivo) {
                    $mensajeEstado = 'Este producto está desactivado actualmente (se mantiene en tu lista de deseos).';
                } else {
                    $mensajeEstado = 'Esta variante está desactivada actualmente (se mantiene en tu lista de deseos).';
                }
            } elseif ($sinStock) {
                $mensajeEstado = 'Este producto está sin stock disponible actualmente (se mantiene en tu lista de deseos).';
            }

            $precioOriginal = (float) $v->precio;
            $promo = $promos[$v->id] ?? null;
            $precioFinal = (float) ($promo['precio'] ?? $precioOriginal);
            $ahorro = max(0, round($precioOriginal - $precioFinal, 2));
            $enPromocion = $ahorro > 0 || ! empty($promo['promocion']);

            return [
                'id'               => $d->id,
                'variante_id'      => $v->id,
                'nombre'           => $nombres[$v->producto_id] ?? 'Producto',
                'variante'         => $v->nombre_variante,
                'sku'              => $v->sku,
                'formato'          => $v->formato == 1 ? 'Físico' : 'Digital',
                'precio_original'  => $precioOriginal,
                'precio'           => $precioFinal,
                'ahorro'           => $ahorro,
                'en_promocion'     => $enPromocion,
                'promocion'        => $promo['promocion'] ?? null,
                'vence'            => $promo['vence'] ?? null,
                'stock_disponible' => $stockDisponible,
                'disponible'       => ! $desactivado && ! $sinStock,
                'desactivado'      => $desactivado,
                'sin_stock'        => $sinStock,
                'mensaje_estado'   => $mensajeEstado,
            ];
        })->values();

        $enOferta = $items->where('en_promocion', true);

        return [
            'items'    => $items,
            'cantidad' => $items->count(),
            'analitica_ofertas' => [
                'total_en_oferta'       => $enOferta->count(),
                'ahorro_potencial'      => round((float) $enOferta->sum('ahorro'), 2),
                'total_en_oferta_monto' => round((float) $enOferta->sum('precio'), 2),
            ],
        ];
    }

    public function index()
    {
        return view('cliente.lista-deseos.index');
    }

    public function resumen()
    {
        return response()->json($this->armarResumen());
    }

    public function agregar(Request $request)
    {
        $datos = $request->validate([
            'producto_variante_id' => ['required', 'integer', 'exists:producto_variantes,id'],
        ]);

        $variante = Producto_variantes::where('activo', 1)->find($datos['producto_variante_id']);

        if (! $variante) {
            return response()->json(['message' => 'Este producto ya no está disponible.'], 422);
        }

        ListaDeseo::firstOrCreate([
            'usuario_id'           => auth()->id(),
            'producto_variante_id' => $variante->id,
        ]);

        return response()->json($this->armarResumen());
    }

    public function eliminar(ListaDeseo $deseo)
    {
        $this->autorizar($deseo);

        $deseo->delete();

        return response()->json($this->armarResumen());
    }

    public function moverAlCarrito(ListaDeseo $deseo)
    {
        $this->autorizar($deseo);

        $variante = $deseo->variante;
        $prod = Productos::find($variante->producto_id);

        $varianteActiva = (int) ($variante->activo ?? 1) === 1;
        $productoActivo = $prod ? ((int) ($prod->activo ?? 1) === 1) : false;

        $vjId = $prod->videojuego_id ?? null;
        $videojuegoActivo = true;
        if ($vjId && Schema::hasTable('videojuegos')) {
            $columnasVj = Schema::getColumnListing('videojuegos');
            if (in_array('activo', $columnasVj, true)) {
                $vjEstado = DB::table('videojuegos')->where('id', $vjId)->value('activo');
                if ($vjEstado !== null) {
                    $videojuegoActivo = (int) $vjEstado === 1;
                }
            }
        }

        if (! $varianteActiva || ! $productoActivo || ! $videojuegoActivo) {
            return response()->json(['message' => 'Este producto ya no está disponible.'], 422);
        }

        $stockDisponible = (int) $variante->formato === 2
            ? null
            : (int) Inventario::where('producto_variante_id', $variante->id)->sum('stock');

        if ($stockDisponible !== null && $stockDisponible <= 0) {
            return response()->json(['message' => 'No hay stock disponible para este producto.'], 422);
        }

        $carritoCantidad = DB::transaction(function () use ($deseo, $stockDisponible) {
            $carrito = Carrito::firstOrCreate([
                'usuario_id' => auth()->id(),
                'estado'     => 1,
            ]);

            $detalle = $carrito->detalles()->firstOrNew([
                'producto_variante_id' => $deseo->producto_variante_id,
            ]);

            $nuevaCantidad = ($detalle->cantidad ?? 0) + 1;

            if ($stockDisponible !== null && $nuevaCantidad > $stockDisponible) {
                abort(422, "Solo hay {$stockDisponible} unidades disponibles en stock.");
            }

            $detalle->cantidad = $nuevaCantidad;
            $detalle->save();

            $deseo->delete();

            return (int) $carrito->detalles()->sum('cantidad');
        });

        return response()->json(array_merge($this->armarResumen(), [
            'carrito_cantidad' => $carritoCantidad,
        ]));
    }

    private function autorizar(ListaDeseo $deseo): void
    {
        abort_unless(
            (int) $deseo->usuario_id === (int) auth()->id(),
            403,
            'No tienes permiso para modificar esta lista.'
        );
    }
}