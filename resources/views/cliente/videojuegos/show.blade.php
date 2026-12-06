@extends('layouts.cliente')

@section('title', $producto->nombre.' — GamingStore')

@section('content')
@php
    $primeraVariante = $variantes->first();
    $requisitos = trim((string) $producto->requisitos_tecnicos);
    $trailerId = null;
    if ($producto->trailer_embed_url && preg_match('~/embed/([A-Za-z0-9_-]{11})~', $producto->trailer_embed_url, $coincidenciaTrailer)) {
        $trailerId = $coincidenciaTrailer[1];
    }
    $fechaPrimeraVariante = $primeraVariante?->fecha_disponibilidad
        ? \Illuminate\Support\Carbon::parse($primeraVariante->fecha_disponibilidad)
        : null;
    $disponibilidadPrimeraVariante = $primeraVariante?->preventa ? 'Disponible en preventa' : ($fechaPrimeraVariante && $fechaPrimeraVariante->isFuture() && $primeraVariante?->disponible
        ? 'Disponible desde '.$fechaPrimeraVariante->format('d/m/Y')
        : ($primeraVariante && $primeraVariante->stock > 0
            ? ((int) $primeraVariante->formato === 2
                ? $primeraVariante->stock.' claves disponibles'
                : 'En stock · '.$primeraVariante->stock.' unidades')
            : 'Agotado'));
@endphp

