@extends('layouts.admin')

@section('title', 'Gestión de ventas — Gaming Store')

@section('contenido')
<style>
    .ventas-admin-wrap svg {
        width: 16px !important;
        height: 16px !important;
        max-width: 16px !important;
        max-height: 16px !important;
        display: inline-block !important;
    }

    .ventas-admin-wrap nav[role="navigation"] > div:first-child {
        display: none;
    }

    .ventas-admin-wrap .pagination {
        display: flex;
        flex-wrap: wrap;
        gap: 4px;
        margin: 0;
        padding: 0;
        list-style: none;
    }
</style>

<div class="admin-section ventas-admin-wrap">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="admin-page-title mb-1">Ventas</h2>
            <p class="text-muted mb-0">Consulta, filtra y administra el estado de las ventas realizadas.</p>
        </div>
    </div>

    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <div class="admin-card mb-4">
        <div class="admin-card-body">
            <form method="GET" action="{{ route('admin.ventas.index') }}" class="row g-2 align-items-center">
                <div class="col-md-6">
                    <input
                        type="text"
                        name="buscar"
                        value="{{ request('buscar') }}"
                        class="form-control admin-input"
                        placeholder="Buscar por orden, ID o cliente..."
                    >
                </div>
                <div class="col-md-4">
                    <select name="estado" class="form-select admin-input">
                        <option value="">Todos los estados</option>
                        @foreach (\App\Models\Venta::ESTADOS as $codigo => $nombre)
                            <option value="{{ $codigo }}" @selected(request('estado') == $codigo)>{{ $nombre }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-grid">
                    <button type="submit" class="btn btn-primary">Filtrar</button>
                </div>
            </form>
        </div>
    </div>

    <div class="admin-card">
        <div class="admin-card-body p-0">
            <div class="table-responsive">
                <table class="table admin-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Orden</th>
                            <th>Cliente</th>
                            <th>Sucursal</th>
                            <th>Fecha</th>
                            <th>Pago</th>
                            <th>Estado</th>
                            <th class="text-end">Total</th>
                            <th class="text-end">Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($ventas as $venta)
                            @php
                                $ultimoPago = $venta->pagos->sortByDesc('id')->first();
                            @endphp
                            <tr>
                                <td><strong>{{ $venta->numero_orden ?? '#' . $venta->id }}</strong></td>
                                <td>{{ $venta->usuario->name ?? $venta->usuario->email ?? '—' }}</td>
                                <td>{{ $venta->sucursal->nombre ?? '—' }}</td>
                                <td>{{ \Illuminate\Support\Carbon::parse($venta->fecha ?? $venta->created_at)->format('d/m/Y H:i') }}</td>
                                <td>{{ $ultimoPago?->etiquetaEstado() ?? '—' }}</td>
                                <td><span class="badge bg-{{ $venta->colorEstado() }}">{{ $venta->etiquetaEstado() }}</span></td>
                                <td class="text-end">L {{ number_format((float) $venta->total, 2) }}</td>
                                <td class="text-end">
                                    <a href="{{ route('admin.ventas.show', $venta) }}" class="btn btn-sm btn-outline-light">Detalle</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">No se encontraron ventas con esos criterios.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-3">
        {{ $ventas->links() }}
    </div>
</div>
@endsection