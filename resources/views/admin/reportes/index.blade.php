@extends('layouts.admin')

@section('titulo', 'Reportes | Panel Administrativo')
@section('page-title', 'Reportes')

@section('contenido')
<section class="row g-3 mb-4" aria-label="Resultados del mes">
    <div class="col-md-6">
        <article class="card h-100"><div class="card-body">
            <p class="text-secondary mb-2">Ingresos del mes</p>
            <p class="h3 text-white mb-0">L {{ number_format($ingresosMes, 2) }}</p>
        </div></article>
    </div>
    <div class="col-md-6">
        <article class="card h-100"><div class="card-body">
            <p class="text-secondary mb-2">Ventas pagadas</p>
            <p class="h3 text-white mb-0">{{ number_format($cantidadVentas) }}</p>
        </div></article>
    </div>
</section>

<section class="row g-3 mb-4" aria-label="Gráficos de ventas del mes">
    <div class="col-xl-6">
        <article class="card h-100"><div class="card-body">
            <h2 class="h5 text-white">Ingresos por día</h2>
            <p class="small text-secondary">Pagos aprobados durante este mes</p>
            <div id="graficaIngresosDiarios" aria-label="Gráfico de ingresos por día"></div>
        </div></article>
    </div>
    <div class="col-xl-6">
        <article class="card h-100"><div class="card-body">
            <h2 class="h5 text-white">Juegos más vendidos</h2>
            <p class="small text-secondary">Unidades vendidas por videojuego</p>
            <div id="graficaJuegosReporte" aria-label="Gráfico de videojuegos más vendidos"></div>
        </div></article>
    </div>
    <div class="col-xl-6">
        <article class="card h-100"><div class="card-body">
            <h2 class="h5 text-white">Ventas por plataforma</h2>
            <p class="small text-secondary">Unidades vendidas según plataforma</p>
            <div id="graficaPlataformasReporte" aria-label="Gráfico de ventas por plataforma"></div>
        </div></article>
    </div>
    <div class="col-xl-6">
        <article class="card h-100"><div class="card-body">
            <h2 class="h5 text-white">Formato de venta</h2>
            <p class="small text-secondary">Unidades físicas y digitales</p>
            <div id="graficaFormatoReporte" aria-label="Gráfico de formato físico y digital"></div>
        </div></article>
    </div>
</section>

<section class="card border-0 shadow-sm" aria-labelledby="juegos-mas-vendidos">
    <div class="card-body p-4">
        <div class="mb-3">
            <h2 id="juegos-mas-vendidos" class="h5 text-white">Juegos más vendidos este mes</h2>
            <p class="text-secondary mb-0">Unidades incluidas en ventas con pago aprobado · {{ $fechaActual->format('m/Y') }}</p>
        </div>
        <div class="table-responsive">
            <table class="table table-dark table-hover align-middle mb-0">
                <thead><tr><th scope="col">Videojuego</th><th scope="col" class="text-end">Unidades vendidas</th></tr></thead>
                <tbody>
                    @forelse ($juegosMasVendidos as $juego)
                        <tr><td>{{ $juego->nombre }}</td><td class="text-end">{{ number_format($juego->unidades_vendidas) }}</td></tr>
                    @empty
                        <tr><td colspan="2" class="text-center text-secondary py-4">Todavía no hay ventas pagadas este mes.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const ingresosDiarios = @json($ingresosDiarios);
    const juegos = @json($juegosMasVendidos);
    const plataformas = @json($ventasPorPlataforma);
    const formatos = @json($ventasPorFormato);
    const opcionesBase = {
        chart: { background: 'transparent', toolbar: { show: false }, foreColor: '#adb5bd' },
        theme: { mode: 'dark' },
        noData: { text: 'Sin ventas para mostrar' }
    };

    if (typeof ApexCharts === 'undefined') return;

    new ApexCharts(document.querySelector('#graficaIngresosDiarios'), {
        ...opcionesBase,
        series: [{ name: 'Ingresos (L)', data: ingresosDiarios.map(item => Number(item.total)) }],
        chart: { ...opcionesBase.chart, type: 'area', height: 280 },
        stroke: { curve: 'smooth', width: 3 },
        xaxis: { categories: ingresosDiarios.map(item => item.dia.slice(8, 10)) },
        yaxis: { labels: { formatter: valor => 'L ' + Number(valor).toFixed(0) } },
        dataLabels: { enabled: false },
        colors: ['#36cfc9'],
        fill: { type: 'gradient', gradient: { opacityFrom: 0.35, opacityTo: 0.05 } }
    }).render();

    new ApexCharts(document.querySelector('#graficaJuegosReporte'), {
        ...opcionesBase,
        series: [{ name: 'Unidades', data: juegos.map(item => Number(item.unidades_vendidas)) }],
        chart: { ...opcionesBase.chart, type: 'bar', height: 280 },
        plotOptions: { bar: { horizontal: true, borderRadius: 4, barHeight: '55%' } },
        xaxis: { categories: juegos.map(item => item.nombre) },
        dataLabels: { enabled: true },
        colors: ['#8b5cf6']
    }).render();

    new ApexCharts(document.querySelector('#graficaPlataformasReporte'), {
        ...opcionesBase,
        series: [{ name: 'Unidades', data: plataformas.map(item => Number(item.unidades_vendidas)) }],
        chart: { ...opcionesBase.chart, type: 'bar', height: 280 },
        plotOptions: { bar: { borderRadius: 4, distributed: true, columnWidth: '50%' } },
        xaxis: { categories: plataformas.map(item => item.plataforma) },
        dataLabels: { enabled: true },
        legend: { show: false },
        colors: ['#36cfc9', '#8b5cf6', '#f59e0b', '#f472b6', '#60a5fa']
    }).render();

    new ApexCharts(document.querySelector('#graficaFormatoReporte'), {
        ...opcionesBase,
        series: formatos.map(item => Number(item.unidades_vendidas)),
        labels: formatos.map(item => item.formato),
        chart: { ...opcionesBase.chart, type: 'donut', height: 280 },
        legend: { position: 'bottom' },
        dataLabels: { enabled: true },
        colors: ['#f59e0b', '#36cfc9']
    }).render();
});
</script>
@endpush
@endsection