<div class="game-detail-page">
    <div class="game-detail-container">
        <nav class="game-breadcrumb" aria-label="Ruta de navegación">
            <a href="{{ route('inicio') }}">GamingStore</a><span aria-hidden="true">/</span><span>{{ $producto->nombre }}</span>
        </nav>

        <section class="game-detail-card" aria-labelledby="game-title">
            <div class="game-media">
            <div class="game-artwork" @if ($producto->trailer_embed_url) data-hover-trailer @endif>
                @if ($producto->imagen_url)
                    <img id="gameMainArtwork" src="{{ $producto->imagen_url }}" alt="Portada de {{ $producto->nombre }}" fetchpriority="high">
                @else
                    <div id="gameArtworkPlaceholder" class="game-artwork-placeholder" aria-label="Portada pendiente">
                        <span>GAMINGSTORE</span>
                        <strong>{{ $producto->nombre }}</strong>
                        <i aria-hidden="true">GS</i>
                    </div>
                @endif
                @if ($producto->trailer_embed_url)
                    <iframe id="gameArtworkTrailer" class="game-artwork-trailer" data-trailer-src="{{ $producto->trailer_embed_url }}" title="Tráiler de {{ $producto->nombre }}"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            referrerpolicy="strict-origin-when-cross-origin" allowfullscreen hidden></iframe>
                @endif
                @if (count($producto->galeria) + ($producto->trailer_embed_url ? 1 : 0) > 1)
                    <div class="game-gallery-controls" aria-label="Controles de galería">
                        <button type="button" data-gallery-prev aria-label="Imagen anterior">‹</button>
                        <button type="button" data-gallery-next aria-label="Imagen siguiente">›</button>
                    </div>
                @endif
            </div>
                @if (count($producto->galeria) + ($producto->trailer_embed_url ? 1 : 0) > 1)
                    <div class="game-gallery" aria-label="Tráiler y galería de {{ $producto->nombre }}" data-gallery-carousel data-interval="4000">
                        @if ($producto->trailer_embed_url)
                            <button class="game-gallery-thumb game-gallery-video-thumb" type="button" data-gallery-trailer
                                    data-gallery-alt="Tráiler de {{ $producto->nombre }}" aria-label="Reproducir tráiler de {{ $producto->nombre }}">
                                @if ($trailerId)<img src="https://img.youtube.com/vi/{{ $trailerId }}/hqdefault.jpg" alt="" loading="lazy">@endif
                                <span aria-hidden="true">▶</span>
                            </button>
                        @endif
                        @foreach ($producto->galeria as $indice => $imagen)
                            <button class="game-gallery-thumb {{ $loop->first ? 'is-active' : '' }}" type="button"
                                    data-gallery-src="{{ $imagen }}"
                                    data-gallery-cover="{{ $loop->first ? 'true' : 'false' }}"
                                    data-gallery-alt="{{ $indice === 0 ? 'Portada' : 'Captura '.($indice) }} de {{ $producto->nombre }}"
                                    aria-label="Ver {{ $indice === 0 ? 'portada' : 'captura '.($indice) }}">
                                <img src="{{ $imagen }}" alt="" loading="lazy">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="game-purchase-panel">
                <div class="game-labels">
                    @if ($producto->clasificacion)<span class="game-rating">{{ $producto->clasificacion }}</span>@endif
                    @if ($producto->es_preventa)<span class="game-preorder">Preventa</span>@endif
                    @foreach ($generos as $genero)<span class="game-genre">{{ $genero }}</span>@endforeach
                </div>

                <h1 id="game-title">{{ $producto->nombre }}</h1>
                <p class="game-description">{{ $producto->descripcion ?: $producto->descripcion_producto ?: 'Descubre este videojuego en GamingStore.' }}</p>

                @if ($variantes->isNotEmpty())
                    @php
                        $opcionesPlataforma = $variantes->pluck('plataforma')->filter()->unique()->values();
                        $opcionesEdicion = $variantes->pluck('edicion')->filter()->unique()->values();
                        $opcionesFormato = $variantes->map(fn ($variante) => (int) $variante->formato === 2 ? 'Digital' : 'Físico')->unique()->values();
                    @endphp
                    <div class="game-variant-fields">
                    <div class="game-variant-field">
                    <label class="variant-label" for="gamePlatform">Plataforma</label>
                    <select id="gamePlatform" class="game-variant-select">
                        @foreach ($opcionesPlataforma as $opcion)
                            <option value="{{ $opcion }}">{{ $opcion }}</option>
                        @endforeach
                    </select>
                    </div>
                    <div class="game-variant-field">
                    <label class="variant-label" for="gameEdition">Edición</label>
                    <select id="gameEdition" class="game-variant-select">
                        @foreach ($opcionesEdicion as $opcion)
                            <option value="{{ $opcion }}">{{ $opcion }}</option>
                        @endforeach
                    </select>
                    </div>
                    <div class="game-variant-field">
                    <label class="variant-label" for="gameFormat">Formato</label>
                    <select id="gameFormat" class="game-variant-select">
                        @foreach ($opcionesFormato as $opcion)
                            <option value="{{ $opcion }}">{{ $opcion }}</option>
                        @endforeach
                    </select>
                    </div>
                    </div>
                    @if ($producto->nombre === 'Grand Theft Auto VI')
                        <p class="payment-note">La versión física de GTA VI se entrega como código digital en caja, sin disco.</p>
                    @endif

                    <select id="gameVariantData" hidden aria-hidden="true" tabindex="-1">
                        @foreach ($variantes as $variante)
                            @php
                                $formatoNombre = (int) $variante->formato === 2 ? 'Digital' : 'Físico';
                                $stockDisponible = (int) $variante->stock > 0;
                                $fechaVariante = $variante->fecha_disponibilidad ? \Illuminate\Support\Carbon::parse($variante->fecha_disponibilidad) : null;
                                $disponibilidad = $variante->preventa ? 'Disponible en preventa' : ($fechaVariante && $fechaVariante->isFuture() && $variante->disponible
                                    ? 'Disponible desde '.$fechaVariante->format('d/m/Y')
                                    : ($stockDisponible
                                        ? ((int) $variante->formato === 2
                                            ? $variante->stock.' claves disponibles'
                                            : 'En stock · '.$variante->stock.' unidades')
                                        : 'Agotado'));
                            @endphp
                            <option value="{{ $variante->id }}"
                                    data-available="{{ $variante->disponible ? 'true' : 'false' }}"
                                    data-price="{{ $variante->precio }}"
                                    data-original-price="{{ $variante->precio_original }}"
                                    data-promo="{{ $variante->promocion }}"
                                    data-promo-end="{{ $variante->vence_promocion }}"
                                    data-format="{{ $formatoNombre }}"
                                    data-platform="{{ $variante->plataforma ?: 'Plataforma por confirmar' }}"
                                    data-edition="{{ $variante->edicion ?: 'Edición estándar' }}"
                                    data-availability="{{ $disponibilidad }}"
                                    @selected($loop->first)>
                                {{ $variante->plataforma ?: 'Sin plataforma' }} · {{ $variante->edicion ?: 'Estándar' }} · {{ $formatoNombre }}
                            </option>
                        @endforeach
                    </select>

                    <div class="game-availability" aria-live="polite">
                        <span class="availability-check" aria-hidden="true">✓</span>
                        <span id="gameVariantSummary">{{ $primeraVariante->plataforma ?: 'Plataforma por confirmar' }} · {{ $primeraVariante->edicion ?: 'Edición estándar' }} · {{ (int) $primeraVariante->formato === 2 ? 'Descarga digital' : 'Formato físico' }}</span>
                        <strong id="gameVariantAvailability">{{ $disponibilidadPrimeraVariante }}</strong>
                    </div>

                    <div class="game-detail-price-row" id="gameVariantPriceRow">
                        @if ($primeraVariante->promocion)<del class="game-old-price">L {{ number_format((float) $primeraVariante->precio_original, 2) }}</del>@endif
                        <strong class="game-detail-price" id="gameVariantPrice">L {{ number_format((float) $primeraVariante->precio, 2) }}</strong>
                        @if ($primeraVariante->promocion)<span class="game-promo-badge">Oferta</span>@endif
                    </div>
                    <p class="game-promo-expiry" id="gamePromoExpiry" @if (!$primeraVariante->promocion) hidden @endif>Promoción{{ $primeraVariante->promocion ? ' «'.$primeraVariante->promocion.'»' : '' }} válida hasta el {{ $primeraVariante->vence_promocion ? \Illuminate\Support\Carbon::parse($primeraVariante->vence_promocion)->format('d/m/Y H:i') : '' }}.</p>
                    <div class="game-purchase-actions" data-purchase-actions
                         data-cart-url="{{ route('carrito.agregar') }}"
                         data-checkout-url="{{ route('checkout.index') }}"
                         data-wishlist-url="{{ route('lista-deseos.agregar') }}"
                         data-login-url="{{ route('login') }}"
                         data-csrf="{{ csrf_token() }}"
                         data-authenticated="{{ auth()->check() ? 'true' : 'false' }}">
                        <button class="game-buy-button" type="button" data-purchase-action="buy" @disabled(! $primeraVariante->disponible)>
                            {{ $producto->es_preventa ? 'Reservar preventa' : 'Comprar ahora' }}
                        </button>
                        <button class="game-cart-button" type="button" data-purchase-action="cart" @disabled(! $primeraVariante->disponible)>Agregar al carrito</button>
                        <button class="game-wishlist-button" type="button" data-purchase-action="wishlist" aria-label="Guardar en lista de deseos" aria-pressed="false"><span aria-hidden="true">♡</span> Guardar en lista de deseos</button>
                        <p class="purchase-feedback" data-purchase-feedback role="status" aria-live="polite" hidden></p>
                    </div>
                @else
                    <div class="empty-catalog game-no-variants"><strong>Este juego aún no tiene variantes de venta.</strong><span>El administrador debe agregar una plataforma, formato y precio.</span></div>
                @endif

                <a class="game-back-link" href="{{ session('gamingstore.catalog_url', route('tienda.catalogo')) }}">← Volver al catálogo</a>
            </div>
        </section>

        @if ($requisitos)
            <section class="game-requirements">
                <h2>Requisitos técnicos</h2>
                <pre>{{ $requisitos }}</pre>
            </section>
        @endif
    </div>
