
@extends('layouts.admin')

@section('titulo', 'Detalle de factura')
@section('page-title', 'Detalle de factura')

@section('page-actions')

    <a href="{{ route('admin.facturas.index') }}"
       class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i> Volver
    </a>

    <button type="button"
            onclick="window.print()"
            class="btn btn-primary btn-sm">
        <i class="bi bi-printer"></i> Imprimir
    </button>

@endsection

@section('contenido')

<div class="container-fluid">

    <div class="card shadow mb-4">

        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-3">

            <div>
                <h5 class="fw-bold mb-1">
                    Factura {{ $factura->numero_factura }}
                </h5>

                <p class="text-muted mb-0">
                    Emitida el
                    {{ \Carbon\Carbon::parse($factura->fecha_emision)->format('d/m/Y H:i') }}
                </p>
            </div>

            <div>
                @if($factura->estado == 1)

                    <span class="badge bg-success fs-6">
                        <i class="bi bi-check-circle"></i> Emitida
                    </span>

                @elseif($factura->estado == 0)

                    <span class="badge bg-danger fs-6">
                        <i class="bi bi-x-circle"></i> Anulada
                    </span>

                @else

                    <span class="badge bg-secondary fs-6">
                        Estado desconocido
                    </span>

                @endif
            </div>

        </div>

    </div>

    <div class="row">

        <div class="col-lg-8">

            <div class="card shadow mb-4">

                <div class="card-header py-3">
                    <h6 class="m-0 fw-bold text-primary">
                        <i class="bi bi-file-earmark-text me-2"></i>
                        Información del comprobante fiscal
                    </h6>
                </div>

                <div class="card-body">

                    <div class="text-center mb-4">
                        <small class="text-muted text-uppercase">
                            Número de factura
                        </small>

                        <h3 class="fw-bold text-primary">
                            {{ $factura->numero_factura }}
                        </h3>
                    </div>
                    
                    <hr>
                    
                    <h6 class="fw-bold mb-3">
                        <i class="bi bi-building me-2"></i>
                        Datos del emisor
                    </h6>
                    
                    <div class="row mb-4">
                        
                        <div class="col-md-6 mb-3">
                            <small class="text-muted">RTN del emisor</small>
                            <p class="fw-semibold mb-0">
                                {{ $factura->RTN_emisor }}
                            </p>
                        </div>

                        <p><strong>Departamento:</strong>{{ $factura->venta->sucursal->direccion->departamento ?? 'No registrado' }}</p>
                        <p><strong>Municipio:</strong>{{ $factura->venta->sucursal->direccion->ciudad ?? 'No registrado' }}</p>
                        <p><strong>Sucursal:</strong>{{ $factura->venta->sucursal->nombre ?? 'No registrada' }}</p>
    
                        <p>
                            @if($factura->venta && $factura->venta->sucursal && $factura->venta->sucursal->direccion)
                                @php
                                    $direccion = $factura->venta->sucursal->direccion;
                                @endphp
    
                                {{ $direccion->calle ? $direccion->calle . ', ' : '' }}
                                {{ $direccion->colonia ? $direccion->colonia . ', ' : '' }}
                                {{ $direccion->ciudad ? $direccion->ciudad . ', ' : '' }}
                                {{ $direccion->departamento }}
    
                                @if($direccion->referencia)
                                    <br>{{ $direccion->referencia }}
                                @endif
    
                            @else
                                No registrada
                            @endif
                        </p>
                        
                        <div class="col-md-6 mb-3">
                            <small class="text-muted">CAI</small>
                            <p class="fw-semibold mb-0">
                                {{ $factura->CAI }}
                            </p>
                        </div>

                    </div>

                    <hr>

                    <h6 class="fw-bold mb-3">
                        <i class="bi bi-person me-2"></i>
                        Datos del cliente
                    </h6>

                    <div class="row mb-4">

                        <div class="col-md-6 mb-3">
                            <small class="text-muted">Nombre del cliente</small>
                            <p class="fw-semibold mb-0">
                                {{ $factura->nombre_cliente ?? 'Consumidor final' }}
                            </p>
                        </div>

                        <div class="col-md-6 mb-3">
                            <small class="text-muted">RTN del cliente</small>
                            <p class="fw-semibold mb-0">
                                {{ $factura->RTN_cliente ?? 'No registrado' }}
                            </p>
                        </div>

                    </div>

                    <hr>

                    <h6 class="fw-bold mb-3">
                        <i class="bi bi-cart-check me-2"></i>
                        Información de la venta
                    </h6>

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <small class="text-muted">Identificador de venta</small>
                            <p class="fw-semibold mb-0">
                                #{{ $factura->venta_id }}
                            </p>
                        </div>

                        <div class="col-md-6 mb-3">
                            <small class="text-muted">Rango de facturación</small>
                            <p class="fw-semibold mb-0">
                            {{ $factura->rangoFacturacion->rango_inicial }}
                            al
                            {{ $factura->rangoFacturacion->rango_final }}
                            </p>
                        </div>

                        <div class="col-md-6 mb-3">
                            <small class="text-muted">ID de factura</small>
                            <p class="fw-semibold mb-0">
                                #{{ $factura->id }}
                            </p>
                        </div>

                        <div class="col-md-6 mb-3">
                            <small class="text-muted">Fecha y hora de emisión</small>
                            <p class="fw-semibold mb-0">
                                {{ \Carbon\Carbon::parse($factura->fecha_emision)->format('d/m/Y H:i:s') }}
                            </p>
                        </div>

                    </div>

                </div>
            </div>

        </div>

        <div class="col-lg-4">

            <div class="card shadow mb-4">

                <div class="card-header py-3">
                    <h6 class="m-0 fw-bold text-primary">
                        <i class="bi bi-calculator me-2"></i>
                        Total
                    </h6>
                </div>

                <div class="card-body">

                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Subtotal</span>
                        <span class="fw-semibold">
                            L {{ number_format($factura->subtotal, 2) }}
                        </span>
                    </div>

                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Descuento</span>
                        <span class="text-danger">
                            - L {{ number_format($factura->descuento, 2) }}
                        </span>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">
                            ISV ({{ number_format($factura->tasa_isv * 100, 2) }}%)
                        </span>

                        <span class="fw-semibold">
                            L {{ number_format($factura->ISV, 2) }}
                        </span>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-bold">TOTAL</span>

                        <h4 class="fw-bold text-success mb-0">
                            L {{ number_format($factura->total, 2) }}
                        </h4>
                    </div>

                </div>
            </div>

            {{-- Información adicional --}}
            <div class="card shadow mb-4">

                <div class="card-header py-3">
                    <h6 class="m-0 fw-bold text-primary">
                        Información fiscal
                    </h6>
                </div>

                <div class="card-body">

                    <div class="mb-3">
                        <small class="text-muted">CAI</small>
                        <p class="small fw-semibold mb-0">
                            {{ $factura->CAI }}
                        </p>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted">Rango de facturación</small>
                        <p class="fw-semibold mb-0">
                            {{ $factura->rangoFacturacion->rango_inicial }}
                            al
                            {{ $factura->rangoFacturacion->rango_final }}
                        </p>
                    </div>

                    <div>
                        <small class="text-muted">Estado del comprobante</small>
                        <p class="fw-semibold mb-0">
                            {{ $factura->estado == 1 ? 'Emitida' : ($factura->estado == 0 ? 'Anulada' : 'Desconocido') }}
                        </p>
                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

