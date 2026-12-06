@extends('layouts.cliente')

@section('title', 'Pago — Gaming Store')

@section('content')
<div class="container py-4 py-md-5">
    <div class="mb-4">
        <h1 class="h3 mb-1">Finalizar compra</h1>
        <p class="text-muted mb-0">Elige tu entrega y tu método de pago.</p>
    </div>

    @if ($lineas->isEmpty())
        <div class="card text-center"><div class="card-body py-5 px-4">
            <h2 class="h5">Tu carrito está vacío</h2>
            <a href="{{ route('carrito.index') }}" class="btn btn-outline-secondary">Volver al carrito</a>
        </div></div>
    @else
        <div id="aviso" class="alert alert-danger d-none" role="alert"></div>

        <form id="checkout-form" class="row g-4" novalidate
              data-url="{{ route('checkout.store') }}"
              data-csrf="{{ csrf_token() }}"
              data-subtotal="{{ $resumen['subtotal'] }}"
              data-descuento="{{ $resumen['descuento'] }}"
              data-tasa="{{ \App\Services\CheckoutService::TASA_ISV }}"
              data-envio="{{ \App\Services\CheckoutService::COSTO_ENVIO }}">

            <section class="col-lg-8" aria-label="Datos de la compra">
                {{-- Productos --}}
                <div class="card mb-4"><div class="card-body">
                    <h2 class="h5 mb-3">Resumen de productos</h2>
                    @foreach ($lineas as $l)
                        <div class="d-flex justify-content-between gap-3 border-bottom py-3">
                            <div>
                                <strong>{{ $l['nombre'] }}</strong>
                                <span class="badge {{ $l['digital'] ? 'text-bg-info' : 'text-bg-secondary' }} ms-1">{{ $l['digital'] ? 'Digital' : 'Físico' }}</span>
                                @if ($l['preventa'])<span class="badge text-bg-warning ms-1">Preventa</span>@endif
                                <div class="small text-muted">{{ $l['variante']->nombre_variante }} · Cantidad: {{ $l['cantidad'] }}</div>
                                @if ($l['promocion'])
                                    <div class="small text-success">{{ $l['promocion'] }} · vigente hasta {{ \Illuminate\Support\Carbon::parse($l['vence'])->format('d/m/Y H:i') }}</div>
                                @endif
                                @if ($l['preventa'])
                                    <div class="small text-warning">Se entrega al lanzamiento{{ $l['lanzamiento'] ? ': '.\Illuminate\Support\Carbon::parse($l['lanzamiento'])->format('d/m/Y') : '' }}.</div>
                                @endif
                            </div>
                            <div class="text-end">
                                @if ($l['promocion'])<del class="d-block text-muted small">L {{ number_format($l['precio_original'], 2) }}</del>@endif
                                <strong class="{{ $l['promocion'] ? 'text-success' : '' }}">L {{ number_format($l['precio'], 2) }}</strong>
                                <small class="d-block">L {{ number_format($l['precio'] * $l['cantidad'], 2) }}</small>
                            </div>
                        </div>
                    @endforeach
                </div></div>

                {{-- Entrega --}}
                <div class="card mb-4"><div class="card-body">
                    <h2 class="h5 mb-3">1. Entrega</h2>
                    @if ($hayFisico)
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="tipo_entrega" id="te1" value="1" checked>
                            <label class="form-check-label" for="te1">Envío a domicilio <span class="text-muted">(L {{ number_format(\App\Services\CheckoutService::COSTO_ENVIO, 2) }})</span></label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="tipo_entrega" id="te2" value="2">
                            <label class="form-check-label" for="te2">Retiro en sucursal <span class="text-muted">(sin costo)</span></label>
                        </div>
                    @else
                        <input type="hidden" name="tipo_entrega" value="3">
                        <p class="mb-0"><i class="fas fa-bolt me-1" aria-hidden="true"></i>Entrega digital inmediata: tus claves estarán en «Mis juegos y licencias» al confirmar el pago.</p>
                    @endif

                    <div id="bloque-direccion" class="mt-3 @unless($hayFisico) d-none @endunless">
                        <label for="direccion_id" class="form-label">Dirección de entrega</label>
                        @if ($direcciones->isEmpty())
                            <div class="alert alert-warning mb-0">Aún no tienes direcciones. <a href="{{ route('direcciones.create') }}">Agrega una</a> y vuelve aquí.</div>
                        @else
                            <select class="form-select" id="direccion_id" name="direccion_id">
                                @foreach ($direcciones as $d)
                                    <option value="{{ $d->id }}" @selected($d->pivot->principal)>{{ $d->calle }}, {{ $d->colonia }}, {{ $d->ciudad }} ({{ $d->departamento }})</option>
                                @endforeach
                            </select>
                        @endif
                    </div>

                    <div class="mt-3">
                    <label for="sucursal_id" class="form-label">Sucursal</label>
                    @if ($sucursales->isEmpty())
                        <div class="alert alert-warning mb-0">
                            <strong>No hay una sucursal que tenga todos tus productos a la vez.</strong>
                            <p class="mt-2 mb-1">Disponibilidad por producto:</p>
                            <ul class="mb-2">
                                @foreach ($disponibilidad as $d)
                                    <li>
                                        <strong>{{ $d['nombre'] }}</strong> (x{{ $d['cantidad'] }}):
                                        @if ($d['sucursales']->isEmpty())
                                            {{ $d['digital'] ? 'sin claves disponibles' : 'sin existencias suficientes' }} en ninguna sucursal.
                                        @else
                                            {{ $d['sucursales']->implode(', ') }}.
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                            <a href="{{ route('carrito.index') }}" class="alert-link">Ir al carrito</a>
                        </div>
                    @else
                        <select class="form-select" id="sucursal_id" name="sucursal_id">
                            @foreach ($sucursales as $s)
                                <option value="{{ $s->id }}">{{ $s->nombre }}</option>
                            @endforeach
                        </select>
                        <div class="form-text">Solo se muestran las sucursales con existencias de todos tus productos. En retiro, aquí recoges tu pedido.</div>
                    @endif
                </div>

                {{-- Pago --}}
                <div class="card"><div class="card-body">
                    <h2 class="h5 mb-3">2. Método de pago</h2>
                    @foreach ($metodos as $m)
                        @php $bloqueado = $hayDigital && in_array($m['tipo'], ['contra_entrega', 'efectivo'], true); @endphp
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="metodo_pago_id" id="mp{{ $m['id'] }}" value="{{ $m['id'] }}" data-tipo="{{ $m['tipo'] }}" @disabled($bloqueado)>
                            <label class="form-check-label" for="mp{{ $m['id'] }}">{{ $m['nombre'] }}
                                @if ($bloqueado)<span class="text-muted small">(no disponible con productos digitales)</span>@endif
                            </label>
                        </div>
                    @endforeach

                    <div class="mt-3 d-none" data-bloque="tarjeta">
                        <div class="row g-2">
                            <div class="col-12"><label class="form-label" for="tarjeta_titular">Titular</label><input class="form-control" id="tarjeta_titular" name="tarjeta_titular" autocomplete="off"></div>
                            <div class="col-12"><label class="form-label" for="tarjeta_numero">Número de tarjeta</label><input class="form-control" id="tarjeta_numero" name="tarjeta_numero" inputmode="numeric" maxlength="19" placeholder="1234 5678 9012 3456" autocomplete="off"></div>
                            <div class="col-6"><label class="form-label" for="tarjeta_vence">Vencimiento</label><input class="form-control" id="tarjeta_vence" name="tarjeta_vence" maxlength="5" placeholder="MM/AA" autocomplete="off"></div>
                            <div class="col-6"><label class="form-label" for="tarjeta_cvv">CVV</label><input class="form-control" id="tarjeta_cvv" name="tarjeta_cvv" inputmode="numeric" maxlength="4" autocomplete="off"></div>
                        </div>
                        <div class="form-text">Pago simulado: una tarjeta que termina en 0000 será rechazada. No se guarda el número.</div>
                    </div>
                    <div class="mt-3 d-none" data-bloque="transferencia">
                        <label class="form-label" for="transferencia_referencia">Referencia de la transferencia</label>
                        <input class="form-control" id="transferencia_referencia" name="transferencia_referencia" maxlength="40" autocomplete="off">
                    </div>
                    <div class="mt-3 d-none" data-bloque="paypal">
                        <label class="form-label" for="paypal_email">Correo de PayPal</label>
                        <input class="form-control" type="email" id="paypal_email" name="paypal_email" autocomplete="off">
                    </div>
                    <div class="mt-3 d-none text-muted" data-bloque="efectivo">Pagas en efectivo al recibir o retirar tu pedido. El pedido queda pendiente de pago.</div>
                    <div class="mt-3 d-none text-muted" data-bloque="contra_entrega">Pagas al recibir o retirar tu pedido. El pedido queda pendiente de pago.</div>
                </div></div>
            </section>

            <aside class="col-lg-4">
                <div class="card position-sticky" style="top: 1rem;"><div class="card-body">
                    <h2 class="h5 mb-3">Total</h2>
                    <div class="d-flex justify-content-between"><span>Subtotal</span><span id="t-subtotal"></span></div>
                    <div class="d-flex justify-content-between text-success"><span>Descuento</span><span id="t-descuento"></span></div>
                    <div class="d-flex justify-content-between"><span>ISV (15 %)</span><span id="t-isv"></span></div>
                    <div class="d-flex justify-content-between"><span>Envío</span><span id="t-envio"></span></div>
                    <hr>
                    <div class="d-flex justify-content-between fs-5"><strong>Total</strong><strong id="t-total"></strong></div>
                    <button type="submit" id="btn-confirmar" class="btn btn-brand w-100 mt-3" @disabled($sucursales->isEmpty())>Confirmar compra</button>
                    <a href="{{ route('carrito.index') }}" class="btn btn-outline-secondary w-100 mt-2">Volver al carrito</a>
                </div></div>
            </aside>
        </form>
    @endif
