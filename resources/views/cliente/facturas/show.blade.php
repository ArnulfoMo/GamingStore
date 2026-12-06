 @extends('layouts.cliente')

@section('titulo', 'Detalle de factura')

@section('content')

<div class="container-fluid py-4">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4 no-print">

        <div>
            <h2 class="mb-1">Detalle de factura</h2>
            <p class="text-muted mb-0">
                Consulta la información de tu comprobante de compra.
            </p>
        </div>

        <a href="{{ route('facturas.index') }}"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Volver a mis facturas
        </a>
    </div>

    <div class="card border-0 shadow-sm invoice-card">

        <div class="card-body p-4 p-lg-5">

            <div class="row g-4 align-items-start mb-4">
                <div class="col-md-7">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <i class="bi bi-controller fs-1 text-primary"></i>
                        <div>
                            <h3 class="mb-0">GAMING STORE</h3>
                            <small class="text-muted">
                                Gaming Store Honduras
                            </small>
                        </div>
                    </div>

                    <p class="mb-1">
                        <strong>RTN emisor:</strong>
                        {{ $factura->RTN_emisor }}
                    </p>

                    <p class="mb-1">
                        <strong>CAI:</strong>
                        {{ $factura->CAI }}
                    </p>

                    @if($factura->rangoFacturacion)
                        <p class="mb-1">
                            <strong>Fecha límite de emisión:</strong>
                            {{ $factura->rangoFacturacion->fecha_limite
                                ? \Carbon\Carbon::parse($factura->rangoFacturacion->fecha_limite)->format('d/m/Y')
                                : 'N/D' }}
                        </p>
                    @endif
                </div>

                <div class="col-md-5 text-md-end">

                    <h4 class="text-primary mb-3">FACTURA</h4>

                    <h5 class="mb-2">
                        {{ $factura->numero_factura }}
                    </h5>

                    <p class="mb-1">
                        <strong>Fecha de emisión:</strong>
                        {{ \Carbon\Carbon::parse($factura->fecha_emision)->format('d/m/Y') }}
                    </p>

                    <p class="mb-1">
                        <strong>Número de orden:</strong>
                        {{ $factura->venta->numero_orden ?? 'N/D' }}
                    </p>

                    <p class="mb-1">
                        <strong>Estado:</strong>

                        @if($factura->estado == 1)
                            <span class="badge bg-success">Emitida</span>
                        @else
                            <span class="badge bg-danger">Anulada</span>
                        @endif
                    </p>
                </div>
            </div>

            <hr>

            <div class="mb-4">

                <h5 class="mb-3">
                    <i class="bi bi-person me-2"></i>
                    Información del cliente
                </h5>

                <div class="row g-3">

                    <div class="col-md-6">
                        <small class="text-muted d-block">Nombre del cliente</small>
                        <strong>{{ $factura->nombre_cliente }}</strong>
                    </div>

                    <div class="col-md-6">
                        <small class="text-muted d-block">RTN del cliente</small>
                        <strong>{{ $factura->RTN_cliente }}</strong>
                    </div>
                </div>
            </div>

            <hr>

            <div class="mb-4">

                <h5 class="mb-3">
                    <i class="bi bi-calculator me-2"></i>
                    Resumen de facturación
                </h5>

                <div class="table-responsive">

                    <table class="table align-middle">

                        <tbody>

                            <tr>
                                <td>Subtotal</td>
                                <td class="text-end">
                                    L. {{ number_format($factura->subtotal, 2) }}
                                </td>
                            </tr>

                            <tr>
                                <td>Descuento</td>
                                <td class="text-end">
                                    L. {{ number_format($factura->descuento, 2) }}
                                </td>
                            </tr>

                            <tr>
                                <td>
                                    ISV ({{ $factura->tasa_isv }}%)
                                </td>
                                <td class="text-end">
                                    L. {{ number_format($factura->ISV, 2) }}
                                </td>
                            </tr>

                            <tr class="fw-bold fs-5">
                                <td>Total a pagar</td>
                                <td class="text-end text-primary">
                                    L. {{ number_format($factura->total, 2) }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <hr>

            <div class="text-center mt-4">
                <p class="fw-semibold mb-1">
                    ¡Gracias por comprar en Gaming Store!
                </p>

                <small class="text-muted">
                    Conserva este comprobante como respaldo de tu compra.
                </small>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4 no-print">

                <button type="button"
                        onclick="window.print()"
                        class="btn btn-primary">
                    <i class="bi bi-printer me-1"></i>
                    Imprimir factura
                </button>

            </div>
        </div>
    </div>
</div>

<style>
    @media print {

        body {
            background: #fff !important;
            color: #000 !important;
        }
        .no-print {
            display: none !important;
        }
        .invoice-card {
            box-shadow: none !important;
            border: 1px solid #ddd !important;
        }
        .card-body {
            color: #000 !important;
        }
        .text-muted {
            color: #555 !important;
        }
        .text-primary {
            color: #000 !important;
        }
        .badge {
            border: 1px solid #777 !important;
            color: #000 !important;
            background: transparent !important;
        }
    }
</style>
@endsection