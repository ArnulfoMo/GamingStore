@extends('layouts.admin')

@section('titulo', 'Panel Administrativo')
@section('page-title', 'Resumen general')

@section('page-actions')
    <span class="admin-date"><i class="bi bi-calendar3" aria-hidden="true"></i> {{ $fechaActual->format('d / m / Y') }}</span>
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

    <section class="row row-cols-1 row-cols-sm-2 row-cols-xl-3 row-cols-xxl-5 g-3 mt-1 mb-3" aria-label="Resumen de actividad">
        <div class="col">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
                        <h2 class="h6 text-light mb-0">Ingresos totales</h2>
                        <i class="bi bi-wallet2 fs-4 text-success" aria-hidden="true"></i>
                    </div>
                    <p class="h4 fw-bold text-light text-break mb-2">L {{ number_format($ingresosTotales, 2) }}</p>
                    <p class="small text-body-secondary mb-0">Pagos aprobados de todos los meses</p>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
                        <h2 class="h6 text-light mb-0">Ingresos del mes</h2>
                        <i class="bi bi-cash-stack fs-4 text-success" aria-hidden="true"></i>
                    </div>
                    <p class="h4 fw-bold text-light text-break mb-2">L {{ number_format($ingresosMes, 2) }}</p>
                    <p class="small text-body-secondary mb-0">Pagos aprobados de {{ $fechaActual->format('m/Y') }}</p>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
                        <h2 class="h6 text-light mb-0">Ventas del mes</h2>
                        <i class="bi bi-bag-check fs-4 text-info" aria-hidden="true"></i>
                    </div>
                    <p class="h4 fw-bold text-light mb-2">{{ number_format($ventasMes) }}</p>
                    <p class="small text-body-secondary mb-0">Con pago aprobado</p>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
                        <h2 class="h6 text-light mb-0">Usuarios registrados</h2>
                        <i class="bi bi-people fs-4 text-primary" aria-hidden="true"></i>
                    </div>
                    <p class="h4 fw-bold text-light mb-2">{{ number_format($usuariosRegistrados) }}</p>
                    <p class="small text-body-secondary mb-0">Total de cuentas</p>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
                        <h2 class="h6 text-light mb-0">Alertas de inventario</h2>
                        <i class="bi bi-exclamation-triangle fs-4 text-warning" aria-hidden="true"></i>
                    </div>
                    <p class="h4 fw-bold text-light mb-2">{{ number_format($alertasInventario) }}</p>
                    <p class="small text-body-secondary mb-0">Stock mínimo o inferior por sucursal</p>
                </div>
            </div>
        </div>
    </section>
    <p class="small text-body-secondary mb-4">Los ingresos totales, los ingresos del mes y las ventas del mes excluyen las ventas canceladas y reembolsadas.</p>

    <section class="card mb-4" aria-labelledby="ultimas-ventas-titulo">
        <div class="card-body">
            <h2 id="ultimas-ventas-titulo" class="h5 text-light mb-3">Últimas 5 ventas</h2>
            @php($estadosVenta = [
                1 => ['Pendiente', 'text-bg-warning'],
                2 => ['Pagada', 'text-bg-success'],
                3 => ['En proceso', 'text-bg-info'],
                4 => ['Completada', 'text-bg-primary'],
                5 => ['Cancelada', 'text-bg-secondary'],
                6 => ['Reembolsada', 'text-bg-danger'],
            ])
            <div class="table-responsive">
                <table class="table align-middle text-nowrap mb-0">
                    <thead>
                        <tr>
                            <th scope="col">Número de orden</th>
                            <th scope="col">Cliente</th>
                            <th scope="col">Fecha</th>
                            <th scope="col" class="text-end">Total</th>
                            <th scope="col">Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($ultimasVentas as $venta)
                            <tr>
                                <td>{{ $venta->numero_orden }}</td>
                                <td class="text-wrap">{{ $venta->usuario->name ?? 'Usuario no disponible' }}</td>
                                <td>{{ $venta->fecha->timezone('America/Tegucigalpa')->format('d/m/Y H:i') }}</td>
                                <td class="text-end">L {{ number_format($venta->total, 2) }}</td>
                                <td><span class="badge {{ $estadosVenta[$venta->estado][1] ?? 'text-bg-secondary' }}">{{ $estadosVenta[$venta->estado][0] ?? 'Desconocido' }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-body-secondary py-4">Todavía no hay ventas registradas.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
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
