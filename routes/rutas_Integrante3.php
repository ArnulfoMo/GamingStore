<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\TiendaController;
use App\Http\Controllers\SucursalController;
use App\Http\Controllers\EstanteriaController;
use App\Http\Controllers\EmpleadoController;
use App\Http\Controllers\CompraController;
use App\Http\Controllers\InventarioController;
use App\Http\Controllers\ClaveDigitalController;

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
        
        //Modulo de empleados
        Route::resource('empleados', EmpleadoController::class)->names('empleados')->parameters(['empleados' => 'empleado']);
    
        // Módulo de compras
        Route::resource('compras', CompraController::class)
        ->names('compras')
        ->except(['destroy']);

        Route::post('compras/{compra}/confirmar', [CompraController::class, 'confirmar'])
        ->name('compras.confirmar');

        Route::post('compras/{compra}/recibir', [CompraController::class, 'recibir'])
        ->name('compras.recibir');

        Route::post('compras/{compra}/cancelar', [CompraController::class, 'cancelar'])
        ->name('compras.cancelar');

        // Módulo de inventario físico
        Route::resource('inventario', InventarioController::class)->only(['index', 'update'])->parameters(['inventario' => 'inventario']);

        // Módulo de claves digitales
        Route::resource('claves-digitales', ClaveDigitalController::class)->only(['index', 'store'])->parameters(['claves-digitales' => 'clave']);

        Route::patch('claves-digitales/{clave}/estado', [ClaveDigitalController::class, 'estado'])->name('claves-digitales.estado');
        
        });
