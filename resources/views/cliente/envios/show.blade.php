@extends('layouts.cliente')

@section('title', 'Seguimiento de envío')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">Seguimiento de envío</h2>
            <p class="text-muted mb-0">
                Consulta los detalles y el estado actual de tu pedido.
            </p>
        </div>

        <a href="{{ route('envios.index') }}"
           class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Volver
        </a>
    </div>

    @php
        $estados = [
            0 => ['texto' => 'Pendiente', 'clase' => 'warning', 'icono' => 'fa-clock'],
            1 => ['texto' => 'En tránsito', 'clase' => 'primary', 'icono' => 'fa-truck'],
            2 => ['texto' => 'Entregado', 'clase' => 'success', 'icono' => 'fa-check-circle'],
            3 => ['texto' => 'Incidencia', 'clase' => 'danger', 'icono' => 'fa-exclamation-triangle'],
        ];

        $estadoActual = $estados[$envio->estado] ?? [
            'texto' => 'Desconocido',
            'clase' => 'secondary',
            'icono' => 'fa-question-circle'
        ];
    @endphp

    <div class="row g-4">

        <div class="col-lg-8">

            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div>
                            <h5 class="mb-1">Estado del envío</h5>
                            <p class="text-muted mb-0">
                                Pedido: {{ $envio->venta->numero_orden ?? '#' . $envio->venta_id }}
                            </p>
                        </div>

                        <span class="badge bg-{{ $estadoActual['clase'] }} fs-6">
                            <i class="fas {{ $estadoActual['icono'] }} me-1"></i>
                            {{ $estadoActual['texto'] }}
                        </span>
                    </div>

                    <div class="row text-center g-3">

                        <div class="col-4">
                            <div class="p-3 rounded bg-warning bg-opacity-10 text-warning">
                                <i class="fas fa-clipboard-list fa-2x mb-2"></i>
                                <p class="mb-0 small fw-semibold">Pendiente</p>
                            </div>
                        </div>

                        <div class="col-4">
                            <div class="p-3 rounded bg-primary bg-opacity-10 text-primary">
                                <i class="fas fa-truck fa-2x mb-2"></i>
                                <p class="mb-0 small fw-semibold">En tránsito</p>
                            </div>
                        </div>

                        <div class="col-4">
                            <div class="p-3 rounded bg-success bg-opacity-10 text-success">
                                <i class="fas fa-check-circle fa-2x mb-2"></i>
                                <p class="mb-0 small fw-semibold">Entregado</p>
                            </div>
                        </div>

                    </div>

                    @if($envio->estado == 3)
                        <div class="alert alert-danger mt-4 mb-0">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            Tu envío presenta una incidencia. Consulta las observaciones para más información.
                        </div>
                    @endif

                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-header bg-transparent py-3">
                    <h5 class="mb-0">Información del envío</h5>
                </div>

                <div class="card-body p-4">

                    <div class="row g-4">

                        <div class="col-md-6">
                            <small class="text-muted">Empresa de envío</small>
                            <p class="fw-semibold mb-0">
                                {{ $envio->empresaEnvio->nombre ?? 'No asignada' }}
                            </p>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Número de seguimiento</small>
                            <p class="fw-semibold mb-0">
                                {{ $envio->numero_seguimiento ?? 'Pendiente de asignación' }}
                            </p>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Fecha de despacho</small>
                            <p class="fw-semibold mb-0">
                                {{ $envio->fecha_despacho
                                    ? \Carbon\Carbon::parse($envio->fecha_despacho)->format('d/m/Y')
                                    : 'Pendiente' }}
                            </p>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Entrega estimada</small>
                            <p class="fw-semibold mb-0">
                                {{ $envio->fecha_entrega_estimada
                                    ? \Carbon\Carbon::parse($envio->fecha_entrega_estimada)->format('d/m/Y')
                                    : 'No disponible' }}
                            </p>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Fecha de entrega</small>
                            <p class="fw-semibold mb-0">
                                {{ $envio->fecha_entrega
                                    ? \Carbon\Carbon::parse($envio->fecha_entrega)->format('d/m/Y')
                                    : 'Aún no entregado' }}
                            </p>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Sucursal</small>
                            <p class="fw-semibold mb-0">
                                {{ $envio->sucursal->nombre ?? 'No especificada' }}
                            </p>
                        </div>

                    </div>

                    @if($envio->observaciones)
                        <hr>
                        <h6>Observaciones</h6>
                        <p class="text-muted mb-0">{{ $envio->observaciones }}</p>
                    @endif

                </div>
            </div>

        </div>

        <div class="col-lg-4">

            <div class="card shadow-sm border-0">
                <div class="card-header bg-transparent py-3">
                    <h5 class="mb-0">Resumen del pedido</h5>
                </div>

                <div class="card-body">

                    <div class="mb-3">
                        <small class="text-muted">Número de orden</small>
                        <p class="fw-semibold mb-0">
                            {{ $envio->venta->numero_orden ?? '#' . $envio->venta_id }}
                        </p>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted">Fecha de compra</small>
                        <p class="fw-semibold mb-0">
                            {{ $envio->venta && $envio->venta->fecha
                                ? \Carbon\Carbon::parse($envio->venta->fecha)->format('d/m/Y')
                                : 'No disponible' }}
                        </p>
                    </div>

                    <div class="mb-0">
                        <small class="text-muted">Estado actual</small>
                        <p class="mb-0">
                            <span class="badge bg-{{ $estadoActual['clase'] }}">
                                {{ $estadoActual['texto'] }}
                            </span>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
