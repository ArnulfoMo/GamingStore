
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\TiendaController;
use App\Http\Controllers\SucursalController;
use App\Http\Controllers\EstanteriaController;

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Módulo de proveedores
        Route::resource('proveedores', ProveedorController::class)->parameters(['proveedores' => 'proveedor']);

        // Módulo de tiendas
        Route::resource('tiendas', TiendaController::class)->parameters(['tiendas' => 'tienda']);

        // Módulo de sucursales
        Route::resource('sucursales', SucursalController::class)->parameters(['sucursales' => 'sucursal']);

        // Módulo de estanterías
        Route::resource('estanterias', EstanteriaController::class)->parameters(['estanterias' => 'estanteria']);

    });
