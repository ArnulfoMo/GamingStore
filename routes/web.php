<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CatalogoController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ClasificacionEsrbController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DesarrolladorController;
use App\Http\Controllers\DireccionController;
use App\Http\Controllers\EdicionesController;
use App\Http\Controllers\EnviosController;
use App\Http\Controllers\FacturasController;
use App\Http\Controllers\GeneroController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\PlataformaController;
use App\Http\Controllers\ProductoDetalleController;
use App\Http\Controllers\ProductosController;
use App\Http\Controllers\ProductosVariantesController;
use App\Http\Controllers\PromocionesController;
use App\Http\Controllers\ReportesController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\VideojuegosController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CatalogoController::class, 'index'])->name('inicio');
Route::get('/catalogo', [CatalogoController::class, 'catalogo'])->name('tienda.catalogo');
Route::get('/juegos/{productoId}', [CatalogoController::class, 'show'])->whereNumber('productoId')->name('tienda.videojuegos.show');
Route::get('/productos/{producto}', [ProductoDetalleController::class, 'show'])->whereNumber('producto')->name('tienda.productos.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login')->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register/disponibilidad', [AuthController::class, 'checkRegistrationAvailability'])
        ->middleware('throttle:60,1,register-availability:')->name('register.disponibilidad');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1,register:')->name('register.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/perfil', [PerfilController::class, 'edit'])->name('perfil.edit');
    Route::patch('/perfil', [PerfilController::class, 'update'])->name('perfil.update');
    Route::resource('direcciones', DireccionController::class)->parameters(['direcciones' => 'direccion']);
    Route::patch('/direcciones/{direccion}/principal', [DireccionController::class, 'principal'])->name('direcciones.principal');

    Route::get('/cliente/facturas', [FacturasController::class, 'clienteFacturas'])->name('facturas.index');
    Route::get('/cliente/facturas/{id}', [FacturasController::class, 'verClienteFactura'])->name('facturas.show');
    Route::get('/cliente/envios', [EnviosController::class, 'clienteEnvios'])->name('envios.index');
    Route::get('/cliente/envios/{id}', [EnviosController::class, 'verClienteEnvio'])->name('envios.show');

    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('index');
        Route::resource('usuarios', UsuarioController::class)
            ->only(['index', 'update'])
            ->parameters(['usuarios' => 'usuario']);
        Route::patch('/usuarios/{usuario}/estado', [UsuarioController::class, 'updateStatus'])->name('usuarios.estado');
        Route::resource('roles', RoleController::class)->parameters(['roles' => 'role']);
        Route::resource('categorias', CategoriaController::class)->parameters(['categorias' => 'categoria']);
        Route::resource('plataformas', PlataformaController::class)->parameters(['plataformas' => 'plataforma']);
        Route::resource('generos', GeneroController::class)->parameters(['generos' => 'genero']);
        Route::resource('clasificaciones-esrb', ClasificacionEsrbController::class)->parameters(['clasificaciones-esrb' => 'clasificacion']);
        Route::resource('desarrolladores', DesarrolladorController::class)->parameters(['desarrolladores' => 'desarrollador']);

        Route::resource('videojuegos', VideojuegosController::class)->except(['show']);
        Route::patch('/videojuegos/{videojuego}/estado', [VideojuegosController::class, 'toggleStatus'])
            ->name('videojuegos.estado');
        Route::resource('productos', ProductosController::class)->except(['show']);
        Route::patch('/productos/{producto}/estado', [ProductosController::class, 'toggleStatus'])
            ->name('productos.estado');
        Route::resource('ediciones', EdicionesController::class)
            ->parameters(['ediciones' => 'edicion'])
            ->except(['show']);
        Route::resource('variantes', ProductosVariantesController::class)->parameters(['variantes' => 'variante'])->except(['show']);
        Route::patch('/variantes/{variante}/estado', [ProductosVariantesController::class, 'toggleStatus'])
            ->name('variantes.estado');
        Route::resource('promociones', PromocionesController::class)
            ->parameters(['promociones' => 'promocion'])
            ->except(['show']);
        Route::patch('/promociones/{promocion}/estado', [PromocionesController::class, 'toggleStatus'])
            ->name('promociones.estado');

        // envios
        Route::get('/envios', [EnviosController::class, 'index'])
            ->name('envios.index');
        Route::post('/envios', [EnviosController::class, 'store'])
            ->name('envios.store');
        Route::get('/envios/{envio}', [EnviosController::class, 'show'])
            ->name('envios.show');
        Route::put('/envios/{envio}', [EnviosController::class, 'update'])
            ->name('envios.update');

        // Empresas de envío
        Route::post('/empresas-envio', [EnviosController::class, 'storeEmpresa'])
            ->name('empresas-envio.store');
        Route::put('/empresas-envio/{empresa}', [EnviosController::class, 'updateEmpresa'])
            ->name('empresas-envio.update');
        Route::patch('/empresas-envio/{empresa}/estado', [EnviosController::class, 'toggleEmpresa'])
            ->name('empresas-envio.toggle');
        Route::get('/envios', [EnviosController::class, 'index'])->name('envios.index');
        Route::get('/envios/{envio}', [EnviosController::class, 'show'])->name('envios.show');
        Route::get('/facturas', [FacturasController::class, 'index'])->name('facturas.index');
        Route::get('/facturas/{factura}', [FacturasController::class, 'show'])->name('facturas.show');

        Route::view('/ventas', 'admin.pendiente', ['titulo' => 'Inventario', 'modulo' => 'Operación', 'descripcion' => 'Desde aquí puedes consultar y administrar las ventas de productos por sucursal.'])->name('ventas.index');
        Route::get('/reportes', [ReportesController::class, 'index'])->name('reportes.index');
    });

    Route::middleware('role:administrador,operador')->prefix('operador')->name('operador.')->group(function () {
        Route::view('/', 'operador.index')->name('index');
    });
});

require __DIR__.'/checkout.php';
require __DIR__.'/rutas_Integrante3.php';
