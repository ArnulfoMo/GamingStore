@extends('layouts.cliente')

@section('titulo', 'Mis facturas')

@section('content')

<div class="container-fluid py-4">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="mb-1">Mis facturas</h2>
        </div>

        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-receipt fs-2 text-primary"></i>
        </div>
    </div>

    <div class="row g-3 mb-4">

        <div class="col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-primary bg-opacity-10 p-3">
                        <i class="bi bi-receipt fs-4" style="color: #0d6efd !important;"></i>
                    </div>

                    <div>
                        <p class="text-muted mb-1">Total de facturas</p>
                        <h4 class="mb-0">{{ $facturas->total() }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-success bg-opacity-10 p-3">
                        <i class="bi bi-check-circle fs-4" style="color: #198754 !important;"></i>
                    </div>

                    <div>
                        <p class="text-muted mb-1">Facturas emitidas</p>
                        <h4 class="mb-0">
                            {{ $facturas->getCollection()->where('estado', 1)->count() }}
                        </h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-danger bg-opacity-10 p-3">
                        <i class="bi bi-x-circle fs-4" style="color: #dc3545 !important;"></i>
                    </div>

                    <div>
                        <p class="text-muted mb-1">Facturas anuladas</p>
                        <h4 class="mb-0">
                            {{ $facturas->getCollection()->where('estado', 0)->count() }}
                        </h4>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div class="card border-0 shadow-sm">

        <div class="card-header bg-transparent py-3">
            <h5 class="mb-0">
                <i class="bi bi-file-earmark-text me-2"></i>
                Historial de facturación
            </h5>
        </div>

        <div class="card-body">

            @if($facturas->isEmpty())

                <div class="text-center py-5">
                    <i class="bi bi-receipt text-muted" style="font-size: 3.5rem;"></i>

                    <h5 class="mt-3">Todavía no tienes facturas</h5>

                    <p class="text-muted mb-0">
                        Las facturas generadas por tus compras aparecerán aquí.
                    </p>
                </div>

            @else

                <div class="table-responsive">

                    <table class="table align-middle">

                        <thead>
                            <tr>
                                <th>Número de factura</th>
                                <th>Número de orden</th>
                                <th>Fecha de emisión</th>
                                <th>Total</th>
                                <th>Estado</th>
                                <th class="text-end">Acciones</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($facturas as $factura)

                                <tr>
                                    <td class="fw-semibold">
                                        {{ $factura->numero_factura }}
                                    </td>

                                    <td>
                                        {{ $factura->venta->numero_orden ?? 'N/D' }}
                                    </td>

                                    <td>
                                        {{ $factura->fecha_emision
                                            ? \Carbon\Carbon::parse($factura->fecha_emision)->format('d/m/Y')
                                            : 'N/D' }}
                                    </td>

                                    <td class="fw-semibold">
                                        L. {{ number_format($factura->total, 2) }}
                                    </td>

                                    <td>
                                        @if($factura->estado == 1)
                                            <span class="badge bg-success">
                                                <i class="bi bi-check-circle me-1"></i>
                                                Emitida
                                            </span>
                                        @else
                                            <span class="badge bg-danger">
                                                <i class="bi bi-x-circle me-1"></i>
                                                Anulada
                                            </span>
                                        @endif
                                    </td>

                                    <td class="text-end">
                                        <a href="{{ route('facturas.show', $factura->id) }}"
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye me-1"></i>
                                            Ver factura
                                        </a>
                                    </td>
                                </tr>

                            @endforeach
                        </tbody>

                    </table>

                </div>

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">

                    <small class="text-muted">
                        Mostrando {{ $facturas->firstItem() }} a
                        {{ $facturas->lastItem() }} de
                        {{ $facturas->total() }} facturas
                    </small>

                    {{ $facturas->links() }}

                </div>

            @endif
        </div>
    </div>
</div>
@endsection