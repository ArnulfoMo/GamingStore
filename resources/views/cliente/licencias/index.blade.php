@extends('layouts.cliente')

@section('title', 'Mis juegos y licencias — Gaming Store')

@section('content')
<div class="container py-4 py-md-5">
    <div class="mb-4">
        <h1 class="h3 mb-1">Mis juegos y licencias</h1>
        <p class="text-muted mb-0">Aquí están tus juegos digitales pagados. Revela tu clave solo cuando vayas a canjearla.</p>
    </div>

    <div class="row g-3">
        @forelse ($licencias as $licencia)
            @php
                $variante = $licencia->productoVariante;
                $guia = $instrucciones[$licencia->id];
            @endphp
            <div class="col-md-6 col-lg-4">
                <div class="card h-100" data-licencia="{{ $licencia->id }}">
                    <div class="card-body p-4 d-flex flex-column">
                        <span class="badge text-bg-success align-self-start mb-2">
                            <i class="fas fa-check me-1" aria-hidden="true"></i>Pagada
                        </span>

                        <h2 class="h5 text-break mb-1">{{ $variante->producto->nombre ?? 'Juego digital' }}</h2>
                        <p class="text-muted small mb-3">
                            {{ $variante->plataforma->nombre ?? 'Plataforma' }}
                            @if ($variante?->nombre_variante) · {{ $variante->nombre_variante }} @endif
                            @if ($licencia->fecha_venta) · Comprado el {{ $licencia->fecha_venta->format('d/m/Y') }} @endif
                        </p>

                        <div class="border rounded p-3 mb-2 text-center">
                            <code data-codigo class="fs-6 text-break user-select-all" aria-live="polite">•••••-•••••-•••••</code>
                        </div>

                        <div class="d-flex flex-wrap gap-2">
                            <button type="button" class="btn btn-brand btn-sm" data-revelar
                                    data-url="{{ route('licencias.revelar', $licencia->id) }}">
                                <i class="fas fa-eye me-1" aria-hidden="true"></i>Revelar clave
                            </button>
                            <button type="button" class="btn btn-outline-secondary btn-sm d-none" data-copiar>
                                <i class="far fa-copy me-1" aria-hidden="true"></i>Copiar código
                            </button>
                            <button type="button" class="btn btn-outline-secondary btn-sm d-none" data-ocultar>
                                <i class="fas fa-eye-slash me-1" aria-hidden="true"></i>Ocultar
                            </button>
                        </div>

                        <p data-aviso class="small mt-2 mb-0" role="status"></p>

                        @if ($licencia->revelada_at)
                            <p class="small text-muted mb-0 mt-2">Revelada por primera vez el {{ $licencia->revelada_at->format('d/m/Y') }}.</p>
                        @endif

                        <details class="mt-3">
                            <summary class="small fw-semibold">{{ $guia['titulo'] }}</summary>
                            <ol class="small text-muted ps-3 mt-2 mb-0">
                                @foreach ($guia['pasos'] as $paso)
                                    <li>{{ $paso }}</li>
                                @endforeach
                            </ol>
                        </details>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card text-center">
                    <div class="card-body py-5 px-4">
                        <i class="fas fa-key fa-2x text-muted mb-3" aria-hidden="true"></i>
                        <h2 class="h5">Aún no tienes licencias</h2>
                        <p class="text-muted mb-3">Cuando compres un juego digital y tu pago sea aprobado, su clave aparecerá aquí.</p>
                        <a href="{{ url('/') }}" class="btn btn-brand">Explorar catálogo</a>
                    </div>
                </div>
            </div>
        @endforelse
    </div>
    @if ($fisicos->isNotEmpty())
    <h2 class="h5 mt-5 mb-3">Mis juegos físicos</h2>
    <div class="row g-3">
        @foreach ($fisicos as $d)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100"><div class="card-body">
                    <h3 class="h6 mb-1">{{ $d->nombre_producto }}</h3>
                    <p class="small text-muted mb-2">
                        {{ $d->cantidad }} {{ $d->cantidad == 1 ? 'unidad' : 'unidades' }}
                        · Pedido {{ $d->venta->numero_orden }}
                        · {{ $d->venta->fecha->format('d/m/Y') }}
                    </p>
                    <a href="{{ route('pedidos.show', $d->venta_id) }}" class="small">Ver pedido</a>
                </div></div>
            </div>
        @endforeach
    </div>
@endif
</div>
@endsection

@push('scripts')
<script>
const CSRF = "{{ csrf_token() }}";
const OCULTO = '•••••-•••••-•••••';
const SEGUNDOS_VISIBLE = 60;
const temporizadores = {};

function aviso(tarjeta, texto, tipo = 'muted') {
    const p = tarjeta.querySelector('[data-aviso]');
    p.textContent = texto;               // textContent: nunca se interpreta como HTML
    p.className = 'small mt-2 mb-0 text-' + tipo;
}

function ocultar(tarjeta) {
    tarjeta.querySelector('[data-codigo]').textContent = OCULTO;
    tarjeta.querySelector('[data-revelar]').classList.remove('d-none');
    tarjeta.querySelector('[data-copiar]').classList.add('d-none');
    tarjeta.querySelector('[data-ocultar]').classList.add('d-none');
    clearTimeout(temporizadores[tarjeta.dataset.licencia]);
}

async function revelar(tarjeta, boton) {
    boton.disabled = true;
    aviso(tarjeta, '');
    try {
        const resp = await fetch(boton.dataset.url, {
            method: 'POST',
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
        });
        const datos = await resp.json().catch(() => ({}));
        if (!resp.ok) throw new Error(datos.message || 'No se pudo revelar la clave. Inténtalo de nuevo.');

        tarjeta.querySelector('[data-codigo]').textContent = datos.codigo;
        boton.classList.add('d-none');
        tarjeta.querySelector('[data-copiar]').classList.remove('d-none');
        tarjeta.querySelector('[data-ocultar]').classList.remove('d-none');
        aviso(tarjeta, `La clave se ocultará sola en ${SEGUNDOS_VISIBLE} segundos.`);

        clearTimeout(temporizadores[tarjeta.dataset.licencia]);
        temporizadores[tarjeta.dataset.licencia] = setTimeout(() => ocultar(tarjeta), SEGUNDOS_VISIBLE * 1000);
    } catch (err) {
        aviso(tarjeta, err.message, 'danger');
    } finally {
        boton.disabled = false;
    }
}

async function copiar(tarjeta) {
    const elemento = tarjeta.querySelector('[data-codigo]');
    try {
        await navigator.clipboard.writeText(elemento.textContent);
        aviso(tarjeta, 'Código copiado al portapapeles.', 'success');
    } catch {
        // Si el navegador no permite copiar, se deja seleccionado para Ctrl+C
        const rango = document.createRange();
        rango.selectNodeContents(elemento);
        const seleccion = window.getSelection();
        seleccion.removeAllRanges();
        seleccion.addRange(rango);
        aviso(tarjeta, 'No se pudo copiar automáticamente. Presiona Ctrl+C.', 'warning');
    }
}

document.addEventListener('click', (e) => {
    const tarjeta = e.target.closest('[data-licencia]');
    if (!tarjeta) return;

    const btnRevelar = e.target.closest('[data-revelar]');
    if (btnRevelar) return revelar(tarjeta, btnRevelar);

    if (e.target.closest('[data-copiar]')) return copiar(tarjeta);
    if (e.target.closest('[data-ocultar]')) { ocultar(tarjeta); aviso(tarjeta, ''); }
});
</script>
@endpush