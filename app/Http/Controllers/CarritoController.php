<?php

namespace App\Http\Controllers;

use App\Models\Carrito;
use App\Models\CarritoDetalle;
use App\Models\Productos;
use App\Models\Producto_variantes;
use App\Services\PrecioPromocionalService;
use Illuminate\Http\Request;

class CarritoController extends Controller
{
    // Devuelve el carrito activo del cliente; si no tiene, lo crea
    private function carritoActivo(): Carrito
    {
        return Carrito::firstOrCreate([
            'usuario_id' => auth()->id(),
            'estado'     => 1,   // 1 = Activo
        ]);
    }

    // Convierte el carrito en un arreglo listo para enviar como JSON
    private function armarResumen(Carrito $carrito, PrecioPromocionalService $preciosPromocionales): array
    {
        $detalles = $carrito->detalles()->with('variante')->get();

        // Nombres de producto en UNA consulta (evita una consulta por renglón)
        $nombres = Productos::whereIn('id', $detalles->pluck('variante.producto_id'))
            ->pluck('nombre', 'id');

        $precios = $preciosPromocionales->paraVariantes($detalles->pluck('producto_variante_id'));
        $items = $detalles->map(function ($d) use ($nombres, $precios) {
            $v = $d->variante;
            $precioPromo = $precios[$v->id] ?? ['precio' => (float) $v->precio, 'precio_original' => (float) $v->precio, 'promocion' => null, 'vence' => null];
            $precio = $precioPromo['precio'];

            return [
                'id'       => $d->id,
                'nombre'   => $nombres[$v->producto_id] ?? 'Producto',
                'variante' => $v->nombre_variante,
                'sku'      => $v->sku,
                'formato'  => $v->formato == 1 ? 'Físico' : 'Digital',
                'precio'   => $precio,
                'precio_original' => $precioPromo['precio_original'],
                'promocion' => $precioPromo['promocion'],
                'vence_promocion' => $precioPromo['vence'],
                'cantidad' => $d->cantidad,
                'subtotal' => round($precio * $d->cantidad, 2),
            ];
        });

        return [
            'items'    => $items->values(),
            'subtotal' => round($items->sum('subtotal'), 2),
            'cantidad' => $items->sum('cantidad'),
        ];
    }

    // Página del carrito (la vista la hacemos en el siguiente paso)
    public function index()
    {
        return view('cliente.carrito.index');
    }

    // GET: devuelve el carrito en JSON
    public function resumen()
    {
        return response()->json($this->armarResumen($this->carritoActivo(), app(PrecioPromocionalService::class)));
    }

    // POST: agrega una variante (o suma si ya estaba)
    public function agregar(Request $request)
    {
        $datos = $request->validate([
            'producto_variante_id' => ['required', 'integer', 'exists:producto_variantes,id'],
            'cantidad'             => ['required', 'integer', 'min:1', 'max:10'],
        ]);

        $variante = Producto_variantes::where('activo', 1)
            ->findOrFail($datos['producto_variante_id']);

        $carrito = $this->carritoActivo();

        $detalle = $carrito->detalles()->firstOrNew([
            'producto_variante_id' => $variante->id,
        ]);
        $detalle->cantidad = min(($detalle->cantidad ?? 0) + $datos['cantidad'], 10);
        $detalle->save();

        return response()->json($this->armarResumen($carrito, app(PrecioPromocionalService::class)));
    }

    // PATCH: cambia la cantidad de un renglón
    public function actualizar(Request $request, CarritoDetalle $detalle)
    {
        $this->autorizar($detalle);

        $datos = $request->validate([
            'cantidad' => ['required', 'integer', 'min:1', 'max:10'],
        ]);

        $detalle->update($datos);

        return response()->json($this->armarResumen($detalle->carrito, app(PrecioPromocionalService::class)));
    }

    // DELETE: quita un renglón
    public function eliminar(CarritoDetalle $detalle)
    {
        $this->autorizar($detalle);

        $carrito = $detalle->carrito;
        $detalle->delete();

        return response()->json($this->armarResumen($carrito, app(PrecioPromocionalService::class)));
    }

    // Seguridad: el renglón debe ser del carrito activo del usuario actual
    private function autorizar(CarritoDetalle $detalle): void
    {
        abort_unless(
            $detalle->carrito->usuario_id === auth()->id() && $detalle->carrito->estado == 1,
            403
        );
    }
}