{{-- FORMATO EXCLUSIVO DE IMPRESIÓN --}}
<div id="factura-impresion">
    
    
    <div class="text-center mb-4">
        <img class="main-logo" src="{{ asset('admin-assets/img/logo/logo.svg') }}" alt="Gaming Store">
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
        <p><strong>Departamento:</strong>{{ $factura->venta->sucursal->direccion->departamento ?? 'No registrado' }}</p>
        <p><strong>Municipio:</strong>{{ $factura->venta->sucursal->direccion->ciudad ?? 'No registrado' }}</p>
        <p><strong>Sucursal:</strong>{{ $factura->venta->sucursal->nombre ?? 'No registrada' }}</p>

        <p>
            @if($factura->venta && $factura->venta->sucursal && $factura->venta->sucursal->direccion)
                @php
                    $direccion = $factura->venta->sucursal->direccion;
                @endphp

                {{ $direccion->calle ? $direccion->calle . ', ' : '' }}
                {{ $direccion->colonia ? $direccion->colonia . ', ' : '' }}
                {{ $direccion->ciudad ? $direccion->ciudad . ', ' : '' }}
                {{ $direccion->departamento }}

                @if($direccion->referencia)
                    <br>{{ $direccion->referencia }}
                @endif

            @else
                No registrada
            @endif
        </p>



        @if($factura->estado == 0)
            <h5>FACTURA ANULADA</h5>
        @endif
    </div>

    <hr>

    <h6 class="fw-bold">DATOS DEL EMISOR</h6>

    <p><strong>RTN:</strong> {{ $factura->RTN_emisor }}</p>
    <p><strong>CAI:</strong> {{ $factura->CAI }}</p>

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
                @forelse($factura->venta->detalles ?? [] as $detalle)
                    <tr>
                        <td>{{ $detalle->nombre_producto }}</td>
                        <td>{{ $detalle->sku }}</td>
                        <td class="text-center">{{ $detalle->cantidad }}</td>
                        <td class="text-end">
                            L {{ number_format($detalle->precio_unitario, 2) }}
                        </td>
                        <td class="text-end">
                            L {{ number_format($detalle->subtotal, 2) }}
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
                    L {{ number_format($factura->subtotal, 2) }}
                </td>
            </tr>

            <tr>
                <td>Descuento</td>
                <td class="text-end">
                    L {{ number_format($factura->descuento, 2) }}
                </td>
            </tr>

            <tr>
                <td>ISV ({{ number_format($factura->tasa_isv * 100, 2) }}%)</td>
                <td class="text-end">
                    L {{ number_format($factura->ISV, 2) }}
                </td>
            </tr>

            <tr>
                <th>TOTAL</th>
                <th class="text-end">
                    L {{ number_format($factura->total, 2) }}
                </th>
            </tr>
        </tbody>
    </table>

    <hr>

    <p>
        <p>
            <strong>Rango de facturación:</strong>
            {{ $factura->rangoFacturacion->rango_inicial }}
            al
            {{ $factura->rangoFacturacion->rango_final }}
        </p>

        <p>
            <strong>Fecha límite de emisión:</strong>
            {{ \Carbon\Carbon::parse($factura->rangoFacturacion->fecha_limite)->format('d/m/Y') }}
        </p>

        <p>
            <strong>Número de factura emitido:</strong>
            {{ $factura->numero_factura }}
        </p>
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
            font-size: 12px;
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