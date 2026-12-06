@extends('layouts.cliente')

@section('title', 'Mis envíos')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">Mis envíos</h2>
            <p class="text-muted mb-0">Consulta el estado y seguimiento de tus pedidos.</p>
        </div>
        <i class="fas fa-truck fa-2x text-primary"></i>
    </div>

    @if($envios->isEmpty())
        <div class="card shadow-sm border-0">
            <div class="card-body text-center py-5">
                <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                <h5>No tienes envíos registrados</h5>
                <p class="text-muted mb-0">
                    Cuando se registre un envío para alguna de tus compras, aparecerá aquí.
                </p>
            </div>
        </div>
    @else

        <div class="card shadow-sm border-0">
            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Pedido</th>
                                <th>Empresa de envío</th>
                                <th>Número de seguimiento</th>
                                <th>Fecha de despacho</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($envios as $envio)
                                <tr>
                                    <td>
                                        {{ $envio->venta->numero_orden ?? 'Pedido #' . $envio->venta_id }}
                                    </td>

                                    <td>
                                        {{ $envio->empresaEnvio->nombre ?? 'No asignada' }}
                                    </td>

                                    <td>
                                        {{ $envio->numero_seguimiento ?? 'Pendiente' }}
                                    </td>

                                    <td>
                                        {{ $envio->fecha_despacho
                                            ? \Carbon\Carbon::parse($envio->fecha_despacho)->format('d/m/Y')
                                            : 'No despachado' }}
                                    </td>

                                    <td>
                                        @switch($envio->estado)
                                            @case(0)
                                                <span class="badge bg-warning text-dark">Pendiente</span>
                                                @break

                                            @case(1)
                                                <span class="badge bg-primary">En tránsito</span>
                                                @break

                                            @case(2)
                                                <span class="badge bg-success">Entregado</span>
                                                @break

                                            @case(3)
                                                <span class="badge bg-danger">Incidencia</span>
                                                @break

                                            @default
                                                <span class="badge bg-secondary">Desconocido</span>
                                        @endswitch
                                    </td>

                                    <td>
                                        <a href="{{ route('envios.show', $envio->id) }}"
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i> Ver seguimiento
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $envios->links() }}
                </div>

            </div>
        </div>

    @endif

</div>
@endsection
