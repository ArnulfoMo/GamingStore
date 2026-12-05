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
use App\Http\Controllers\LicenciaController;

/*
 | Permisos del módulo de almacén:
 | - Administrador: todo.
 | - Operador: inventario, recepción de compras y consulta de claves, solo de su sucursal.
 */

// ── Solo administrador ───────────────────────────────────────────
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::resource('proveedores', ProveedorController::class)->parameters(['proveedores' => 'proveedor']);
        Route::resource('tiendas', TiendaController::class)->parameters(['tiendas' => 'tienda']);
        Route::resource('sucursales', SucursalController::class)->parameters(['sucursales' => 'sucursal']);
        Route::resource('estanterias', EstanteriaController::class)->parameters(['estanterias' => 'estanteria']);
        Route::resource('empleados', EmpleadoController::class)->names('empleados')->parameters(['empleados' => 'empleado']);

        // Compras: crear, editar y decisiones administrativas
        Route::resource('compras', CompraController::class)
            ->names('compras')
            ->only(['create', 'store', 'edit', 'update']);

        Route::post('compras/{compra}/confirmar', [CompraController::class, 'confirmar'])->name('compras.confirmar');
        Route::post('compras/{compra}/cancelar', [CompraController::class, 'cancelar'])->name('compras.cancelar');
        Route::post('compras/{compra}/devolver', [CompraController::class, 'devolver'])->name('compras.devolver');

        // Claves digitales: cargar e invalidar
        Route::post('claves-digitales', [ClaveDigitalController::class, 'store'])->name('claves-digitales.store');
        Route::patch('claves-digitales/{clave}/estado', [ClaveDigitalController::class, 'estado'])->name('claves-digitales.estado');
    });

// ── Administrador y operador (personal de almacén) ───────────────
Route::middleware(['auth', 'role:administrador,operador'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::resource('inventario', InventarioController::class)
            ->only(['index', 'update'])
            ->parameters(['inventario' => 'inventario']);

        Route::resource('compras', CompraController::class)
            ->names('compras')
            ->only(['index', 'show']);

        Route::post('compras/{compra}/recibir', [CompraController::class, 'recibir'])->name('compras.recibir');

        Route::get('claves-digitales', [ClaveDigitalController::class, 'index'])->name('claves-digitales.index');
    });

// ── Cliente: bóveda de licencias ─────────────────────────────────
Route::middleware('auth')->prefix('mis-licencias')->name('licencias.')->group(function () {
    Route::get('/', [LicenciaController::class, 'index'])->name('index');

    Route::post('/{clave}/revelar', [LicenciaController::class, 'revelar'])
        ->whereNumber('clave')
        ->middleware('throttle:20,1')
        ->name('revelar');
});