@extends('layouts.cliente')

@section('title', $producto->nombre.' — GamingStore')

@section('content')
<div class="game-detail-page">
    <div class="game-detail-container">
        <nav class="game-breadcrumb" aria-label="Ruta de navegación">
            <a href="{{ route('inicio') }}">GamingStore</a><span aria-hidden="true">/</span>
            <a href="{{ route('inicio', ['tipo' => 'productos']) }}">Productos</a><span aria-hidden="true">/</span>
            <span>{{ $producto->nombre }}</span>
        </nav>

        <section class="game-detail-card" aria-labelledby="product-title">
        <div class="game-media">
            <div class="game-artwork">
                @if ($imagenUrl)
                    <img src="{{ $imagenUrl }}" alt="{{ $producto->nombre }}" fetchpriority="high">
                @else
                    <div class="game-artwork-placeholder"><span>GAMINGSTORE</span><strong>{{ $producto->nombre }}</strong><i aria-hidden="true">GS</i></div>
                @endif
            </div>
        </div>

        <div class="game-purchase-panel">
            <div class="game-labels">
                @if ($producto->categoria)<span class="game-rating">{{ $producto->categoria }}</span>@endif
                <span class="game-preorder">Formato físico</span>
            </div>
            <h1 id="product-title">{{ $producto->nombre }}</h1>
            <p class="game-description">{{ $producto->descripcion ?: 'Producto disponible en GamingStore.' }}</p>

            @if ($variantes->count() > 1)
                <div class="game-variant-field">
                    <label class="variant-label" for="productVariantSelect">Elige una presentación</label>
                    <select id="productVariantSelect" class="game-variant-select">
                        @foreach ($variantes as $opcion)
                            <option value="{{ $opcion->id }}" data-sku="{{ $opcion->sku }}" data-price="{{ $opcion->precio }}" data-format="{{ $opcion->formato }}">
                                {{ $opcion->nombre_variante ?: 'Presentación '.$loop->iteration }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endif
            @if ($variantes->count() === 1)
                <span hidden data-product-variant data-id="{{ $variante->id }}" data-sku="{{ $variante->sku }}" data-price="{{ $variante->precio }}" data-format="{{ $variante->formato }}"></span>
            @endif
            <div class="game-availability">
                <span class="availability-check" aria-hidden="true">✓</span>
                <span>Disponible</span>
                <strong>SKU: <span id="productVariantSku">{{ $variante->sku }}</span></strong>
            </div>

            <div class="game-detail-price" id="productVariantPrice">L {{ number_format((float) $variante->precio, 2) }}</div>
            <div class="game-purchase-actions" data-purchase-actions
                 data-cart-url="{{ route('carrito.agregar') }}"
                 data-cart-page="{{ route('carrito.index') }}"
                 data-wishlist-url="{{ route('lista-deseos.agregar') }}"
                 data-login-url="{{ route('login') }}"
                 data-csrf="{{ csrf_token() }}"
                 data-authenticated="{{ auth()->check() ? 'true' : 'false' }}">
                <button class="game-buy-button" type="button" data-purchase-action="buy">Comprar ahora</button>
                <button class="game-cart-button" type="button" data-purchase-action="cart">Agregar al carrito</button>
                <button class="game-wishlist-button" type="button" data-purchase-action="wishlist" aria-label="Guardar en lista de deseos" aria-pressed="false"><span aria-hidden="true">♡</span> Guardar en lista de deseos</button>
                <p class="purchase-feedback" data-purchase-feedback role="status" aria-live="polite" hidden></p>
            </div>
            <a class="game-back-link" href="{{ session('gamingstore.catalog_url', route('inicio')) }}">← Volver a productos</a>
        </div>
        </section>
    </div>
</div>
@push('scripts')
<script>
(() => {
    const selector = document.getElementById('productVariantSelect');
    const render = () => {
        const chosen = selector?.selectedOptions[0] || document.querySelector('[data-product-variant]');
        if (!chosen) return;
        document.getElementById('productVariantSku').textContent = chosen.dataset.sku;
        document.getElementById('productVariantPrice').textContent = new Intl.NumberFormat('es-HN', { style: 'currency', currency: 'HNL', minimumFractionDigits: 2 }).format(Number(chosen.dataset.price));
    };
    selector?.addEventListener('change', render);
    render();
})();
</script>
@endpush
@endsection
