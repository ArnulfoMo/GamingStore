<?php

namespace App\Http\Controllers;

use App\Models\Carrito;
use App\Models\ListaDeseo;
use App\Models\Productos;
use App\Models\Producto_variantes;
use App\Services\PrecioPromocionalService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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

        $nombres = Productos::whereIn('id', $variantes->pluck('producto_id'))
            ->pluck('nombre', 'id');
        $promos = $this->precios->paraVariantes($ids);

        $items = $deseos->map(function ($d) use ($nombres, $promos) {
            $v = $d->variante;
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
                'disponible'       => (bool) $v->activo,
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

        if (! $deseo->variante->activo) {
            return response()->json(['message' => 'Este producto ya no está disponible.'], 422);
        }

        $carritoCantidad = DB::transaction(function () use ($deseo) {
            $carrito = Carrito::firstOrCreate([
                'usuario_id' => auth()->id(),
                'estado'     => 1,
            ]);

            $detalle = $carrito->detalles()->firstOrNew([
                'producto_variante_id' => $deseo->producto_variante_id,
            ]);
            $detalle->cantidad = min(($detalle->cantidad ?? 0) + 1, 10);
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