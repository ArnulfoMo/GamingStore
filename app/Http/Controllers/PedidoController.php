<?php

namespace App\Http\Controllers;

use App\Models\Venta;
use Illuminate\Http\Request;

class PedidoController extends Controller
{
    public function index(Request $request)
    {
        $pedidos = Venta::with(['pagos', 'detalles'])
            ->where('usuario_id', $request->user()->id)
            ->orderByDesc('id')
            ->paginate(10);

        return view('cliente.pedidos.index', compact('pedidos'));
    }

    public function show(Request $request, Venta$pedido)
    {
        abort_if((int) $pedido->usuario_id !== (int)$request->user()->id, 403);

        $pedido->load(['pagos.metodoPago', 'detalles.variante', 'sucursal', 'direccion']);

        return view('cliente.pedidos.show', compact('pedido'));
    }
}