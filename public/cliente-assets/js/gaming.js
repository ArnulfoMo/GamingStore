'use strict';

document.addEventListener('DOMContentLoaded', () => {
    const slides = [...document.querySelectorAll('[data-launch-slide]')];
    const dots = [...document.querySelectorAll('[data-launch-dot]')];
    const count = document.getElementById('launchCount');
    const previous = [...document.querySelectorAll('[data-launch-prev]')];
    const next = [...document.querySelectorAll('[data-launch-next]')];
    let current = 0;
    let timer = null;
    let trailerTimer = null;
    let hoveringLaunch = false;

    function stopRotation() {
        if (timer) clearInterval(timer);
        timer = null;
    }

    function startRotation() {
        stopRotation();
        if (slides.length > 1) timer = setInterval(() => show(current + 1), 4000);
    }

    function show(index) {
        if (!slides.length) return;
        current = (index + slides.length) % slides.length;
        slides.forEach((slide) => stopLaunchTrailer(slide));
        slides.forEach((slide, i) => { slide.hidden = i !== current; });
        dots.forEach((dot, i) => dot.setAttribute('aria-current', String(i === current)));
        if (count) count.textContent = String(current + 1).padStart(2, '0') + ' / ' + String(slides.length).padStart(2, '0');
        if (hoveringLaunch) scheduleLaunchTrailer();
    }

    function stopLaunchTrailer(slide) {
        const frame = slide?.querySelector('.launch-video');
        if (!frame) return;
        frame.src = '';
        frame.hidden = true;
    }

    function scheduleLaunchTrailer() {
        clearTimeout(trailerTimer);
        trailerTimer = setTimeout(() => {
            const slide = slides[current];
            const frame = slide?.querySelector('.launch-video');
            const source = frame?.dataset.videoSrc;
            if (!hoveringLaunch || !source) return;
            const url = new URL(source);
            const videoId = url.pathname.split('/').filter(Boolean).pop();
            url.searchParams.set('autoplay', '1');
            url.searchParams.set('mute', '1');
            url.searchParams.set('controls', '1');
            url.searchParams.set('playsinline', '1');
            if (videoId) { url.searchParams.set('loop', '1'); url.searchParams.set('playlist', videoId); }
            frame.src = url.toString();
            frame.hidden = false;
        }, 650);
    }

    slides.forEach((slide) => {
        const artwork = slide.querySelector('.launch-screen');
        artwork?.addEventListener('pointerenter', () => {
            hoveringLaunch = true;
            stopRotation();
            scheduleLaunchTrailer();
        });
        artwork?.addEventListener('pointerleave', () => {
            hoveringLaunch = false;
            clearTimeout(trailerTimer);
            stopLaunchTrailer(slide);
            startRotation();
        });
    });
    previous.forEach((button) => button.addEventListener('click', () => { show(current - 1); startRotation(); }));
    next.forEach((button) => button.addEventListener('click', () => { show(current + 1); startRotation(); }));
    dots.forEach((dot) => dot.addEventListener('click', () => {
        show(Number(dot.dataset.launchDot));
        startRotation();
    }));
    show(0);
    startRotation();

    const catalogForm = document.getElementById('catalogFilters');
    const results = document.getElementById('catalogResults');
    const headerSearch = document.getElementById('catalogSearch');
    const catalogSearch = document.getElementById('catalogQuery');
    let fetchTimer = null;

    async function loadCatalog(url = null) {
        if (!catalogForm || !results) return;
        const target = new URL(url || catalogForm.action, window.location.origin);
        if (!url) {
            const values = new FormData(catalogForm);
            target.search = '';
            for (const [key, value] of values.entries()) {
                if (String(value).trim() !== '') target.searchParams.set(key, value);
            }
        }

        results.classList.add('is-loading');
        try {
            const response = await fetch(target.toString(), {
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'text/html' }
            });
            if (!response.ok) throw new Error('No se pudo cargar el catálogo.');
            stopActivePreview();
            results.innerHTML = await response.text();
            window.history.replaceState({}, '', target.toString());
        } catch (error) {
            results.innerHTML = '<p class="catalog-error">No se pudo actualizar el catálogo. Intenta otra vez.</p>';
        } finally {
            results.classList.remove('is-loading');
        }
    }

    function scheduleCatalogSearch() {
        clearTimeout(fetchTimer);
        fetchTimer = setTimeout(() => loadCatalog(), 250);
    }

    catalogForm?.addEventListener('submit', (event) => {
        event.preventDefault();
        loadCatalog();
    });
    catalogForm?.querySelectorAll('select,input[type="checkbox"]').forEach((field) => {
        field.addEventListener('change', () => loadCatalog());
    });
    catalogSearch?.addEventListener('input', () => {
        if (headerSearch) headerSearch.value = catalogSearch.value;
        scheduleCatalogSearch();
    });
    headerSearch?.addEventListener('input', () => {
        if (catalogSearch) catalogSearch.value = headerSearch.value;
        scheduleCatalogSearch();
    });
    document.getElementById('gamingSearchForm')?.addEventListener('submit', (event) => {
        event.preventDefault();
        catalogSearch?.focus();
        loadCatalog();
    });

    results?.addEventListener('click', (event) => {
        const pageLink = event.target.closest('.pagination a');
        if (!pageLink) return;
        event.preventDefault();
        loadCatalog(pageLink.href);
    });

    let previewTimer = null;
    let previewCard = null;
    function stopCardPreview(card) {
        card?.querySelector('[data-trailer-preview]')?.replaceChildren();
        card?.classList.remove('is-previewing');
    }
    function stopActivePreview() {
        clearTimeout(previewTimer);
        stopCardPreview(previewCard);
        previewCard = null;
    }
    document.addEventListener('pointerover', (event) => {
        const card = event.target.closest('.product[data-trailer-url]');
        if (!card || card === previewCard || !card.dataset.trailerUrl) return;
        stopActivePreview();
        previewCard = card;
        previewTimer = setTimeout(() => {
            if (previewCard !== card || !card.matches(':hover')) return;
            const preview = card.querySelector('[data-trailer-preview]');
            if (!preview || preview.querySelector('iframe')) return;
            const frame = document.createElement('iframe');
            const url = new URL(card.dataset.trailerUrl);
            const id = url.pathname.split('/').filter(Boolean).pop();
            url.searchParams.set('autoplay', '1');
            url.searchParams.set('mute', '1');
            url.searchParams.set('controls', '1');
            if (id) { url.searchParams.set('loop', '1'); url.searchParams.set('playlist', id); }
            frame.src = url.toString();
            frame.title = 'Vista previa del tráiler';
            frame.allow = 'autoplay; encrypted-media; picture-in-picture';
            preview.append(frame);
            card.classList.add('is-previewing');
        }, 650);
    });
    document.addEventListener('pointerout', (event) => {
        const card = event.target.closest('.product[data-trailer-url]');
        if (!card || card.contains(event.relatedTarget)) return;
        if (previewCard === card) stopActivePreview();
        else stopCardPreview(card);
    });

    const gameOptions = document.getElementById('gameVariantData');
    const gamePlatform = document.getElementById('gamePlatform');
    const gameEdition = document.getElementById('gameEdition');
    const gameFormat = document.getElementById('gameFormat');
    const productVariantSelect = document.getElementById('productVariantSelect');

    function updateGameVariant() {
        if (!gameOptions) return;
        const option = [...gameOptions.options].find((item) =>
            (!gamePlatform || item.dataset.platform === gamePlatform.value) &&
            (!gameEdition || item.dataset.edition === gameEdition.value) &&
            (!gameFormat || item.dataset.format === gameFormat.value)
        ) || gameOptions.options[0];
        if (!option) return;
        gameOptions.value = option.value;
        if (gamePlatform) gamePlatform.value = option.dataset.platform;
        if (gameEdition) gameEdition.value = option.dataset.edition;
        if (gameFormat) gameFormat.value = option.dataset.format;
        const price = document.getElementById('gameVariantPrice');
        const summary = document.getElementById('gameVariantSummary');
        const availability = document.getElementById('gameVariantAvailability');
        if (price) price.textContent = 'L ' + Number(option.dataset.price).toLocaleString('es-HN', { minimumFractionDigits: 2 });
        if (summary) summary.textContent = option.dataset.platform + ' · ' + option.dataset.edition + ' · ' + (option.dataset.format === 'Digital' ? 'Descarga digital' : 'Formato físico');
        if (availability) availability.textContent = option.dataset.availability;
    }
    [gamePlatform, gameEdition, gameFormat].forEach((select) => select?.addEventListener('change', updateGameVariant));
    updateGameVariant();

    function updateProductVariant() {
        const option = productVariantSelect?.selectedOptions[0];
        if (!option) return;
        const sku = document.getElementById('productVariantSku');
        const price = document.getElementById('productVariantPrice');
        if (sku) sku.textContent = option.dataset.sku || '';
        if (price) price.textContent = 'L ' + Number(option.dataset.price).toLocaleString('es-HN', { minimumFractionDigits: 2 });
    }
    productVariantSelect?.addEventListener('change', updateProductVariant);
    updateProductVariant();
});

