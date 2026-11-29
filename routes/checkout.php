<?php

use App\Http\Controllers\CarritoController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ListaDeseoController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->prefix('carrito')->name('carrito.')->group(function () {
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
});

