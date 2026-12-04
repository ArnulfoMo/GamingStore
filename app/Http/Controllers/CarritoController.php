<?php

namespace App\Http\Controllers;

use App\Models\Carrito;
use App\Models\Producto_variantes;
use App\Models\Productos;
use App\Services\PrecioPromocionalService;
use Illuminate\Http\Request;

class CarritoController extends Controller
{
    // Devuelve el carrito activo del cliente; si no tiene, lo crea
    private function carritoActivo(): Carrito
    {
        return Carrito::firstOrCreate([
            'usuario_id' => auth()->id(),
            'estado' => 1,   // 1 = Activo
        ]);
    }

    // Convierte el carrito en un arreglo listo para enviar como JSON
    private function armarResumen(PrecioPromocionalService $preciosPromocionales): array
    {
        if (auth()->check()) {
            $detalles = $this->carritoActivo()->detalles()->with('variante')->get();
        } else {
            $cantidades = session('carrito_invitado', []);
            $detalles = Producto_variantes::where('activo', 1)
                ->whereIn('id', array_keys($cantidades))->get()
                ->map(function ($variante) use ($cantidades) {
                    return [
                        'id' => $variante->id,
                        'variante' => $variante,
                        'cantidad' => $cantidades[$variante->id],
                    ];
                });
        }

        // Nombres de producto en UNA consulta (evita una consulta por renglón)
        $nombres = Productos::whereIn('id', $detalles->pluck('variante.producto_id'))
            ->pluck('nombre', 'id');

        $precios = $preciosPromocionales->paraVariantes($detalles->pluck('variante.id'));
        $items = $detalles->map(function ($d) use ($nombres, $precios) {
            $v = $d['variante'];
            $precioPromo = $precios[$v->id] ?? ['precio' => (float) $v->precio, 'precio_original' => (float) $v->precio, 'promocion' => null, 'vence' => null];
            $precio = $precioPromo['precio'];

            return [
                'id' => $d['id'],
                'nombre' => $nombres[$v->producto_id] ?? 'Producto',
                'variante' => $v->nombre_variante,
                'sku' => $v->sku,
                'formato' => $v->formato == 1 ? 'Físico' : 'Digital',
                'precio' => $precio,
                'precio_original' => $precioPromo['precio_original'],
                'promocion' => $precioPromo['promocion'],
                'vence_promocion' => $precioPromo['vence'],
                'cantidad' => $d['cantidad'],
                'subtotal' => round($precio * $d['cantidad'], 2),
            ];
        });

        return [
            'items' => $items->values(),
            'subtotal' => round($items->sum('subtotal'), 2),
            'cantidad' => $items->sum('cantidad'),
        ];
    }

    // Página del carrito
    public function index()
    {
        return view('cliente.carrito.index');
    }

    // GET: devuelve el carrito en JSON
    public function resumen()
    {
        return response()->json($this->armarResumen(app(PrecioPromocionalService::class)));
    }

    // POST: agrega una variante (o suma si ya estaba)
    public function agregar(Request $request)
    {
        $datos = $request->validate([
            'producto_variante_id' => ['required', 'integer', 'exists:producto_variantes,id'],
            'cantidad' => ['required', 'integer', 'min:1', 'max:10'],
        ]);

        $variante = Producto_variantes::where('activo', 1)
            ->findOrFail($datos['producto_variante_id']);

        if (! auth()->check()) {
            $cantidades = $request->session()->get('carrito_invitado', []);
            $cantidades[$variante->id] = min(($cantidades[$variante->id] ?? 0) + $datos['cantidad'], 10);
            $request->session()->put('carrito_invitado', $cantidades);

            return $this->resumen();
        }

        $carrito = $this->carritoActivo();

        $detalle = $carrito->detalles()->firstOrNew([
            'producto_variante_id' => $variante->id,
        ]);
        $detalle->cantidad = min(($detalle->cantidad ?? 0) + $datos['cantidad'], 10);
        $detalle->save();

        return $this->resumen();
    }

    // PATCH: cambia la cantidad de un renglón
    public function actualizar(Request $request, $detalle)
    {
        $datos = $request->validate([
            'cantidad' => ['required', 'integer', 'min:1', 'max:10'],
        ]);

        if (auth()->check()) {
            $this->carritoActivo()->detalles()->findOrFail($detalle)->update($datos);
        } else {
            $cantidades = $request->session()->get('carrito_invitado', []);
            abort_unless(isset($cantidades[$detalle]), 404);
            $cantidades[$detalle] = $datos['cantidad'];
            $request->session()->put('carrito_invitado', $cantidades);
        }

        return $this->resumen();
    }

    // DELETE: quita un renglón
    public function eliminar(Request $request, $detalle)
    {
        if (auth()->check()) {
            $this->carritoActivo()->detalles()->findOrFail($detalle)->delete();
        } else {
            $cantidades = $request->session()->get('carrito_invitado', []);
            abort_unless(isset($cantidades[$detalle]), 404);
            unset($cantidades[$detalle]);
            $request->session()->put('carrito_invitado', $cantidades);
        }

        return $this->resumen();
    }
}
