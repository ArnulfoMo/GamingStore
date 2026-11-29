@extends('layouts.admin')

@section('titulo', 'Panel Administrativo')
@section('page-title', 'Resumen general')

@section('page-actions')
    <span class="admin-date"><i class="bi bi-calendar3" aria-hidden="true"></i> {{ now()->format('d / m / Y') }}</span>
@endsection

@section('contenido')
    <section class="admin-welcome" aria-labelledby="bienvenida-titulo">
        <div class="admin-welcome-content">
            <span class="admin-pill"><span></span> Tu centro de administración</span>
            <h2 id="bienvenida-titulo">Tu tienda.<br><span>El siguiente nivel.</span></h2>
            <p>Bienvenido{{ auth()->check() ? ', ' . auth()->user()->name : '' }}. Organiza tu catálogo y gestiona la operación de Gaming Store desde un solo lugar.</p>
            <a href="{{ route('inicio') }}" class="btn btn-primary"><i class="bi bi-shop me-2" aria-hidden="true"></i>Ir a la tienda <i class="bi bi-arrow-up-right ms-2" aria-hidden="true"></i></a>
        </div>
        <div class="admin-welcome-art" aria-hidden="true"><div class="admin-orbit"></div><i class="bi bi-controller"></i><span>GAMING STORE</span></div>
    </section>

    <div class="admin-section-heading">
        <div><h2>Gestión de la tienda</h2><p>Todo lo que necesitas para tu operación diaria.</p></div>
        <span class="admin-section-label">Módulos</span>
    </div>

    @php($modulos = [
        ['ruta' => 'admin.videojuegos.index', 'nombre' => 'Videojuegos', 'texto' => 'Juegos, plataformas, géneros y portadas.', 'icono' => 'bi-controller'],
        ['ruta' => 'admin.productos.index', 'nombre' => 'Productos', 'texto' => 'Consolas y accesorios vendibles.', 'icono' => 'bi-box-seam'],
        ['ruta' => 'admin.ediciones.index', 'nombre' => 'Ediciones', 'texto' => 'Ediciones estándar, deluxe y especiales.', 'icono' => 'bi-collection'],
        ['ruta' => 'admin.variantes.index', 'nombre' => 'Variantes', 'texto' => 'SKU, formato, precio y plataforma.', 'icono' => 'bi-ui-checks'],
        ['ruta' => 'admin.promociones.index', 'nombre' => 'Promociones', 'texto' => 'Ofertas y descuentos de la tienda.', 'icono' => 'bi-percent'],
        ['ruta' => 'admin.categorias.index', 'nombre' => 'Categorías', 'texto' => 'Catálogo de categorías de productos.', 'icono' => 'bi-tags'],
        ['ruta' => 'admin.plataformas.index', 'nombre' => 'Plataformas', 'texto' => 'Consolas y sistemas disponibles.', 'icono' => 'bi-display'],
        ['ruta' => 'admin.generos.index', 'nombre' => 'Géneros', 'texto' => 'Clasificación de los videojuegos.', 'icono' => 'bi-collection-play'],
        ['ruta' => 'admin.clasificaciones-esrb.index', 'nombre' => 'Clasificaciones ESRB', 'texto' => 'Edades y contenido de los juegos.', 'icono' => 'bi-shield-check'],
        ['ruta' => 'admin.desarrolladores.index', 'nombre' => 'Desarrolladores', 'texto' => 'Estudios asociados a los juegos.', 'icono' => 'bi-code-slash'],
        ['ruta' => 'admin.inventario.index', 'nombre' => 'Inventario', 'texto' => 'Existencias por sucursal.', 'icono' => 'bi-boxes'],
        ['ruta' => 'admin.ventas.index', 'nombre' => 'Ventas', 'texto' => 'Registro de ventas.', 'icono' => 'bi-cart-check'],
    ])
    <div class="row g-3 mb-4">
        @foreach($modulos as $modulo)
            <div class="col-sm-6 col-xl-4">
                <a class="admin-module-card" href="{{ route($modulo['ruta']) }}">
                    <span class="admin-module-icon"><i class="bi {{ $modulo['icono'] }}" aria-hidden="true"></i></span>
                    <span><strong>{{ $modulo['nombre'] }}</strong><small>{{ $modulo['texto'] }}</small></span>
                    <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                </a>
            </div>
        @endforeach
    </div>

    <section class="admin-workspace-note" aria-labelledby="espacio-titulo">
        <span class="admin-note-icon"><i class="bi bi-layout-sidebar-inset" aria-hidden="true"></i></span>
        <div><h2 id="espacio-titulo">Un espacio para cada tarea</h2><p>Desde el menú lateral puedes administrar videojuegos, productos, sus variantes y los catálogos de referencia.</p></div>
        <span class="admin-note-tag">Administración</span>
    </section>
@endsection
