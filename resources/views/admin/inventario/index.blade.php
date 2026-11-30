@extends('layouts.admin')

@section('titulo', 'Inventario')
@section('page-title', 'Inventario físico y bodega')

@section('contenido')
@if ($errors->any())
    <div class="alert alert-danger" role="alert">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if ($totalAlertas > 0)
    <div class="alert alert-warning d-flex flex-wrap justify-content-between align-items-center gap-2" role="alert">
        <span><i class="bi bi-exclamation-triangle me-1" aria-hidden="true"></i>
            {{ $totalAlertas }} {{ $totalAlertas === 1 ? 'producto está' : 'productos están' }} en el stock mínimo o por debajo.</span>
        @if ($soloAlertas)
            <a href="{{ route('admin.inventario.index') }}" class="btn btn-sm btn-outline-dark">Ver todo</a>
        @else
            <a href="{{ route('admin.inventario.index', ['alertas' => 1]) }}" class="btn btn-sm btn-outline-dark">Ver solo alertas</a>
        @endif
    </div>
@endif

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.inventario.index') }}" class="row g-2 mb-3">
            <div class="col-md-5">
                <label for="q" class="visually-hidden">Buscar</label>
                <input type="search" id="q" name="q" value="{{ $buscar }}" class="form-control"
                       placeholder="Buscar por SKU, código de barras o nombre">
            </div>
            <div class="col-md-3">
                <label for="sucursal_id" class="visually-hidden">Sucursal</label>
                <select id="sucursal_id" name="sucursal_id" class="form-select">
                    <option value="">Todas las sucursales</option>
                    @foreach ($sucursales as $sucursal)
                        <option value="{{ $sucursal->id }}" @selected($sucursalId === $sucursal->id)>{{ $sucursal->nombre }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-center">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="alertas" value="1" id="alertas" @checked($soloAlertas)>
                    <label class="form-check-label" for="alertas">Solo alertas</label>
                </div>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button class="btn btn-primary flex-fill" type="submit">Filtrar</button>
                <a href="{{ route('admin.inventario.index') }}" class="btn btn-outline-secondary">Limpiar</a>
            </div>
        </form>

        @include('admin.inventario.partials.tabla')
    </div>
</div>

<div class="card">
    <div class="card-body">
        <h2 class="h5">Últimas entradas por compras</h2>
        <div class="table-responsive">
            <table class="table table-sm align-middle mb-0">
                <thead>
                    <tr>
                        <th scope="col">Compra</th>
                        <th scope="col">Sucursal</th>
                        <th scope="col">Producto</th>
                        <th scope="col">SKU</th>
                        <th scope="col" class="text-end">Cantidad</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($entradas as $entrada)
                        <tr>
                            <td><a href="{{ route('admin.compras.show', $entrada->compra_id) }}">#{{ $entrada->compra_id }}</a></td>
                            <td>{{ $entrada->compra->sucursal->nombre ?? '—' }}</td>
                            <td>{{ $entrada->productoVariante->producto->nombre ?? '—' }}</td>
                            <td>{{ $entrada->productoVariante->sku ?? '—' }}</td>
                            <td class="text-end">+{{ $entrada->cantidad }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-secondary py-3">Aún no hay compras recibidas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection