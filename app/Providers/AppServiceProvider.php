<?php

namespace App\Providers;

use App\Models\Carrito;
use App\Models\ListaDeseo;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {

        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        View::composer('layouts.cliente', function ($vista) {
            $usuario = auth()->user();
            $cantidadCarrito = array_sum(session('carrito_invitado', []));
            $cantidadDeseos = 0;

            if ($usuario) {
                $carrito = Carrito::where('usuario_id', $usuario->id)->where('estado', 1)->first();
                $cantidadCarrito = $carrito ? (int) $carrito->detalles()->sum('cantidad') : 0;
                $cantidadDeseos = ListaDeseo::where('usuario_id', $usuario->id)->count();
            }

            $vista->with(compact('cantidadCarrito', 'cantidadDeseos'));

            if (view()->exists('cliente.partials.carrito-flotante')) {
                $vista->getFactory()->startPush('scripts', view('cliente.partials.carrito-flotante', compact('cantidadCarrito'))->render());
            }
        });
    }
}
