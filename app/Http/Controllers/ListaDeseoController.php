<?php

namespace App\Http\Controllers;

use App\Models\Carrito;
use App\Models\ListaDeseo;
use App\Models\Productos;
use App\Models\Producto_variantes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ListaDeseoController extends Controller
{
     // Arma la lista de deseos del usuario como arreglo para enviar en JSON
    private function armarResumen(): array
    {
        $deseos = ListaDeseo::where('usuario_id', auth()->id())
            ->with('variante')
            ->latest('created_at')
            ->get();

        // Nombres de producto en UNA consulta
        $nombres = Productos::whereIn('id', $deseos->pluck('variante.producto_id'))
            ->pluck('nombre', 'id');

        $items = $deseos->map(function ($d) use ($nombres) {
            $v = $d->variante;

            return [
                'id'         => $d->id,
                'nombre'     => $nombres[$v->producto_id] ?? 'Producto',
                'variante'   => $v->nombre_variante,
                'sku'        => $v->sku,
                'formato'    => $v->formato == 1 ? 'Físico' : 'Digital',
                'precio'     => (float) $v->precio,
                'disponible' => (bool) $v->activo,
            ];
        });

        return [
            'items'    => $items->values(),
            'cantidad' => $items->count(),
        ];
    }

    // Página de la lista de deseos
    public function index()
    {
        return view('cliente.lista-deseos.index');
    }

    // GET: devuelve la lista en JSON
    public function resumen()
    {
        return response()->json($this->armarResumen());
    }

    // POST: guarda una variante como favorita
    public function agregar(Request $request)
    {
        $datos = $request->validate([
            'producto_variante_id' => ['required', 'integer', 'exists:producto_variantes,id'],
        ]);

        $variante = Producto_variantes::where('activo', 1)->find($datos['producto_variante_id']);

        if (! $variante) {
            return response()->json(['message' => 'Este producto ya no está disponible.'], 422);
        }

        // Si ya estaba guardado no se duplica
        ListaDeseo::firstOrCreate([
            'usuario_id'           => auth()->id(),
            'producto_variante_id' => $variante->id,
        ]);

        return response()->json($this->armarResumen());
    }

    // DELETE: quita un favorito
    public function eliminar(ListaDeseo $deseo)
    {
        $this->autorizar($deseo);

        $deseo->delete();

        return response()->json($this->armarResumen());
    }

    // POST: pasa un favorito al carrito (agrega al carrito y lo quita de la lista)
    public function moverAlCarrito(ListaDeseo $deseo)
    {
        $this->autorizar($deseo);

        if (! $deseo->variante->activo) {
            return response()->json(['message' => 'Este producto ya no está disponible.'], 422);
        }

        // Transacción: o se hacen las dos cosas, o ninguna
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

    // Seguridad: el favorito debe ser del usuario que inició sesión
    private function autorizar(ListaDeseo $deseo): void
    {
        abort_unless(
            (int) $deseo->usuario_id === (int) auth()->id(),
            403,
            'No tienes permiso para modificar esta lista.'
        );
    }
}
