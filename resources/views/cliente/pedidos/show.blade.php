@extends('layouts.cliente')

@section('title', 'Pedido ' . $pedido->numero_orden . ' — Gaming Store')

@section('content')
@php
    $pago = $pedido->pagos->sortByDesc('id')->first();
    $hayDigital = $pedido->detalles->contains(fn ($d) => (int) $d->variante?->formato === 2);
@endphp
<div class="container py-4 py-md-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1">Pedido {{ $pedido->numero_orden }}</h1>
            <p class="text-muted mb-0">
                <span class="badge text-bg-{{ $pedido->colorEstado() }}">{{ $pedido->etiquetaEstado() }}</span>
                · Pago: <strong>{{ $pago?->etiquetaEstado() ?? '—' }}</strong>
                · {{ $pedido->fecha->format('d/m/Y H:i') }}
            </p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            @if ($hayDigital && \Illuminate\Support\Facades\Route::has('licencias.index'))
                <a href="{{ route('licencias.index') }}" class="btn btn-outline-info">Mis juegos y licencias</a>
            @endif
            <a href="{{ route('pedidos.index') }}" class="btn btn-outline-secondary">Volver a Mis pedidos</a>
        </div>
    </div>

    <div class="row g-4">
        <section class="col-lg-8">
            <div class="card mb-4">
                <div class="card-body">
                    <h2 class="h5 mb-3">Productos del pedido</h2>
                    @foreach ($pedido->detalles as $det)
                        @php $linea = (float) $det->subtotal - (float) $det->descuento; @endphp
                        <div class="d-flex justify-content-between align-items-start gap-3 border-bottom py-3">
                            <div>
                                <strong>{{ $det->nombre_producto }}</strong>
                                <span class="badge {{ (int) $det->variante?->formato === 2 ? 'text-bg-info' : 'text-bg-secondary' }} ms-1">{{ (int) $det->variante?->formato === 2 ? 'Digital' : 'Físico' }}</span>
                                <div class="small text-muted">SKU: {{ $det->sku }} · Cantidad: {{ $det->cantidad }} · L {{ number_format((float) $det->precio_unitario, 2) }} c/u</div>
                                @if ((float) $det->descuento > 0)
                                    <div class="small text-success">Ahorro: L {{ number_format((float) $det->descuento, 2) }}</div>
                                @endif
                            </div>
                            <div class="text-end"><strong>L {{ number_format($linea, 2) }}</strong></div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <h2 class="h5 mb-3">Entrega</h2>
                    <p class="mb-1"><strong>{{ $pedido->etiquetaEntrega() }}</strong></p>
                    @if ((int) $pedido->tipo_entrega === 1 && $pedido->direccion)
                        <p class="text-muted mb-1">{{ $pedido->direccion->calle }}, {{ $pedido->direccion->colonia }}, {{ $pedido->direccion->ciudad }} ({{ $pedido->direccion->departamento }})</p>
                    @endif
                    @if ($pedido->sucursal)
                        <p class="text-muted mb-0">Sucursal: {{ $pedido->sucursal->nombre }}</p>
                    @endif
                </div>
            </div>
        </section>

        <aside class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    <h2 class="h5 mb-3">Resumen</h2>
                    <div class="d-flex justify-content-between"><span>Subtotal</span><span>L {{ number_format((float) $pedido->subtotal, 2) }}</span></div>
                    <div class="d-flex justify-content-between text-success"><span>Descuento</span><span>- L {{ number_format((float) $pedido->descuento, 2) }}</span></div>
                    <div class="d-flex justify-content-between"><span>ISV ({{ number_format((float) $pedido->tasa_isv * 100, 0) }} %)</span><span>L {{ number_format((float) $pedido->ISV, 2) }}</span></div>
                    <div class="d-flex justify-content-between"><span>Envío</span><span>L {{ number_format((float) $pedido->costo_envio, 2) }}</span></div>
                    <hr>
                    <div class="d-flex justify-content-between fs-5"><strong>Total</strong><strong>L {{ number_format((float) $pedido->total, 2) }}</strong></div>
                    @if ($pago)
                        <div class="small text-muted mt-3">
                            Método: {{ $pago->metodoPago?->nombre ?? '—' }}
                            @if ($pago->referencia_transaccion)<br>Referencia: {{ $pago->referencia_transaccion }}@endif
                        </div>
                    @endif
                </div>
            </div>
        </aside>
    </div>
</div>
@endsection