@extends('layouts.admin')

@section('title', 'Venta ' . ($venta->numero_orden ?? '#' . $venta->id) . ' — Gaming Store')

@section('contenido')
@php
    $ultimoPago = $venta->pagos->sortByDesc('id')->first();
@endphp
<style>
    .ventas-admin-wrap svg {
        width: 16px !important;
        height: 16px !important;
        max-width: 16px !important;
        max-height: 16px !important;
        display: inline-block !important;
    }
</style>

<div class="admin-section ventas-admin-wrap">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="admin-page-title mb-1">Venta {{ $venta->numero_orden ?? '#' . $venta->id }}</h2>
            <p class="text-muted mb-0">
                Cliente: <strong>{{ $venta->usuario->name ?? '—' }}</strong> ·
                Estado actual: <span class="badge bg-{{ $venta->colorEstado() }}">{{ $venta->etiquetaEstado() }}</span>
            </p>
        </div>
        <a href="{{ route('admin.ventas.index') }}" class="btn btn-outline-light">Volver a ventas</a>
    </div>

    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <div class="row g-4">
        <section class="col-lg-8">
            <div class="admin-card">
                <div class="admin-card-body">
                    <h3 class="h5 mb-3">Artículos vendidos</h3>
                    @foreach ($venta->detalles as $det)
                        @php
                            $linea = (float) $det->subtotal - (float) $det->descuento;
                        @endphp
                        <div class="d-flex justify-content-between align-items-start gap-3 border-bottom border-secondary py-3">
                            <div>
                                <strong>{{ $det->nombre_producto }}</strong>
                                <div class="small text-muted">SKU: {{ $det->sku }} · Cantidad: {{ $det->cantidad }} · L {{ number_format((float) $det->precio_unitario, 2) }} c/u</div>
                                @if ((float) $det->descuento > 0)
                                    <div class="small text-success">Descuento: L {{ number_format((float) $det->descuento, 2) }}</div>
                                @endif
                            </div>
                            <div class="text-end">
                                <strong>L {{ number_format($linea, 2) }}</strong>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <aside class="col-lg-4">
            <div class="admin-card mb-4">
                <div class="admin-card-body">
                    <h3 class="h5 mb-3">Cambiar estado</h3>
                    @error('estado')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                    @if ($venta->transicionesPermitidas())
                        <form method="POST" action="{{ route('admin.ventas.estado', $venta) }}">
                            @csrf
                            @method('PATCH')
                            <div class="mb-3">
                                <label for="estado" class="form-label">Nuevo estado</label>
                                <select id="estado" name="estado" class="form-select admin-input">
                                    @foreach ($venta->transicionesPermitidas() as $codigo)
                                        <option value="{{ $codigo }}">{{ \App\Models\Venta::ESTADOS[$codigo] }}</option>
                                    @endforeach
                                </select>
                                <div class="form-text">Cancelar o reembolsar devuelve el stock y libera las claves no reveladas.</div>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Guardar estado</button>
                        </form>
                    @else
                        <p class="text-muted mb-0">Esta venta ya no admite cambios de estado.</p>
                    @endif
                </div>
            </div>

            <div class="admin-card">
                <div class="admin-card-body">
                    <h3 class="h5 mb-3">Totales y pago</h3>
                    <div class="d-flex justify-content-between"><span>Subtotal</span><span>L {{ number_format((float) $venta->subtotal, 2) }}</span></div>
                    <div class="d-flex justify-content-between text-success"><span>Descuento</span><span>- L {{ number_format((float) $venta->descuento, 2) }}</span></div>
                    <div class="d-flex justify-content-between"><span>ISV</span><span>L {{ number_format((float) $venta->ISV, 2) }}</span></div>
                    <div class="d-flex justify-content-between"><span>Envío</span><span>L {{ number_format((float) $venta->costo_envio, 2) }}</span></div>
                    <hr class="border-secondary">
                    <div class="d-flex justify-content-between fs-5"><strong>Total</strong><strong>L {{ number_format((float) $venta->total, 2) }}</strong></div>
                    @if ($ultimoPago)
                        <div class="small text-muted mt-3">
                            Pago: {{ $ultimoPago->etiquetaEstado() }}
                            @if ($ultimoPago->referencia_transaccion)
                                · Ref: {{ $ultimoPago->referencia_transaccion }}
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </aside>
    </div>
</div>
@endsection