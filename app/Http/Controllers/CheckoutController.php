<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Models\Carrito;
use App\Models\MetodoPago;
use App\Models\Sucursal;
use App\Services\CheckoutService;
use DomainException;
use Illuminate\Support\Facades\Route;

class CheckoutController extends Controller
{
    public function __construct(private CheckoutService $checkout)
    {
    }

    public function index()
    {
        $usuario = auth()->user();
        $carrito = Carrito::where('usuario_id', $usuario->id)->where('estado', 1)->first();
        $lineas = $carrito ? $this->checkout->lineas($carrito) : collect();

        return view('cliente.checkout.index', [
            'lineas' => $lineas,
            'hayFisico' => $lineas->contains('digital', false),
            'hayDigital' => $lineas->contains('digital', true),
            'resumen' => $this->checkout->totales($lineas, CheckoutService::RETIRO),
            'direcciones' => $usuario->direcciones()->orderByPivot('principal', 'desc')->get(),
            'sucursales' => Sucursal::where('activo', 1)->orderBy('nombre')->get(['id', 'nombre']),
            'metodos' => MetodoPago::habilitados()->orderBy('id')->get()->map(fn ($m) => [
                'id' => $m->id,
                'nombre' => $m->nombre,
                'descripcion' => $m->descripcion,
                'tipo' => CheckoutService::tipoMetodo($m),
            ]),
        ]);
    }

    public function store(CheckoutRequest $request)
    {
        try {
            $resultado = $this->checkout->procesar($request->user()->id, $request->validated(), $request->tipoMetodo());
        } catch (DomainException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        if ($resultado['rechazado']) {
            return response()->json([
                'message' => 'El pago fue rechazado. Tu carrito sigue intacto: prueba con otra tarjeta u otro método de pago.',
                'rechazado' => true,
            ], 422);
        }

        // Mientras no exista "Mis pedidos" se vuelve al carrito; luego queda siempre pedidos.show.
        $destino = Route::has('pedidos.show')
            ? route('pedidos.show', $resultado['venta'])
            : route('carrito.index');

        return response()->json(['redirect' => $destino]);
    }
}
