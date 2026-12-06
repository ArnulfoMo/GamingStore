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


{{-- FORMATO FISCAL EXCLUSIVO DE IMPRESIÓN --}}
<div id="factura-impresion">

    <div class="text-center mb-4">

        <img class="main-logo"
             src="{{ asset('admin-assets/img/logo/logo.svg') }}"
             alt="Gaming Store"
             style="max-width: 110px; max-height: 80px;">

        <h3 class="fw-bold">GAMING STORE HONDURAS</h3>

        <p>
            <strong>RTN:</strong> {{ $factura->RTN_emisor }}
        </p>

        <h5 class="fw-bold">COMPROBANTE FISCAL</h5>

        <h4>FACTURA No. {{ $factura->numero_factura }}</h4>

        <p>
            Fecha de emisión:
            {{ \Carbon\Carbon::parse($factura->fecha_emision)->format('d/m/Y H:i:s') }}
        </p>

        @if($factura->estado == 0)
            <h5 class="text-danger">FACTURA ANULADA</h5>
        @endif

    </div>

    <hr>

    <h6 class="fw-bold">DATOS DEL EMISOR</h6>

    <p><strong>RTN:</strong> {{ $factura->RTN_emisor }}</p>
    <p><strong>CAI:</strong> {{ $factura->CAI }}</p>

    <p>
        <strong>Departamento:</strong>
        {{ $factura->venta->sucursal->direccion->departamento ?? 'No registrado' }}
    </p>

    <p>
        <strong>Municipio:</strong>
        {{ $factura->venta->sucursal->direccion->ciudad ?? 'No registrado' }}
    </p>

    <p>
        <strong>Sucursal:</strong>
        {{ $factura->venta->sucursal->nombre ?? 'No registrada' }}
    </p>

    @if($factura->venta?->sucursal?->direccion)

        @php
            $direccion = $factura->venta->sucursal->direccion;
        @endphp

        <p>
            <strong>Dirección:</strong>

            {{ $direccion->calle ? $direccion->calle . ', ' : '' }}
            {{ $direccion->colonia ? $direccion->colonia . ', ' : '' }}
            {{ $direccion->ciudad ? $direccion->ciudad . ', ' : '' }}
            {{ $direccion->departamento }}

            @if($direccion->referencia)
                <br>{{ $direccion->referencia }}
            @endif
        </p>

    @endif

    <hr>

    <h6 class="fw-bold">DATOS DEL CLIENTE</h6>

    <p>
        <strong>Nombre:</strong>
        {{ $factura->nombre_cliente ?? 'Consumidor final' }}
    </p>

    <p>
        <strong>RTN:</strong>
        {{ $factura->RTN_cliente ?? 'No registrado' }}
    </p>

    <hr>

    <h6 class="fw-bold">DETALLE DE LA VENTA</h6>

    <p>
        <strong>Número de venta:</strong>
        #{{ $factura->venta_id }}
    </p>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Producto</th>
                <th>SKU</th>
                <th>Cantidad</th>
                <th>Precio unitario</th>
                <th>Subtotal</th>
            </tr>
        </thead>

        <tbody>

            @forelse($factura->venta?->detalles ?? [] as $detalle)

                <tr>
                    <td>{{ $detalle->nombre_producto }}</td>
                    <td>{{ $detalle->sku ?? 'N/D' }}</td>
                    <td class="text-center">{{ $detalle->cantidad }}</td>

                    <td class="text-end">
                        L. {{ number_format($detalle->precio_unitario, 2) }}
                    </td>

                    <td class="text-end">
                        L. {{ number_format($detalle->subtotal, 2) }}
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="5" class="text-center">
                        No hay productos registrados en esta venta.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
    <hr>

    <h6 class="fw-bold">RESUMEN DE FACTURACIÓN</h6>
    <table class="table table-bordered">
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
                    ISV ({{ number_format($factura->tasa_isv * 100, 2) }}%)
                </td>
                <td class="text-end">
                    L. {{ number_format($factura->ISV, 2) }}
                </td>
            </tr>

            <tr>
                <th>TOTAL</th>
                <th class="text-end">
                    L. {{ number_format($factura->total, 2) }}
                </th>
            </tr>
        </tbody>
    </table>

    <hr>
    <h6 class="fw-bold">INFORMACIÓN FISCAL</h6>

    @if($factura->rangoFacturacion)

        <p>
            <strong>Rango de facturación:</strong>
            {{ $factura->rangoFacturacion->rango_inicial }}
            al
            {{ $factura->rangoFacturacion->rango_final }}
        </p>
        <p>
            <strong>Fecha límite de emisión:</strong>

            {{ $factura->rangoFacturacion->fecha_limite
                ? \Carbon\Carbon::parse($factura->rangoFacturacion->fecha_limite)->format('d/m/Y')
                : 'N/D' }}
        </p>

    @endif
    <p>
        <strong>Número de factura emitido:</strong>
        {{ $factura->numero_factura }}
    </p>

    <div class="text-center mt-5">
        <strong>Gracias por su compra</strong>
        <p>GAMING STORE HONDURAS</p>
    </div>
</div>


<style>
    #factura-impresion {
        display: none;
    }

    @media print {

        @page {
            size: letter;
            margin: 15mm;
        }

        body {
            background: #fff !important;
            color: #000 !important;
        }

        body * {
            visibility: hidden !important;
        }

        #factura-impresion,
        #factura-impresion * {
            visibility: visible !important;
        }

        #factura-impresion {
            display: block !important;
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            color: #000 !important;
            background: #fff !important;
            font-family: Arial, sans-serif;
            font-size: 12px;
        }

        #factura-impresion h3,
        #factura-impresion h4,
        #factura-impresion h5,
        #factura-impresion h6,
        #factura-impresion p,
        #factura-impresion strong {
            color: #000 !important;
        }

        #factura-impresion table {
            width: 100%;
            border-collapse: collapse;
        }

        #factura-impresion th,
        #factura-impresion td {
            border: 1px solid #000 !important;
            padding: 8px;
            color: #000 !important;
        }

        #factura-impresion hr {
            border-color: #000 !important;
        }
    }
</style>
@endsection