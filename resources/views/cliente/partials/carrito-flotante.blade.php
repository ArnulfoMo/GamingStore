@if (request()->routeIs('inicio', 'tienda.*'))
<style>
    .cart-fab {
        position: fixed;
        right: 1.25rem;
        bottom: 1.25rem;
        z-index: 1035;
        width: 3.5rem;
        height: 3.5rem;
        padding: 0;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 .5rem 1.25rem rgba(0, 0, 0, .45);
    }
    .cart-fab-badge {
        position: absolute;
        top: -.35rem;
        right: -.35rem;
        min-width: 1.4rem;
        height: 1.4rem;
        padding: 0 .35rem;
        border-radius: 999px;
        background: #fff;
        color: #111;
        font-size: .75rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    @media (max-width: 575.98px) {
        .cart-fab { right: .75rem; bottom: .75rem; }
    }
</style>

<button type="button" class="btn btn-brand cart-fab" data-bs-toggle="offcanvas" data-bs-target="#cart-panel"
        aria-controls="cart-panel" aria-label="Abrir carrito">
    <i class="fas fa-cart-shopping" aria-hidden="true"></i>
    <span class="cart-fab-badge @if (($cantidadCarrito ?? 0) < 1) d-none @endif">{{ $cantidadCarrito ?? 0 }}</span>
</button>

<div class="offcanvas offcanvas-end" tabindex="-1" id="cart-panel" aria-labelledby="cart-panel-titulo"
     data-csrf="{{ csrf_token() }}"
     data-url-resumen="{{ route('carrito.resumen') }}"
     data-url-items="{{ route('carrito.agregar') }}">
    <div class="offcanvas-header">
        <h2 class="offcanvas-title h5" id="cart-panel-titulo">Tu carrito</h2>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Cerrar"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column">
        <div id="cart-aviso" class="alert alert-danger d-none" role="alert"></div>

        <div id="cart-vacio" class="text-center text-muted py-5 d-none">
            <i class="fas fa-cart-shopping fa-2x mb-3" aria-hidden="true"></i>
            <p class="mb-0">Tu carrito está vacío.</p>
        </div>

        <div id="cart-lista" class="flex-grow-1 overflow-auto"></div>

        <div id="cart-pie" class="border-top pt-3 d-none">
            <div class="d-flex justify-content-between mb-3">
                <span>Subtotal</span><strong id="cart-subtotal">L 0.00</strong>
            </div>
            <a href="{{ route('carrito.index') }}" class="btn btn-outline-secondary w-100 mb-2">Ver carrito</a>
            <a href="{{ route('checkout.index') }}" data-checkout-url="{{ route('checkout.index') }}" data-cart-checkout class="btn btn-brand w-100">Ir al pago</a>
        </div>
    </div>
</div>

<script>
(function () {
    const panel = document.getElementById('cart-panel');
    if (!panel) return;

    const CSRF = panel.dataset.csrf;
    const URL_RESUMEN = panel.dataset.urlResumen;
    const URL_ITEMS = panel.dataset.urlItems;
    const lista = document.getElementById('cart-lista');

    const MENSAJES_HTTP = {
        403: 'No tienes permiso para modificar este carrito.',
        404: 'No se encontró el artículo en tu carrito.',
        419: 'La página expiró. Recárgala e inténtalo de nuevo.',
        500: 'Ocurrió un error en el servidor. Inténtalo más tarde.',
    };

    async function api(url, metodo = 'GET', cuerpo = null) {
        const opciones = {
            method: metodo,
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
        };
        if (cuerpo) {
            opciones.headers['Content-Type'] = 'application/json';
            opciones.body = JSON.stringify(cuerpo);
        }
        const resp = await fetch(url, opciones);
        const datos = await resp.json().catch(() => ({}));
        if (!resp.ok) {
            let msg = MENSAJES_HTTP[resp.status];
            if (datos.errors) msg = Object.values(datos.errors).flat().join(' ');
            throw new Error(msg || 'Ocurrió un error. Inténtalo de nuevo.');
        }
        return datos;
    }

    function esc(t) {
        const d = document.createElement('div');
        d.textContent = t ?? '';
        return d.innerHTML;
    }

    function dinero(n) {
        return 'L ' + Number(n).toLocaleString('es-HN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function avisar(msg) {
        const a = document.getElementById('cart-aviso');
        a.textContent = msg;
        a.classList.toggle('d-none', !msg);
    }

    function contadores(cantidad) {
        document.querySelectorAll('.cart-fab-badge').forEach(b => {
            b.textContent = cantidad;
            b.classList.toggle('d-none', !cantidad);
        });
        document.querySelectorAll('.js-cart-count').forEach(b => {
            b.textContent = cantidad;
            b.dataset.count = cantidad;
        });
    }

    function pintar(carrito) {
        lista.innerHTML = '';

        carrito.items.forEach(it => {
            const sinMasStock = it.desactivado || (it.stock_disponible !== null && Number(it.cantidad) >= Number(it.stock_disponible));
            const fila = document.createElement('div');
            fila.className = 'd-flex justify-content-between gap-3 border-bottom py-3';
            fila.innerHTML = `
                <div>
                    <strong class="d-block text-break">${esc(it.nombre)}</strong>
                    <span class="small text-muted">${esc(it.variante ?? '')}</span>
                    <div class="mt-1">
                        <span class="badge ${it.formato === 'Digital' ? 'text-bg-info' : 'text-bg-secondary'}">${esc(it.formato)}</span>
                        ${it.promocion ? `<span class="badge text-bg-success ms-1">${esc(it.promocion)}</span>` : ''}
                    </div>
                    <div class="d-flex align-items-center gap-2 mt-2">
                        <div class="btn-group btn-group-sm" role="group" aria-label="Cantidad">
                            <button type="button" class="btn btn-outline-light" aria-label="Quitar una unidad" data-accion="menos" data-id="${esc(String(it.id))}" data-cant="${it.cantidad}">-</button>
                            <span class="btn disabled">${it.cantidad}</span>
                            <button type="button" class="btn btn-outline-light" aria-label="Agregar una unidad" data-accion="mas" data-id="${esc(String(it.id))}" data-cant="${it.cantidad}" ${sinMasStock ? 'disabled' : ''}>+</button>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-danger" aria-label="Quitar del carrito" data-accion="quitar" data-id="${esc(String(it.id))}">
                            <i class="fas fa-trash-can" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>
                <div class="text-end">
                    ${it.promocion ? `<del class="d-block small text-muted">${dinero(it.precio_original * it.cantidad)}</del>` : ''}
                    <strong>${dinero(it.subtotal)}</strong>
                </div>`;
            lista.appendChild(fila);
        });

        const hay = carrito.items.length > 0;
        document.getElementById('cart-vacio').classList.toggle('d-none', hay);
        document.getElementById('cart-pie').classList.toggle('d-none', !hay);
        document.getElementById('cart-subtotal').textContent = dinero(carrito.subtotal);
        const bloqueado = carrito.items.some(it => it.desactivado || (it.stock_disponible !== null && Number(it.cantidad) > Number(it.stock_disponible)));
        document.querySelectorAll('[data-cart-checkout]').forEach(pago => {
            pago.classList.toggle('disabled', bloqueado);
            pago.setAttribute('aria-disabled', String(bloqueado));
            if (bloqueado) pago.removeAttribute('href');
            else pago.setAttribute('href', pago.dataset.checkoutUrl);
        });
        contadores(carrito.cantidad);
    }

    lista.addEventListener('click', async (e) => {
        const btn = e.target.closest('button[data-accion]');
        if (!btn) return;
        const id = btn.dataset.id;
        const cant = Number(btn.dataset.cant);
        try {
            if (btn.dataset.accion === 'quitar') {
                pintar(await api(`${URL_ITEMS}/${id}`, 'DELETE'));
            } else if (btn.dataset.accion === 'mas') {
                pintar(await api(`${URL_ITEMS}/${id}`, 'PATCH', { cantidad: Math.min(cant + 1, 10) }));
            } else if (btn.dataset.accion === 'menos' && cant > 1) {
                pintar(await api(`${URL_ITEMS}/${id}`, 'PATCH', { cantidad: cant - 1 }));
            }
            avisar('');
        } catch (err) { avisar(err.message); }
    });

    panel.addEventListener('show.bs.offcanvas', () => {
        api(URL_RESUMEN).then(pintar).catch(e => avisar(e.message));
    });

    function mostrar() {
        if (window.bootstrap) bootstrap.Offcanvas.getOrCreateInstance(panel).show();
    }

    window.CarritoFlotante = {
        actualizar: pintar,
        abrir(carrito) { if (carrito) pintar(carrito); mostrar(); },
    };
    document.addEventListener('carrito:actualizado', e => pintar(e.detail));
})();
</script>
@endif
