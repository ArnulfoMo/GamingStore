<?php

namespace App\Http\Controllers;

use App\Models\Carrito;
use App\Models\Productos;
use App\Services\PrecioPromocionalService;

class CheckoutController extends Controller
{
    public function index(PrecioPromocionalService $preciosPromocionales)
    {
        $carrito = Carrito::with('detalles.variante')
            ->where('usuario_id', auth()->id())->where('estado', 1)->first();
        $detalles = $carrito?->detalles ?? collect();
        $nombres = Productos::whereIn('id', $detalles->pluck('variante.producto_id'))->pluck('nombre', 'id');
        $precios = $preciosPromocionales->paraVariantes($detalles->pluck('producto_variante_id'));
        $items = $detalles->map(function ($detalle) use ($nombres, $precios) {
            $variante = $detalle->variante;
            $precio = $precios[$variante->id] ?? ['precio' => (float) $variante->precio, 'precio_original' => (float) $variante->precio, 'promocion' => null, 'vence' => null];
            return [
                'nombre' => $nombres[$variante->producto_id] ?? 'Producto',
                'variante' => $variante->nombre_variante,
                'cantidad' => $detalle->cantidad,
                ...$precio,
                'subtotal' => round($precio['precio'] * $detalle->cantidad, 2),
            ];
        });
        return view('cliente.checkout.index', ['items' => $items, 'subtotal' => round($items->sum('subtotal'), 2)]);
    }
}