document.addEventListener('DOMContentLoaded', () => {
    const actions = document.querySelector('[data-purchase-actions]');
    if (!actions) return;

    const feedback = actions.querySelector('[data-purchase-feedback]');

    function selectedVariantId() {
        const gameVariant = document.getElementById('gameVariantData');
        if (gameVariant) return gameVariant.value;

        const productVariant = document.getElementById('productVariantSelect');
        if (productVariant) return productVariant.value;

        return document.querySelector('[data-product-variant]')?.dataset.id || '';
    }

    function showFeedback(message, error = false) {
        if (!feedback) return;
        feedback.textContent = message;
        feedback.hidden = !message;
        feedback.classList.toggle('is-error', error);
    }

    function updateCount(selector, count) {
        document.querySelectorAll(selector).forEach((badge) => {
            badge.textContent = count;
            badge.dataset.count = count;
        });
    }

    actions.addEventListener('click', async (event) => {
        const button = event.target.closest('[data-purchase-action]');
        if (!button || button.disabled) return;

        const action = button.dataset.purchaseAction;
        if (action === 'wishlist' && actions.dataset.authenticated !== 'true') {
            window.location.assign(actions.dataset.loginUrl);
            return;
        }

        const variantId = selectedVariantId();
        if (!variantId) {
            showFeedback('Selecciona una presentación disponible.', true);
            return;
        }

        const url = action === 'wishlist' ? actions.dataset.wishlistUrl : actions.dataset.cartUrl;
        button.disabled = true;
        showFeedback('Procesando…');

        try {
            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': actions.dataset.csrf,
                },
                body: JSON.stringify({ producto_variante_id: Number(variantId), cantidad: 1 }),
            });
            const result = await response.json().catch(() => ({}));

            if (response.status === 401) {
                window.location.assign(actions.dataset.loginUrl);
                return;
            }
            if (!response.ok) {
                const validationMessage = result.errors ? Object.values(result.errors).flat().join(' ') : '';
                throw new Error(validationMessage || result.message || 'No se pudo completar la acción. Inténtalo de nuevo.');
            }

            if (action === 'wishlist') {
                updateCount('.js-wishlist-count', result.cantidad);
                button.classList.add('is-saved');
                button.setAttribute('aria-pressed', 'true');
                button.innerHTML = '<span aria-hidden="true">♥</span> Guardado en lista de deseos';
                showFeedback('Se agregó a tu lista de deseos.');
            } else {
                updateCount('.js-cart-count', result.cantidad);
                showFeedback('Se agregó al carrito.');
                if (action === 'buy') {
                    window.location.assign(actions.dataset.checkoutUrl);
                    return;
                }
            }
        } catch (error) {
            showFeedback(error.message, true);
        } finally {
            button.disabled = false;
        }
    });
});
