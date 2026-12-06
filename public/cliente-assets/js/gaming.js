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
    const headerSearchForm = document.getElementById('gamingSearchForm');
    const headerSuggestions = document.getElementById('headerSearchSuggestions');
    const catalogSuggestions = document.getElementById('catalogSearchSuggestions');
    const searchFields = [
        { input: headerSearch, panel: headerSuggestions },
        { input: catalogSearch, panel: catalogSuggestions },
    ].filter(({ input, panel }) => input && panel);
    let suggestionTimer = null;
    let catalogRequestNumber = 0;
    let suggestionRequestNumber = 0;

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, character => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;',
        })[character]);
    }

    function money(value) {
        return Number(value || 0).toLocaleString('en-US', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2,
        });
    }

    function closeSuggestions(input, panel) {
        if (!panel) return;
        panel.classList.remove('show');
        if (input) input.setAttribute('aria-expanded', 'false');
    }

    function showSuggestions(products, query, input, panel) {
        if (!input || !panel || query.trim().length < 2) {
            closeSuggestions(input, panel);
            return;
        }

        const form = headerSearchForm;
        const matches = (products || []).slice(0, 6);
        if (!matches.length) {
            panel.innerHTML = `<div class="suggestion-item text-muted"><span class="s-name">No encontramos coincidencias para “${escapeHtml(query)}”.</span></div>`;
        } else {
            panel.innerHTML = matches.map((producto) => {
                const base = producto.videojuego_id ? form?.dataset.gameBase : form?.dataset.productBase;
                const href = `${base || ''}/${encodeURIComponent(producto.id)}`;
                const nombre = escapeHtml(producto.nombre);
                const imagen = producto.imagen_url
                    ? `<img src="${escapeHtml(producto.imagen_url)}" alt="" loading="lazy">`
                    : '<span class="suggestion-placeholder" aria-hidden="true">🎮</span>';
                const tipo = producto.videojuego_id ? 'Videojuego' : 'Consola o accesorio';
                return `<a class="suggestion-item" role="option" aria-selected="false" href="${href}">${imagen}<span><span class="s-name d-block">${nombre}</span><span class="s-cat">${tipo} · Desde L ${money(producto.precio)}</span></span></a>`;
            }).join('');
        }

        panel.classList.add('show');
        input.setAttribute('aria-expanded', 'true');
    }

    function closeAllSuggestions() {
        clearTimeout(suggestionTimer);
        suggestionRequestNumber++;
        searchFields.forEach(({ input, panel }) => closeSuggestions(input, panel));
    }

    function scheduleSuggestions(query, input, panel) {
        closeAllSuggestions();
        const requestNumber = suggestionRequestNumber;
        if (query.trim().length < 2 || !headerSearchForm?.dataset.apiUrl) {
            return;
        }

        suggestionTimer = setTimeout(async () => {
            const url = new URL(headerSearchForm.dataset.apiUrl, window.location.origin);
            url.searchParams.set('q', query.trim());
            url.searchParams.set('per_page', '6');

            try {
                const response = await fetch(url.toString(), { headers: { Accept: 'application/json' } });
                const payload = await response.json();
                if (requestNumber !== suggestionRequestNumber || !response.ok || document.activeElement !== input) return;
                showSuggestions(payload.data, query, input, panel);
            } catch (error) {
                if (requestNumber === suggestionRequestNumber) closeSuggestions(input, panel);
            }
        }, 250);
    }

    function renderCatalog(payload) {
        const productos = Array.isArray(payload.data) ? payload.data : [];
        if (!productos.length) {
            return '<div class="empty-catalog"><strong>No encontramos artículos con esos filtros.</strong><span>Cambia o limpia algún filtro para ver más resultados.</span></div>';
        }

        const contenido = productos.map((producto, indice) => {
            const esJuego = Boolean(producto.videojuego_id);
            const distintivo = esJuego ? 'GAMINGSTORE' : 'EQUIPO GAMING';
            const tipo = esJuego ? 'Videojuego' : 'Producto';
            const nombre = escapeHtml(producto.nombre);
            const urlImagen = escapeHtml(producto.imagen_url);
            const trailer = esJuego ? escapeHtml(producto.trailer_embed_url) : '';
            const base = esJuego ? results.dataset.gameBase : results.dataset.productBase;
            const href = `${base}/${encodeURIComponent(producto.id)}`;
            const oferta = Boolean(producto.en_oferta);
            const portada = producto.imagen_url
                ? `<img src="${urlImagen}" alt="" loading="lazy">`
                : `<span class="cover-art-mark" aria-hidden="true">${esJuego ? 'GS' : 'HW'}</span>`;
            const promocion = oferta
                ? `<del class="promo-price-old">Desde L ${money(producto.precio_original)}</del>`
                : '';
            const clasesPrecio = oferta ? 'promo-price-current' : '';
            const plataformas = escapeHtml(producto.plataformas || 'Varias plataformas');
            const formatos = escapeHtml(producto.formatos || 'Disponible');

            return `<article class="product" data-trailer-url="${trailer}">
                <a class="product-link" href="${href}" aria-label="Ver ${nombre}">
                    <div class="cover cover-${(indice % 5) + 1}">
                        ${portada}
                        ${trailer ? '<div class="product-preview" data-trailer-preview aria-hidden="true"></div>' : ''}
                        <span class="cover-title"><small>${distintivo}</small>${nombre}</span>
                    </div>
                    <div class="product-info">
                        <span class="badge">${tipo}${oferta ? ' · Oferta' : ''}</span>
                        <h3 class="product-name">${nombre}</h3>
                        <div class="product-meta">${plataformas}</div>
                        <div class="product-price">${promocion}<span class="${clasesPrecio}">Desde L ${money(producto.precio)}</span><small>${formatos}</small></div>
                    </div>
                </a>
                <div class="catalog-card-actions">
                    ${producto.agotado ? '<span class="catalog-stock-label">Agotado</span>' : ''}
                    ${esJuego ? `<button type="button" class="catalog-buy-button" data-quick-purchase="buy" data-product-id="${encodeURIComponent(producto.id)}" ${producto.agotado ? 'disabled' : ''}>Comprar ahora</button>
                    <button type="button" data-quick-purchase="cart" data-product-id="${encodeURIComponent(producto.id)}" ${producto.agotado ? 'disabled' : ''}><i class="fas fa-cart-plus" aria-hidden="true"></i> Agregar al carrito</button>` : ''}
                    <a href="${href}">Ver ${esJuego ? 'juego' : 'producto'} <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
                </div>
            </article>`;
        }).join('');

        const meta = payload.meta || {};
        const pagina = Number(meta.current_page || 1);
        const ultimaPagina = Number(meta.last_page || 1);
        let paginacion = '';

        if (ultimaPagina > 1) {
            const enlaces = [];
            for (let numero = 1; numero <= ultimaPagina; numero++) {
                enlaces.push(`<li class="page-item ${numero === pagina ? 'active' : ''}"><a class="page-link" href="${escapeHtml(catalogPageUrl(numero))}" data-api-page="${numero}" ${numero === pagina ? 'aria-current="page"' : ''}>${numero}</a></li>`);
            }
            paginacion = `<div class="catalog-pagination"><nav aria-label="Páginas del catálogo"><ul class="pagination"><li class="page-item ${pagina <= 1 ? 'disabled' : ''}"><a class="page-link" href="${escapeHtml(catalogPageUrl(Math.max(1, pagina - 1)))}" data-api-page="${Math.max(1, pagina - 1)}" aria-label="Anterior">‹</a></li>${enlaces.join('')}<li class="page-item ${pagina >= ultimaPagina ? 'disabled' : ''}"><a class="page-link" href="${escapeHtml(catalogPageUrl(Math.min(ultimaPagina, pagina + 1)))}" data-api-page="${Math.min(ultimaPagina, pagina + 1)}" aria-label="Siguiente">›</a></li></ul></nav></div>`;
        }

        return `<div class="product-grid" id="storeProducts">${contenido}</div>${paginacion}`;
    }

    function catalogPageUrl(page) {
        const params = new URLSearchParams(new FormData(catalogForm));
        params.set('page', String(page));
        return storeUrl(params);
    }

    function storeUrl(params) {
        const query = new URLSearchParams(params);
        query.delete('per_page');
        for (const [key, value] of [...query.entries()]) {
            if (String(value).trim() === '') query.delete(key);
        }
        if (query.get('plataforma') === 'all') query.delete('plataforma');
        const search = query.toString();
        return window.location.pathname + (search ? `?${search}` : '') + window.location.hash;
    }

    async function loadCatalog(page = 1) {
        if (!catalogForm || !results) return;
        const requestNumber = ++catalogRequestNumber;
        const params = new URLSearchParams(new FormData(catalogForm));
        for (const [key, value] of [...params.entries()]) {
            if (String(value).trim() === '') params.delete(key);
        }
        params.set('per_page', '12');
        if (page > 1) params.set('page', String(page));
        else params.delete('page');

        const target = new URL(results.dataset.apiUrl, window.location.origin);
        target.search = params.toString();

        results.classList.add('is-loading');
        results.setAttribute('aria-busy', 'true');
        try {
            const response = await fetch(target.toString(), {
                headers: { 'Accept': 'application/json' }
            });
            const payload = await response.json();
            if (!response.ok) throw new Error(payload.message || 'No se pudo cargar el catálogo.');
            if (requestNumber !== catalogRequestNumber) return;
            stopActivePreview();
            results.innerHTML = renderCatalog(payload);
            const total = document.getElementById('catalogTotal');
            if (total) total.textContent = `${payload.meta?.total || 0} productos`;
            window.history.replaceState({}, '', storeUrl(params));
        } catch (error) {
            if (requestNumber !== catalogRequestNumber) return;
            results.innerHTML = '<p class="catalog-error">No se pudo actualizar el catálogo. Intenta otra vez.</p>';
        } finally {
            if (requestNumber === catalogRequestNumber) {
                results.classList.remove('is-loading');
                results.removeAttribute('aria-busy');
            }
        }
    }

    catalogForm?.addEventListener('submit', (event) => {
        event.preventDefault();
        closeAllSuggestions();
        if (headerSearch) headerSearch.value = catalogSearch.value;
        loadCatalog();
    });
    catalogForm?.querySelectorAll('select,input[type="checkbox"]').forEach((field) => {
        field.addEventListener('change', () => { closeAllSuggestions(); loadCatalog(); });
    });
    headerSearchForm?.addEventListener('submit', (event) => {
        closeAllSuggestions();
        if (!catalogForm || !results) return;
        event.preventDefault();
        if (catalogSearch) catalogSearch.value = headerSearch.value;
        loadCatalog();
    });

    document.querySelectorAll('[data-catalog-view]').forEach((button) => {
        button.addEventListener('click', () => {
            results?.classList.toggle('catalog-list-view', button.dataset.catalogView === 'list');
            document.querySelectorAll('[data-catalog-view]').forEach((option) => {
                option.setAttribute('aria-pressed', String(option === button));
            });
        });
    });

    document.addEventListener('click', (event) => {
        if (!searchFields.some(({ input, panel }) => input.contains(event.target) || panel.contains(event.target))) {
            closeAllSuggestions();
        }
    });
    searchFields.forEach(({ input, panel }) => {
        input.addEventListener('input', () => {
            scheduleSuggestions(input.value, input, panel);
        });
        input.addEventListener('focus', () => scheduleSuggestions(input.value, input, panel));
        input.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') closeAllSuggestions();
            if (event.key === 'ArrowDown' && panel.classList.contains('show')) {
                event.preventDefault();
                panel.querySelector('a')?.focus({ preventScroll: true });
            }
        });
        panel.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                input.focus({ preventScroll: true });
                closeAllSuggestions();
            }
        });
    });

    results?.addEventListener('click', (event) => {
        const pageLink = event.target.closest('.pagination a');
        if (!pageLink) return;
        event.preventDefault();
        if (pageLink.closest('.disabled, .active')) return;
        loadCatalog(Number(pageLink.dataset.apiPage || new URL(pageLink.href).searchParams.get('page') || 1));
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

    function updatePurchaseAvailability(available) {
        document.querySelectorAll('[data-purchase-action="buy"], [data-purchase-action="cart"]').forEach((button) => {
            button.disabled = !available;
        });
        const summary = document.querySelector('.game-availability');
        summary?.classList.toggle('is-unavailable', !available);
        const mark = summary?.querySelector('.availability-check');
        if (mark) mark.textContent = available ? '✓' : '×';
    }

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
        updatePurchaseAvailability(option.dataset.available === 'true');
    }
    [gamePlatform, gameEdition, gameFormat].forEach((select) => select?.addEventListener('change', updateGameVariant));
    updateGameVariant();

    function updateProductVariant() {
        const option = productVariantSelect?.selectedOptions[0] || document.querySelector('[data-product-variant]');
        if (!option) return;
        const sku = document.getElementById('productVariantSku');
        const price = document.getElementById('productVariantPrice');
        if (sku) sku.textContent = option.dataset.sku || '';
        if (price) price.textContent = 'L ' + Number(option.dataset.price).toLocaleString('es-HN', { minimumFractionDigits: 2 });
        const availability = document.getElementById('productVariantAvailability');
        const available = option.dataset.available === 'true';
        if (availability) availability.textContent = available ? `En stock · ${option.dataset.stock} unidades` : 'Agotado';
        updatePurchaseAvailability(available);
    }
    productVariantSelect?.addEventListener('change', updateProductVariant);
    updateProductVariant();
});

