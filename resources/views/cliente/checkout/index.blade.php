@extends('layouts.cliente')

@section('title', 'Pago — Gaming Store')

@section('content')
<div class="container py-4 py-md-5">
    <div class="mb-4">
        <h1 class="h3 mb-1">Finalizar compra</h1>
        <p class="text-muted mb-0">Elige tu entrega y tu método de pago.</p>
    </div>

    @if ($items->isEmpty())
        <div class="card text-center"><div class="card-body py-5 px-4"><h2 class="h5">Tu carrito está vacío</h2><a href="{{ route('carrito.index') }}" class="btn btn-outline-secondary">Volver al carrito</a></div></div>
    @else
        <div class="row g-4">
            <section class="col-lg-8" aria-label="Artículos de la compra">
                <div class="card"><div class="card-body">
                    <h2 class="h5 mb-3">Resumen de productos</h2>
                    @foreach ($items as $item)
                        <div class="d-flex justify-content-between gap-3 border-bottom py-3">
                            <div><strong>{{ $item['nombre'] }}</strong><div class="small text-muted">{{ $item['variante'] }} · Cantidad: {{ $item['cantidad'] }}</div>
                                @if ($item['promocion'])<div class="small text-success">{{ $item['promocion'] }} · vigente hasta {{ \Illuminate\Support\Carbon::parse($item['vence'])->format('d/m/Y H:i') }}</div>@endif
                            </div>
                            <div class="text-end">@if ($item['promocion'])<del class="d-block text-muted small">L {{ number_format($item['precio_original'], 2) }}</del>@endif<strong class="{{ $item['promocion'] ? 'text-success' : '' }}">L {{ number_format($item['precio'], 2) }}</strong><small class="d-block">L {{ number_format($item['subtotal'], 2) }}</small></div>
                        </div>
                    @endforeach
                    <div class="d-flex justify-content-between pt-3 fs-5"><span>Subtotal</span><strong>L {{ number_format($subtotal, 2) }}</strong></div>
                </div></div>
            </section>
            <aside class="col-lg-4"><div class="card"><div class="card-body">
                <i class="fas fa-credit-card fa-2x text-muted mb-3" aria-hidden="true"></i>
                <h2 class="h5">Pago</h2><p class="text-muted mb-3">Estamos preparando el proceso de pago. Los precios promocionales indicados tienen la fecha de vencimiento mostrada junto a cada producto.</p>
                <a href="{{ route('carrito.index') }}" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-1" aria-hidden="true"></i>Volver al carrito</a>
            </div></div></aside>
        </div>
    @endif
</div>
@endsection