</div>
@endsection

@push('scripts')
<script>
const form = document.getElementById('checkout-form');

if (form) {
    const btn = document.getElementById('btn-confirmar');
    const aviso = document.getElementById('aviso');
    const dinero = n => 'L ' + Number(n).toLocaleString('es-HN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

    const tipoEntrega = () => {
        const r = form.querySelector('input[name="tipo_entrega"]:checked') || form.querySelector('input[name="tipo_entrega"]');
        return Number(r.value);
    };
    const tipoMetodo = () => {
        const r = form.querySelector('input[name="metodo_pago_id"]:checked');
        return r ? r.dataset.tipo : null;
    };

    function avisar(msg) {
        aviso.textContent = msg;
        aviso.classList.toggle('d-none', !msg);
        if (msg) aviso.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    // Totales en pantalla (el servidor los recalcula siempre)
    function recalcular() {
        const subtotal = Number(form.dataset.subtotal);
        const descuento = Number(form.dataset.descuento);
        const isv = Math.round((subtotal - descuento) * Number(form.dataset.tasa) * 100) / 100;
        const envio = tipoEntrega() === 1 ? Number(form.dataset.envio) : 0;

        document.getElementById('t-subtotal').textContent = dinero(subtotal);
        document.getElementById('t-descuento').textContent = '- ' + dinero(descuento);
        document.getElementById('t-isv').textContent = dinero(isv);
        document.getElementById('t-envio').textContent = envio ? dinero(envio) : 'Gratis';
        document.getElementById('t-total').textContent = dinero(subtotal - descuento + isv + envio);

        document.getElementById('bloque-direccion').classList.toggle('d-none', tipoEntrega() !== 1);
    }

    function mostrarBloques() {
        form.querySelectorAll('[data-bloque]').forEach(b => b.classList.toggle('d-none', b.dataset.bloque !== tipoMetodo()));
    }

    form.addEventListener('change', () => { recalcular(); mostrarBloques(); });

    // Selecciona el primer método disponible
    const primero = form.querySelector('input[name="metodo_pago_id"]:not(:disabled)');
    if (primero) primero.checked = true;
    recalcular();
    mostrarBloques();

        // Máscara: número de tarjeta (grupos de 4 con espacio)
    const tarjetaNumero = document.getElementById('tarjeta_numero');
    tarjetaNumero.addEventListener('input', (e) => {
        const v = e.target.value.replace(/\D/g, '').slice(0, 16);
        e.target.value = v.replace(/(\d{4})(?=\d)/g, '$1 ');
    });

    // Máscara: vencimiento MM/AA con la pleca automática
    const tarjetaVence = document.getElementById('tarjeta_vence');
    tarjetaVence.addEventListener('input', (e) => {
        let v = e.target.value.replace(/\D/g, '').slice(0, 4);
        if (v.length >= 3) v = v.slice(0, 2) + '/' + v.slice(2);
        e.target.value = v;
    });
    tarjetaVence.addEventListener('keydown', (e) => {
        if (e.key === 'Backspace' && e.target.value.endsWith('/')) {
            e.target.value = e.target.value.slice(0, -1);
        }
    });

    // Solo números en el CVV
    document.getElementById('tarjeta_cvv').addEventListener('input', (e) => {
        e.target.value = e.target.value.replace(/\D/g, '');
    });
    
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        if (form.dataset.enviando === '1') return;   // protege contra doble clic
        form.dataset.enviando = '1';
        btn.disabled = true;
        btn.textContent = 'Procesando...';
        avisar('');

        let redirigiendo = false;
        try {
            const datos = Object.fromEntries(new FormData(form).entries());
            const resp = await fetch(form.dataset.url, {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': form.dataset.csrf },
                body: JSON.stringify(datos),
            });
            const json = await resp.json().catch(() => ({}));

            if (resp.ok && json.redirect) {
                redirigiendo = true;
                window.location = json.redirect;
                return;
            }

            let msg = json.message || 'No se pudo completar la compra. Inténtalo de nuevo.';
            if (json.errors) msg = Object.values(json.errors).flat().join(' ');
            if (resp.status === 419) msg = 'La página expiró. Recárgala e inténtalo de nuevo.';
            if (resp.status === 429) msg = 'Demasiados intentos. Espera un momento.';
            avisar(msg);
        } catch (err) {
            avisar('No se pudo conectar con el servidor. Inténtalo de nuevo.');
        } finally {
            if (!redirigiendo) {
                form.dataset.enviando = '0';
                btn.disabled = false;
                btn.textContent = 'Confirmar compra';
            }
        }
    });
}
</script>
@endpush