document.addEventListener('DOMContentLoaded', () => {
    if (!document.querySelector('[data-purchase-actions]')) return;

    function selectedVariantId(actions) {
        const quickVariant = actions.closest('.modal')?.querySelector('[data-variant-select]');
        if (quickVariant) return quickVariant.value;

        const gameVariant = document.getElementById('gameVariantData');
        if (gameVariant) return gameVariant.value;

        const productVariant = document.getElementById('productVariantSelect');
        if (productVariant) return productVariant.value;

        return document.querySelector('[data-product-variant]')?.dataset.id || '';
    }

    function showFeedback(actions, message, error = false) {
        const feedback = actions.querySelector('[data-purchase-feedback]');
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

    document.addEventListener('click', async (event) => {
        const button = event.target.closest('[data-purchase-action]');
        if (!button || button.disabled) return;
        const actions = button.closest('[data-purchase-actions]');
        if (!actions) return;

        const action = button.dataset.purchaseAction;
        if (action === 'wishlist' && actions.dataset.authenticated !== 'true') {
            window.location.assign(actions.dataset.loginUrl);
            return;
        }

        const variantId = selectedVariantId(actions);
        if (!variantId) {
            showFeedback(actions, 'Selecciona una presentación disponible.', true);
            return;
        }

        const url = action === 'wishlist' ? actions.dataset.wishlistUrl : actions.dataset.cartUrl;
        let soldOut = false;
        button.disabled = true;
        showFeedback(actions, 'Procesando…');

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
                if (action !== 'wishlist' && result.stock_disponible === 0) {
                    soldOut = true;
                    actions.querySelectorAll('[data-purchase-action="buy"], [data-purchase-action="cart"]').forEach((item) => { item.disabled = true; });
                }
                const validationMessage = result.errors ? Object.values(result.errors).flat().join(' ') : '';
                throw new Error(validationMessage || result.message || 'No se pudo completar la acción. Inténtalo de nuevo.');
            }

            if (action === 'wishlist') {
                updateCount('.js-wishlist-count', result.cantidad);
                button.classList.add('is-saved');
                button.setAttribute('aria-pressed', 'true');
                button.innerHTML = '<span aria-hidden="true">♥</span> Guardado en lista de deseos';
                showFeedback(actions, 'Se agregó a tu lista de deseos.');
            } else {
                updateCount('.js-cart-count', result.cantidad);
                showFeedback(actions, 'Se agregó al carrito.');
                if (action === 'buy') {
                    window.location.assign(actions.dataset.checkoutUrl);
                    return;
                }
            }
        } catch (error) {
            showFeedback(actions, error.message, true);
        } finally {
            button.disabled = soldOut;
        }
    });
});

