@extends('layouts.cliente')

@section('title', 'Mi carrito — Gaming Store')

@section('content')
<div class="container py-4 py-md-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1">Mi carrito</h1>
            <p class="text-muted mb-0">Revisa tus productos antes de pagar.</p>
        </div>
        <a href="{{ url('/') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1" aria-hidden="true"></i>Seguir comprando
        </a>
    </div>

    <div id="aviso" class="alert alert-danger d-none" role="alert"></div>

    <div id="contenido" class="d-none">
        <div class="card mb-4">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th>Formato</th>
                                <th class="text-end">Precio</th>
                                <th class="text-center">Cantidad</th>
                                <th class="text-end">Subtotal</th>
                                <th><span class="visually-hidden">Acciones</span></th>
                            </tr>
                        </thead>
                        <tbody id="lista"></tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <div class="fs-5">
                    Subtotal: <strong id="subtotal">L 0.00</strong>
                    <small class="text-muted">(<span id="cantidad">0</span> artículos)</small>
                </div>
                <small class="text-muted">El ISV y el costo de envío se calculan en el pago.</small>
            </div>
            <a href="{{ route('checkout.index') }}" data-checkout-url="{{ route('checkout.index') }}" id="carritoCheckout" class="btn btn-brand btn-lg">
                Ir al pago<i class="fas fa-arrow-right ms-2" aria-hidden="true"></i>
            </a>
        </div>
    </div>

    <div id="vacio" class="card text-center d-none">
        <div class="card-body py-5 px-4">
            <i class="fas fa-cart-shopping fa-2x text-muted mb-3" aria-hidden="true"></i>
            <h2 class="h5">Tu carrito está vacío</h2>
            <p class="text-muted mb-3">Agrega videojuegos, consolas o accesorios para comenzar tu compra.</p>
            <a href="{{ url('/') }}" class="btn btn-brand">Explorar catálogo</a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const CSRF = "{{ csrf_token() }}";
const URL_RESUMEN = "{{ route('carrito.resumen') }}";
const URL_ITEMS = "{{ route('carrito.agregar') }}";

const MENSAJES_HTTP = {
    401: 'Tu sesión expiró. Inicia sesión de nuevo.',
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
        let msg = datos.message || MENSAJES_HTTP[resp.status];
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
    const a = document.getElementById('aviso');
    a.textContent = msg;
    a.classList.toggle('d-none', !msg);
}

