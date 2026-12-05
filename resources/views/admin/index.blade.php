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

    <section class="admin-dashboard-kpis row row-cols-1 row-cols-sm-2 row-cols-xl-4 g-3 mt-1 mb-3" aria-label="Resumen de actividad">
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
                        <h2 class="h6 text-light mb-0">Ticket promedio</h2>
                        <i class="bi bi-receipt fs-4 text-primary" aria-hidden="true"></i>
                    </div>
                    <p class="h4 fw-bold text-light text-break mb-2">L {{ number_format($ticketPromedio, 2) }}</p>
                    <p class="small text-body-secondary mb-0">Promedio por venta confirmada</p>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
                        <h2 class="h6 text-light mb-0">Ventas físicas</h2>
                        <i class="bi bi-box-seam fs-4 text-success" aria-hidden="true"></i>
                    </div>
                    <p class="h4 fw-bold text-light text-break mb-2">{{ $cantidadFisicas }}</p>
                    <p class="small text-body-secondary mb-0">{{ number_format($porcentajeFisicas, 1) }}% del total de ventas</p>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
                        <h2 class="h6 text-light mb-0">Ventas digitales</h2>
                        <i class="bi bi-cloud-download fs-4 text-info" aria-hidden="true"></i>
                    </div>
                    <p class="h4 fw-bold text-light text-break mb-2">{{ $cantidadDigitales }}</p>
                    <p class="small text-body-secondary mb-0">{{ number_format($porcentajeDigitales, 1) }}% del total de ventas</p>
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

    <section class="row g-3 mb-4" aria-label="Gráficos de ventas">
        <div class="col-12 col-xl-6">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
                        <h2 class="h6 text-light mb-0">Ventas por plataforma</h2>
                        <i class="bi bi-controller fs-4 text-info" aria-hidden="true"></i>
                    </div>

                    <div id="graficaVentasPlataforma" style="min-height: 320px;"></div>
                </div>
            </div>
        </div>
        <div class="col-12 col-xl-6">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
                        <h2 class="h6 text-light mb-0">Videojuegos más vendidos</h2>
                        <i class="bi bi-trophy fs-4 text-warning" aria-hidden="true"></i>
                    </div>

                    <div id="graficaVideojuegosVendidos" style="min-height: 320px;"></div>
                </div>
            </div>
        </div>
    </section>

    <section class="row g-3 mb-4" aria-label="Sugerencias y promociones">
        <div class="col-12 col-xl-6">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
                        <h2 class="h6 text-light mb-0">Sugerencias de compras</h2>
                        <i class="bi bi-cart-check fs-4 text-success" aria-hidden="true"></i>
                    </div>

                    @forelse ($sugerenciasCompra as $sugerencia)
                        <div class="d-flex justify-content-between align-items-center gap-3 py-3 border-bottom border-secondary">
                            <div class="min-width-0">
                                <p class="text-light fw-semibold mb-1 text-break">
                                    {{ $sugerencia->nombre }}
                                </p>
                                <small class="text-body-secondary">
                                    {{ $sugerencia->usuarios_interesados }} usuarios interesados
                                </small>
                            </div>

                            <div class="text-end flex-shrink-0">
                                <p class="text-light mb-1 fw-bold">
                                    {{ $sugerencia->unidades_vendidas }}
                                </p>
                                <small class="text-body-secondary">Unidades vendidas</small>
                            </div>
                        </div>
                    @empty
                        <p class="text-body-secondary mb-0">
                            No hay suficientes datos para generar sugerencias.
                        </p>
                    @endforelse
                </div>
            </div>
        </div>
        <div class="col-12 col-xl-6">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
                        <h2 class="h6 text-light mb-0">Promociones activas</h2>
                        <i class="bi bi-tags fs-4 text-info" aria-hidden="true"></i>
                    </div>

                    @forelse ($promocionesActivas->take(5) as $promocion)
                        <div class="py-3 border-bottom border-secondary">
                            <div class="d-flex justify-content-between align-items-center gap-2">
                                <p class="text-light fw-semibold mb-1">
                                    {{ $promocion->nombre }}
                                </p>

                                <span class="badge bg-success">Activa</span>
                            </div>

                            <p class="text-body-secondary small mb-1">
                                Descuento:
                                {{ $promocion->tipo_descuento == 1
                                    ? number_format($promocion->valor_descuento, 2) . '%'
                                    : 'L ' . number_format($promocion->valor_descuento, 2) }}
                            </p>

                            <p class="text-body-secondary small mb-0">
                                {{ $promocion->productos_asociados }} variantes asociadas
                            </p>
                        </div>
                    @empty
                        <p class="text-body-secondary mb-0">
                            No hay promociones activas actualmente.
                        </p>
                    @endforelse

                    @if ($promocionesActivas->count() > 5)
                        <p class="small text-body-secondary mt-3 mb-2">Mostrando 5 de {{ $promocionesActivas->count() }} promociones activas.</p>
                    @endif
                    <a href="{{ route('admin.promociones.index') }}" class="d-inline-block mt-2">Ver todas las promociones <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i></a>
                </div>
            </div>
        </div>
        
        
    </section>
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

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            // Ventas por plataforma
            const plataformas = @json($ventasPorPlataforma);

            const graficaPlataformas = document.querySelector('#graficaVentasPlataforma');

            if (graficaPlataformas && typeof ApexCharts !== 'undefined') {
                new ApexCharts(graficaPlataformas, {
                    series: [{
                        name: 'Unidades vendidas',
                        data: plataformas.map(item => Number(item.unidades_vendidas))
                    }],
                    chart: {
                        type: 'bar',
                        height: 320,
                        background: 'transparent',
                        toolbar: { show: false }
                    },
                    xaxis: {
                        categories: plataformas.map(item => item.plataforma),
                        labels: {
                            style: { colors: '#adb5bd' }
                        }
                    },
                    yaxis: {
                        labels: {
                            style: { colors: '#adb5bd' }
                        }
                    },
                    plotOptions: {
                        bar: {
                            borderRadius: 5,
                            columnWidth: '45%',
                            distributed: true
                        }
                    },
                    dataLabels: {
                        enabled: true,
                        style: { colors: ['#ffffff'] }
                    },
                    legend: { show: false },
                    theme: { mode: 'dark' }
                }).render();
            }

            // Videojuegos más vendidos
            const videojuegos = @json($videojuegosMasVendidos);

            const graficaVideojuegos = document.querySelector('#graficaVideojuegosVendidos');

            if (graficaVideojuegos && typeof ApexCharts !== 'undefined') {
                new ApexCharts(graficaVideojuegos, {
                    series: [{
                        name: 'Unidades vendidas',
                        data: videojuegos.map(item => Number(item.unidades_vendidas))
                    }],
                    chart: {
                        type: 'bar',
                        height: 320,
                        background: 'transparent',
                        toolbar: { show: false }
                    },
                    plotOptions: {
                        bar: {
                            horizontal: true,
                            borderRadius: 5,
                            barHeight: '55%'
                        }
                    },
                    xaxis: {
                        categories: videojuegos.map(item => item.nombre),
                        labels: {
                            style: { colors: '#adb5bd' }
                        }
                    },
                    yaxis: {
                        labels: {
                            style: { colors: '#adb5bd' }
                        }
                    },
                    dataLabels: {
                        enabled: true,
                        style: { colors: ['#ffffff'] }
                    },
                    theme: { mode: 'dark' }
                }).render();
            }
        });
    </script>
    @endpush
@endsection