document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('compraRapida');
    if (!modal) return;

    const title = document.getElementById('compraRapidaJuego');
    const select = document.getElementById('compraRapidaVariante');
    const confirm = document.getElementById('compraRapidaConfirmar');
    const feedback = modal.querySelector('[data-purchase-feedback]');
    let requestNumber = 0;

    modal.addEventListener('hidden.bs.modal', () => { requestNumber++; });
    document.addEventListener('click', async (event) => {
        const button = event.target.closest('[data-quick-purchase]');
        if (!button || button.disabled) return;

        const currentRequest = ++requestNumber;
        title.textContent = button.closest('.product').querySelector('.product-name').textContent;
        select.replaceChildren(new Option('Cargando presentaciones…', ''));
        select.disabled = true;
        confirm.disabled = true;
        confirm.dataset.purchaseAction = button.dataset.quickPurchase;
        confirm.textContent = button.dataset.quickPurchase === 'buy' ? 'Comprar ahora' : 'Agregar al carrito';
        feedback.hidden = true;
        bootstrap.Modal.getOrCreateInstance(modal).show();

        try {
            const response = await fetch(`${modal.dataset.variantsBase}/${encodeURIComponent(button.dataset.productId)}`, {
                headers: { Accept: 'application/json' },
            });
            const result = await response.json().catch(() => ({}));
            if (currentRequest !== requestNumber) return;
            if (!response.ok || !Array.isArray(result.data?.variantes)) {
                throw new Error(result.message || 'No se pudieron cargar las presentaciones.');
            }

            select.replaceChildren(new Option('Selecciona una presentación', ''));
            result.data.variantes.forEach((variant) => {
                const price = Number(variant.precio).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                const name = variant.nombre || `${variant.plataforma?.nombre || 'Sin plataforma'} · ${variant.formato}`;
                const option = new Option(`${name} — L ${price}${variant.disponible ? '' : ' · Agotado'}`, variant.id);
                option.disabled = !variant.disponible;
                select.add(option);
            });
            const available = result.data.variantes.filter((variant) => variant.disponible);
            select.disabled = available.length === 0;
            if (available.length === 1) {
                select.value = String(available[0].id);
                confirm.disabled = false;
            }
            if (!available.length) throw new Error('Este juego está agotado actualmente.');
        } catch (error) {
            if (currentRequest !== requestNumber) return;
            feedback.textContent = error.message;
            feedback.classList.add('is-error');
            feedback.hidden = false;
        }
    });
    select.addEventListener('change', () => {
        confirm.disabled = !select.value || select.selectedOptions[0].disabled;
        feedback.hidden = true;
    });
});
