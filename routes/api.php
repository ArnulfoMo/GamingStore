<?php

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\CatalogoVideojuegosController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1,api-login:');

Route::get('/catalogo', [CatalogoVideojuegosController::class, 'index'])
    ->name('api.catalogo.index');
Route::get('/catalogo/videojuegos', [CatalogoVideojuegosController::class, 'index'])
    ->name('api.catalogo.videojuegos.index');
Route::get('/catalogo/videojuegos/{productoId}', [CatalogoVideojuegosController::class, 'show'])
    ->whereNumber('productoId')
    ->name('api.catalogo.videojuegos.show');

Route::middleware(['auth:sanctum', 'activo'])->name('api.')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
