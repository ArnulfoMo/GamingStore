<?php

use App\Http\Controllers\CarritoController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ListaDeseoController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\VentaController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;

Route::prefix('carrito')->name('carrito.')->group(function () {
    Route::get('/', [CarritoController::class, 'index'])->name('index');
    Route::get('/resumen', [CarritoController::class, 'resumen'])->name('resumen');
    Route::post('/items', [CarritoController::class, 'agregar'])->name('agregar');
    Route::patch('/items/{detalle}', [CarritoController::class, 'actualizar'])->name('actualizar');
    Route::delete('/items/{detalle}', [CarritoController::class, 'eliminar'])->name('eliminar');
});

Route::middleware('auth')->prefix('lista-deseos')->name('lista-deseos.')->group(function () {
    Route::get('/', [ListaDeseoController::class, 'index'])->name('index');
    Route::get('/resumen', [ListaDeseoController::class, 'resumen'])->name('resumen');
    Route::post('/items', [ListaDeseoController::class, 'agregar'])->name('agregar');
    Route::delete('/items/{deseo}', [ListaDeseoController::class, 'eliminar'])->name('eliminar');
    Route::post('/items/{deseo}/carrito', [ListaDeseoController::class, 'moverAlCarrito'])->name('mover');
});

Route::middleware('auth')->prefix('checkout')->name('checkout.')->group(function () {
    Route::get('/', [CheckoutController::class, 'index'])->name('index');
    Route::post('/', [CheckoutController::class, 'store'])->middleware('throttle:10,1')->name('store');
});

Route::middleware('auth')->prefix('pedidos')->name('pedidos.')->group(function () {
    Route::get('/', [PedidoController::class, 'index'])->name('index');
    Route::get('/{pedido}', [PedidoController::class, 'show'])->whereNumber('pedido')->name('show');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/ventas', [VentaController::class, 'index'])->name('ventas.index');
    Route::get('/ventas/{venta}', [VentaController::class, 'show'])->whereNumber('venta')->name('ventas.show');
    Route::patch('/ventas/{venta}/estado', [VentaController::class, 'updateEstado'])->whereNumber('venta')->name('ventas.estado');
});

View::composer('layouts.cliente', function ($vista) {
    $vista->getFactory()->startPush(
        'scripts',
        view('cliente.partials.carrito-flotante', [
            'cantidadCarrito' => $vista->getData()['cantidadCarrito'] ?? 0,
        ])->render()
    );
});