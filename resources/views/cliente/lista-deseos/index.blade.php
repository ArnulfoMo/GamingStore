@extends('layouts.cliente')

@section('title', 'Mi lista de deseos — Gaming Store')

@section('content')
<div class="container py-4 py-md-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1">Mi lista de deseos</h1>
            <p class="text-muted mb-0">Guarda tus favoritos y pásalos al carrito cuando quieras.</p>
        </div>
        <a href="{{ route('carrito.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-cart-shopping me-1" aria-hidden="true"></i>Ir al carrito
        </a>
    </div>

    <div id="aviso" class="alert d-none" role="alert"></div>

    <div id="resumen-ofertas" class="alert alert-success d-none mb-4" role="status"></div>

    <div id="lista" class="row g-3"></div>

    <div id="vacio" class="card text-center d-none">
        <div class="card-body py-5 px-4">
            <i class="far fa-heart fa-2x text-muted mb-3" aria-hidden="true"></i>
            <h2 class="h5">Todavía no tienes favoritos</h2>
            <p class="text-muted mb-3">Marca con el corazón los productos que te interesen para encontrarlos aquí.</p>
            <a href="{{ url('/') }}" class="btn btn-brand">Explorar catálogo</a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const CSRF = "{{ csrf_token() }}";
const URL_RESUMEN = "{{ route('lista-deseos.resumen') }}";
const URL_ITEMS = "{{ route('lista-deseos.agregar') }}";

const MENSAJES_HTTP = {
    401: 'Tu sesión expiró. Inicia sesión de nuevo.',
    403: 'No tienes permiso para modificar esta lista.',
    404: 'No se encontró el producto en tu lista.',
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
        else if (resp.status === 422 && datos.message) msg = datos.message;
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

function formatearFecha(vence) {
    if (!vence) return '';
    const f = new Date(String(vence).replace(' ', 'T'));
    if (Number.isNaN(f.getTime())) return esc(vence);
    return f.toLocaleString('es-HN', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
}

function mensaje(msg, tipo = 'danger') {
    const a = document.getElementById('aviso');
    a.className = `alert alert-${tipo}` + (msg ? '' : ' d-none');
    a.textContent = msg;
}

function pintarOfertas(analitica) {
    const box = document.getElementById('resumen-ofertas');
    if (!analitica || !analitica.total_en_oferta) {
        box.classList.add('d-none');
        box.textContent = '';
        return;
    }

    const n = Number(analitica.total_en_oferta);
    const ahorro = Number(analitica.ahorro_potencial || 0);
    box.classList.remove('d-none');
    box.innerHTML = `Tienes <strong>${n}</strong> ${n === 1 ? 'producto en oferta' : 'productos en oferta'} con un ahorro potencial de <strong>${dinero(ahorro)}</strong>.`;
}

function renderPrecio(it, estaDesactivado) {
    if (it.en_promocion && !estaDesactivado) {
        const venceTexto = it.vence ? `<div class="small text-muted">Vence ${formatearFecha(it.vence)}</div>` : '';
        const promoNombre = it.promocion ? `<div class="small text-success">${esc(it.promocion)}</div>` : '';
        const ahorroBadge = it.ahorro > 0 ? `<span class="badge text-bg-success ms-1">Ahorras ${dinero(it.ahorro)}</span>` : '';

        return `
            <div class="mb-4">
                <del class="d-block text-muted small">${dinero(it.precio_original ?? it.precio)}</del>
                <div class="fs-5 fw-semibold text-success">${dinero(it.precio)}${ahorroBadge}</div>
                ${promoNombre}
                ${venceTexto}
            </div>`;
    }

    return `<p class="fs-5 fw-semibold mb-4 ${estaDesactivado ? 'text-secondary' : ''}">${dinero(it.precio)}</p>`;
}

function pintar(datos) {
    const lista = document.getElementById('lista');
    lista.innerHTML = '';

    datos.items.forEach(it => {
        const estaDesactivado = Boolean(it.desactivado);
        const puedeMover = Boolean(it.disponible) && !estaDesactivado;

        const col = document.createElement('div');
        col.className = 'col-md-6 col-lg-4';
        col.innerHTML = `
            <div class="card h-100 ${estaDesactivado ? 'border border-danger border-start border-3' : ''}" style="${estaDesactivado ? 'background-color: rgba(220, 53, 69, 0.08);' : ''}">
                <div class="card-body p-4 d-flex flex-column">
                    <div class="mb-3">
                        <span class="badge ${it.formato === 'Digital' ? 'text-bg-info' : 'text-bg-secondary'} mb-2">${esc(it.formato)}</span>
                        ${it.en_promocion && !estaDesactivado ? '<span class="badge text-bg-success mb-2 ms-1">Oferta</span>' : ''}
                        ${!it.disponible ? '<span class="badge bg-danger-subtle text-danger border border-danger-subtle mb-2 ms-1">No disponible</span>' : ''}
                        <h2 class="h5 mb-1 text-break ${estaDesactivado ? 'text-decoration-line-through text-secondary' : ''}">${esc(it.nombre)}</h2>
                        <p class="text-muted small mb-0">${esc(it.variante ?? '')} <span class="ms-1">SKU: ${esc(it.sku)}</span></p>
                        ${it.mensaje_estado ? `<div class="small ${estaDesactivado ? 'text-danger fw-semibold' : 'text-warning'} mt-2">${esc(it.mensaje_estado)}</div>` : ''}
                    </div>
                    ${renderPrecio(it, estaDesactivado)}
                    <div class="mt-auto d-flex flex-wrap gap-2">
                        <button type="button" class="btn btn-brand btn-sm" data-accion="mover" data-id="${it.id}" data-desactivado="${estaDesactivado ? '1' : '0'}" ${puedeMover ? '' : 'disabled aria-disabled="true"'}>
                            <i class="fas fa-cart-plus me-1" aria-hidden="true"></i>Mover al carrito
                        </button>
                        <button type="button" class="btn btn-outline-danger btn-sm" data-accion="quitar" data-id="${it.id}">
                            <i class="fas fa-trash-can me-1" aria-hidden="true"></i>Quitar
                        </button>
                    </div>
                </div>
            </div>`;
        lista.appendChild(col);
    });

    pintarOfertas(datos.analitica_ofertas);
    document.getElementById('vacio').classList.toggle('d-none', datos.items.length > 0);

    document.querySelectorAll('.js-wishlist-count').forEach(b => {
        b.textContent = datos.cantidad;
        b.dataset.count = datos.cantidad;
    });
}

document.getElementById('lista').addEventListener('click', async (e) => {
    const btn = e.target.closest('button[data-accion]');
    if (!btn || btn.disabled) return;
    const id = btn.dataset.id;
    try {
        if (btn.dataset.accion === 'quitar') {
            pintar(await api(`${URL_ITEMS}/${id}`, 'DELETE'));
            mensaje('');
        } else if (btn.dataset.accion === 'mover') {
            if (btn.dataset.desactivado === '1') {
                mensaje('Este artículo está desactivado y no se puede mover al carrito.');
                return;
            }
            const datos = await api(`${URL_ITEMS}/${id}/carrito`, 'POST');
            pintar(datos);
            document.querySelectorAll('.js-cart-count').forEach(b => {
                b.textContent = datos.carrito_cantidad;
                b.dataset.count = datos.carrito_cantidad;
            });
            mensaje('Producto agregado a tu carrito.', 'success');
        }
    } catch (err) { mensaje(err.message); }
});

api(URL_RESUMEN).then(pintar).catch(e => mensaje(e.message));
</script>
@endpush