function pintar(carrito) {
    const lista = document.getElementById('lista');
    lista.innerHTML = '';

    carrito.items.forEach(it => {
        const estaDesactivado = Boolean(it.desactivado);
        const tieneStockLimite = it.stock_disponible !== null && it.stock_disponible !== undefined;
        const stockMax = tieneStockLimite ? Number(it.stock_disponible) : null;
        const cantActual = Number(it.cantidad);
        const sinMasStock = estaDesactivado || (tieneStockLimite && cantActual >= stockMax);
        const bloquearMenos = estaDesactivado || cantActual <= 1;

        const tr = document.createElement('tr');
        if (estaDesactivado) {
            tr.style.setProperty('--bs-table-bg', 'rgba(220, 53, 69, 0.08)');
            tr.style.setProperty('--bs-table-accent-bg', 'rgba(220, 53, 69, 0.08)');
            tr.classList.add('border-start', 'border-3', 'border-danger');
        }

        tr.innerHTML = `
            <td>
                <div class="d-flex align-items-center gap-2">
                    <span class="${estaDesactivado ? 'text-decoration-line-through text-secondary' : ''}">${esc(it.nombre)}</span>
                    ${estaDesactivado ? '<span class="badge bg-danger-subtle text-danger border border-danger-subtle">No disponible</span>' : ''}
                </div>
                <div class="small text-muted">${esc(it.variante ?? '')} <span class="ms-1">SKU: ${esc(it.sku)}</span></div>
                ${!estaDesactivado && tieneStockLimite ? `<div class="small text-muted">Disponible: ${stockMax}</div>` : ''}
            </td>
            <td><span class="badge ${it.formato === 'Digital' ? 'text-bg-info' : 'text-bg-secondary'}">${esc(it.formato)}</span></td>
            <td class="text-end ${estaDesactivado ? 'text-secondary' : ''}">${it.promocion ? `<del class="d-block text-muted small">${dinero(it.precio_original)}</del><strong class="${estaDesactivado ? 'text-secondary' : 'text-success'}">${dinero(it.precio)}</strong><span class="d-block small ${estaDesactivado ? 'text-secondary' : 'text-success'}">${esc(it.promocion)}</span>` : dinero(it.precio)}</td>
            <td class="text-center">
                <div class="btn-group btn-group-sm" role="group" aria-label="Cantidad">
                    <button type="button" class="btn btn-outline-light" aria-label="Quitar una unidad" data-accion="menos" data-id="${it.id}" data-cant="${cantActual}" data-desactivado="${estaDesactivado ? '1' : '0'}" ${bloquearMenos ? 'disabled' : ''}>-</button>
                    <span class="btn disabled ${estaDesactivado ? 'text-secondary' : ''}">${cantActual}</span>
                    <button type="button" class="btn btn-outline-light" aria-label="Agregar una unidad" data-accion="mas" data-id="${it.id}" data-cant="${cantActual}" data-stock="${stockMax ?? ''}" data-desactivado="${estaDesactivado ? '1' : '0'}" ${sinMasStock ? 'disabled aria-disabled="true"' : ''}>+</button>
                </div>
                ${it.mensaje_estado ? `<div class="small ${estaDesactivado ? 'text-danger fw-semibold' : 'text-warning'} mt-1">${esc(it.mensaje_estado)}</div>` : ''}
            </td>
            <td class="text-end ${estaDesactivado ? 'text-secondary' : ''}">${dinero(it.subtotal)}${it.vence_promocion ? `<span class="d-block small text-muted">Vence ${new Date(it.vence_promocion.replace(' ', 'T')).toLocaleString('es-HN')}</span>` : ''}</td>
            <td class="text-end">
                <button type="button" class="btn btn-sm btn-outline-danger" data-accion="quitar" data-id="${it.id}">
                    <i class="fas fa-trash-can me-1" aria-hidden="true"></i>Quitar
                </button>
            </td>`;
        lista.appendChild(tr);
    });

    const hayItems = carrito.items.length > 0;
    document.getElementById('contenido').classList.toggle('d-none', !hayItems);
    document.getElementById('vacio').classList.toggle('d-none', hayItems);
    document.getElementById('subtotal').textContent = dinero(carrito.subtotal);
    document.getElementById('cantidad').textContent = carrito.cantidad;
    const bloqueado = carrito.items.some(it => it.desactivado || (it.stock_disponible !== null && Number(it.cantidad) > Number(it.stock_disponible)));
    const pago = document.getElementById('carritoCheckout');
    pago.classList.toggle('disabled', bloqueado);
    pago.setAttribute('aria-disabled', String(bloqueado));
    if (bloqueado) pago.removeAttribute('href');
    else pago.setAttribute('href', pago.dataset.checkoutUrl);

    document.querySelectorAll('.js-cart-count').forEach(b => {
        b.textContent = carrito.cantidad;
        b.dataset.count = carrito.cantidad;
    });
}

document.getElementById('lista').addEventListener('click', async (e) => {
    const btn = e.target.closest('button[data-accion]');
    if (!btn || btn.disabled) return;
    const id = btn.dataset.id;
    const cant = Number(btn.dataset.cant);
    const stockAttr = btn.dataset.stock;
    const stockMax = stockAttr !== '' && stockAttr !== undefined ? Number(stockAttr) : null;

    try {
        if (btn.dataset.accion === 'quitar') {
            pintar(await api(`${URL_ITEMS}/${id}`, 'DELETE'));
            avisar('');
        } else if (btn.dataset.accion === 'mas') {
            if (btn.dataset.desactivado === '1') {
                avisar('Este artículo está desactivado y no se puede modificar.');
                return;
            }
            if (stockMax !== null && cant >= stockMax) {
                avisar(`Solo hay ${stockMax} unidades disponibles en stock.`);
                return;
            }
            const nuevaCant = stockMax !== null ? Math.min(cant + 1, stockMax) : cant + 1;
            pintar(await api(`${URL_ITEMS}/${id}`, 'PATCH', { cantidad: nuevaCant }));
            avisar('');
        } else if (btn.dataset.accion === 'menos' && cant > 1 && btn.dataset.desactivado !== '1') {
            pintar(await api(`${URL_ITEMS}/${id}`, 'PATCH', { cantidad: cant - 1 }));
            avisar('');
        }
    } catch (err) { avisar(err.message); }
});

api(URL_RESUMEN).then(pintar).catch(e => avisar(e.message));
</script>
@endpush