</div>

@push('scripts')
<script>
    (() => {
        const mainArtwork = document.getElementById('gameMainArtwork');
        const trailerFrame = document.getElementById('gameArtworkTrailer');
        const galleryButtons = [...document.querySelectorAll('[data-gallery-src], [data-gallery-trailer]')];
        const imageButtons = galleryButtons.filter((button) => button.hasAttribute('data-gallery-src'));
        const gallery = document.querySelector('[data-gallery-carousel]');
        const galleryArea = gallery?.closest('.game-media');
        const placeholder = document.getElementById('gameArtworkPlaceholder');
        let activeImage = Math.max(0, imageButtons.findIndex((button) => button.classList.contains('is-active')));
        let galleryTimer;
        let hoverTrailerTimer;
        const showImage = (index) => {
            if (!mainArtwork || !imageButtons.length) return;
            activeImage = (index + imageButtons.length) % imageButtons.length;
            const button = imageButtons[activeImage];
            mainArtwork.src = button.dataset.gallerySrc;
            mainArtwork.alt = button.dataset.galleryAlt || '';
            mainArtwork.hidden = false;
            if (placeholder) placeholder.hidden = true;
            if (trailerFrame) { trailerFrame.src = ''; trailerFrame.hidden = true; delete trailerFrame.dataset.hoverPreview; }
            galleryButtons.forEach((item) => item.classList.toggle('is-active', item === button));
        };
        const playTrailer = () => {
            if (!trailerFrame) return;
            const trailerThumb = galleryButtons.find((button) => button.hasAttribute('data-gallery-trailer'));
            const trailerUrl = trailerFrame.dataset.trailerSrc;
            stopGallery();
            delete trailerFrame.dataset.hoverPreview;
            if (mainArtwork) mainArtwork.hidden = true;
            if (placeholder) placeholder.hidden = true;
            trailerFrame.hidden = false;
            trailerFrame.src = `${trailerUrl}&controls=1&autoplay=1`;
            if (trailerThumb) {
                galleryButtons.forEach((item) => item.classList.toggle('is-active', item === trailerThumb));
            }
        };
        const artwork = document.querySelector('[data-hover-trailer]');
        const startHoverTrailer = (event) => {
            if (!trailerFrame || event.pointerType === 'touch') return;
            window.clearTimeout(hoverTrailerTimer);
            hoverTrailerTimer = window.setTimeout(() => {
                if (!artwork.matches(':hover')) return;
                const url = new URL(trailerFrame.dataset.trailerSrc);
                const videoId = url.pathname.split('/').filter(Boolean).pop();
                url.searchParams.set('autoplay', '1');
                url.searchParams.set('mute', '1');
                url.searchParams.set('controls', '1');
                url.searchParams.set('playsinline', '1');
                url.searchParams.set('loop', '1');
                if (videoId) url.searchParams.set('playlist', videoId);
                stopGallery();
                if (mainArtwork) mainArtwork.hidden = true;
                if (placeholder) placeholder.hidden = true;
                trailerFrame.dataset.hoverPreview = 'true';
                trailerFrame.hidden = false;
                trailerFrame.src = url.toString();
                artwork.classList.add('is-playing');
            }, 650);
        };
        const stopHoverTrailer = () => {
            window.clearTimeout(hoverTrailerTimer);
            if (trailerFrame?.dataset.hoverPreview !== 'true') return;
            delete trailerFrame.dataset.hoverPreview;
            trailerFrame.src = '';
            trailerFrame.hidden = true;
            artwork.classList.remove('is-playing');
            if (mainArtwork) mainArtwork.hidden = false;
            startGallery();
        };
        artwork?.addEventListener('pointerenter', startHoverTrailer);
        artwork?.addEventListener('pointerleave', stopHoverTrailer);
        const stopGallery = () => window.clearInterval(galleryTimer);
        const startGallery = () => {
            stopGallery();
            if (imageButtons.length > 1 && (!trailerFrame || trailerFrame.hidden)) {
                galleryTimer = window.setInterval(() => showImage(activeImage + 1), Number(gallery?.dataset.interval || 4000));
            }
        };
        galleryButtons.forEach((button) => {
            button.addEventListener('click', () => {
                if (button.hasAttribute('data-gallery-trailer')) playTrailer();
                else { showImage(imageButtons.indexOf(button)); startGallery(); }
            });
        });
        galleryArea?.querySelector('[data-gallery-prev]')?.addEventListener('click', () => { showImage(activeImage - 1); startGallery(); });
        galleryArea?.querySelector('[data-gallery-next]')?.addEventListener('click', () => { showImage(activeImage + 1); startGallery(); });
        galleryArea?.addEventListener('focusin', stopGallery);
        galleryArea?.addEventListener('focusout', (event) => { if (!galleryArea.contains(event.relatedTarget)) startGallery(); });
        document.addEventListener('visibilitychange', () => document.hidden ? stopGallery() : startGallery());
        startGallery();

        const sourceSelector = document.getElementById('gameVariantData');
        if (!sourceSelector) return;
        const platformSelector = document.getElementById('gamePlatform');
        const editionSelector = document.getElementById('gameEdition');
        const formatSelector = document.getElementById('gameFormat');
        const variants = [...sourceSelector.options];

        const setOptions = (selector, values, preferred) => {
            const previousValue = preferred || selector.value;
            selector.replaceChildren(...values.map((value) => new Option(value, value)));
            selector.disabled = values.length < 2;
            selector.value = values.includes(previousValue) ? previousValue : (values[0] || '');
        };

        const renderVariant = () => {
            const platform = platformSelector.value;
            const editionVariants = variants.filter((variant) => variant.dataset.platform === platform);
            const editionValues = [...new Set(editionVariants.map((variant) => variant.dataset.edition))];
            setOptions(editionSelector, editionValues);

            const formatVariants = editionVariants.filter((variant) => variant.dataset.edition === editionSelector.value);
            const formatValues = [...new Set(formatVariants.map((variant) => variant.dataset.format))];
            setOptions(formatSelector, formatValues);

            const option = formatVariants.find((variant) => variant.dataset.format === formatSelector.value);
            if (!option) return;
            sourceSelector.value = option.value;
            const price = Number(option.dataset.price || 0);
            document.getElementById('gameVariantPrice').textContent = new Intl.NumberFormat('es-HN', {
                style: 'currency', currency: 'HNL', minimumFractionDigits: 2,
            }).format(price);
            const promo = option.dataset.promo;
            const priceRow = document.getElementById('gameVariantPriceRow');
            priceRow.querySelector('.game-old-price')?.remove();
            priceRow.querySelector('.game-promo-badge')?.remove();
            if (promo) {
                const old = document.createElement('del'); old.className = 'game-old-price';
                old.textContent = new Intl.NumberFormat('es-HN', { style: 'currency', currency: 'HNL' }).format(Number(option.dataset.originalPrice));
                const badge = document.createElement('span'); badge.className = 'game-promo-badge'; badge.textContent = 'Oferta';
                priceRow.prepend(old); priceRow.append(badge);
            }
            const expiry = document.getElementById('gamePromoExpiry');
            expiry.hidden = !promo;
            expiry.textContent = promo ? `Promoción «${promo}» válida hasta el ${new Date(option.dataset.promoEnd.replace(' ', 'T')).toLocaleString('es-HN')}.` : '';
            document.getElementById('gameVariantSummary').textContent = `${option.dataset.platform} · ${option.dataset.edition} · ${option.dataset.format === 'Digital' ? 'Descarga digital' : 'Formato físico'}`;
            document.getElementById('gameVariantAvailability').textContent = option.dataset.availability;
        };

        const platformValues = [...new Set(variants.map((variant) => variant.dataset.platform))];
        setOptions(platformSelector, platformValues, variants[0]?.dataset.platform);
        [platformSelector, editionSelector, formatSelector].forEach((selector) => selector.addEventListener('change', renderVariant));
        renderVariant();
    })();
</script>
@endpush
@endsection
