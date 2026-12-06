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
                            <option value="{{ $opcion->id }}" data-available="{{ $opcion->disponible ? 'true' : 'false' }}" data-stock="{{ $opcion->stock }}" data-sku="{{ $opcion->sku }}" data-price="{{ $opcion->precio }}" data-original-price="{{ $opcion->precio_original }}" data-promo="{{ $opcion->promocion }}" data-promo-end="{{ $opcion->vence_promocion }}" data-format="{{ $opcion->formato }}">
                                {{ $opcion->nombre_variante ?: 'Presentación '.$loop->iteration }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endif
            @if ($variantes->count() === 1)
                <span hidden data-product-variant data-id="{{ $variante->id }}" data-available="{{ $variante->disponible ? 'true' : 'false' }}" data-stock="{{ $variante->stock }}" data-sku="{{ $variante->sku }}" data-price="{{ $variante->precio }}" data-original-price="{{ $variante->precio_original }}" data-promo="{{ $variante->promocion }}" data-promo-end="{{ $variante->vence_promocion }}" data-format="{{ $variante->formato }}"></span>
            @endif
            <div class="game-availability">
                <span class="availability-check" aria-hidden="true">✓</span>
                <span id="productVariantAvailability">{{ $variante->disponible ? 'En stock · '.$variante->stock.' unidades' : 'Agotado' }}</span>
                <strong>SKU: <span id="productVariantSku">{{ $variante->sku }}</span></strong>
            </div>

            <div class="game-detail-price-row" id="productVariantPriceRow">
                @if ($variante->promocion)<del class="game-old-price">L {{ number_format((float) $variante->precio_original, 2) }}</del>@endif
                <strong class="game-detail-price" id="productVariantPrice">L {{ number_format((float) $variante->precio, 2) }}</strong>
                @if ($variante->promocion)<span class="game-promo-badge">Oferta</span>@endif
            </div>
            <p class="game-promo-expiry" id="productPromoExpiry" @if (!$variante->promocion) hidden @endif>@if ($variante->promocion)Promoción «{{ $variante->promocion }}» válida hasta el {{ \Illuminate\Support\Carbon::parse($variante->vence_promocion)->format('d/m/Y H:i') }}.@endif</p>
            <div class="game-purchase-actions" data-purchase-actions
                 data-cart-url="{{ route('carrito.agregar') }}"
                 data-checkout-url="{{ route('checkout.index') }}"
                 data-wishlist-url="{{ route('lista-deseos.agregar') }}"
                 data-login-url="{{ route('login') }}"
                 data-csrf="{{ csrf_token() }}"
                 data-authenticated="{{ auth()->check() ? 'true' : 'false' }}">
                <button class="game-buy-button" type="button" data-purchase-action="buy" @disabled(! $variante->disponible)>Comprar ahora</button>
                <button class="game-cart-button" type="button" data-purchase-action="cart" @disabled(! $variante->disponible)>Agregar al carrito</button>
                <button class="game-wishlist-button" type="button" data-purchase-action="wishlist" aria-label="Guardar en lista de deseos" aria-pressed="false"><span aria-hidden="true">♡</span> Guardar en lista de deseos</button>
                <p class="purchase-feedback" data-purchase-feedback role="status" aria-live="polite" hidden></p>
            </div>
            <a class="game-back-link" href="{{ session('gamingstore.catalog_url', route('tienda.catalogo')) }}">← Volver al catálogo</a>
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
        const promo = chosen.dataset.promo;
        const row = document.getElementById('productVariantPriceRow');
        row.querySelector('.game-old-price')?.remove(); row.querySelector('.game-promo-badge')?.remove();
        if (promo) {
            const old = document.createElement('del'); old.className = 'game-old-price';
            old.textContent = new Intl.NumberFormat('es-HN', { style: 'currency', currency: 'HNL' }).format(Number(chosen.dataset.originalPrice));
            const badge = document.createElement('span'); badge.className = 'game-promo-badge'; badge.textContent = 'Oferta';
            row.prepend(old); row.append(badge);
        }
        const expiry = document.getElementById('productPromoExpiry');
        expiry.hidden = !promo;
        expiry.textContent = promo ? `Promoción «${promo}» válida hasta el ${new Date(chosen.dataset.promoEnd.replace(' ', 'T')).toLocaleString('es-HN')}.` : '';
    };
    selector?.addEventListener('change', render);
    render();
})();
</script>
@endpush
@endsection
