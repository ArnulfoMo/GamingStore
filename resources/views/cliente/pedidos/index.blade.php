@extends('layouts.cliente')

@section('title', 'Mis pedidos — Gaming Store')

@section('content')
<div class="container py-4 py-md-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1">Mis pedidos</h1>
            <p class="text-muted mb-0">Consulta el estado de tus compras, pagos y entregas.</p>
        </div>
        <a href="{{ url('/') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1" aria-hidden="true"></i>Seguir comprando
        </a>
    </div>

    @if ($pedidos->isEmpty())
        <div class="card text-center">
            <div class="card-body py-5 px-4">
                <h2 class="h5">Todavía no tienes pedidos</h2>
                <p class="text-muted mb-3">Cuando completes una compra aparecerá aquí con su estado y detalle.</p>
                <a href="{{ url('/') }}" class="btn btn-brand">Explorar catálogo</a>
            </div>
        </div>
    @else
        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Orden</th>
                                <th>Fecha</th>
                                <th>Pago</th>
                                <th>Estado</th>
                                <th class="text-end">Total</th>
                                <th class="text-end">Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pedidos as $pedido)
                                @php
                                    $ultimoPago = $pedido->pagos->sortByDesc('id')->first();
                                @endphp
                                <tr>
                                    <td><strong>{{ $pedido->numero_orden ?? '#'.$pedido->id }}</strong></td>
                                    <td>{{ \Illuminate\Support\Carbon::parse($pedido->fecha ?? $pedido->created_at)->format('d/m/Y H:i') }}</td>
                                    <td>{{ $ultimoPago?->etiquetaEstado() ?? '—' }}</td>
                                    <td><span class="badge text-bg-{{ $pedido->colorEstado() }}">{{ $pedido->etiquetaEstado() }}</span></td>
                                    <td class="text-end">L {{ number_format((float) $pedido->total, 2) }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('pedidos.show', $pedido) }}" class="btn btn-sm btn-outline-primary">Ver detalle</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="mt-3">
            {{ $pedidos->links() }}
        </div>
    @endif
</div>
@endsection