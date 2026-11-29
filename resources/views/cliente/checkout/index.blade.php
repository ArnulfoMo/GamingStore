@extends('layouts.cliente')

@section('title', 'Pago — Gaming Store')

@section('content')
<div class="container py-4 py-md-5">
    <div class="mb-4">
        <h1 class="h3 mb-1">Finalizar compra</h1>
        <p class="text-muted mb-0">Elige tu entrega y tu método de pago.</p>
    </div>

    <div class="card text-center">
        <div class="card-body py-5 px-4">
            <i class="fas fa-credit-card fa-2x text-muted mb-3" aria-hidden="true"></i>
            <h2 class="h5">Esta sección estará disponible muy pronto</h2>
            <p class="text-muted mb-3">Estamos preparando el proceso de pago.</p>
            <a href="{{ route('carrito.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1" aria-hidden="true"></i>Volver al carrito
            </a>
        </div>
    </div>
</div>
@endsection