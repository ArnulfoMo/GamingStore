@use('App\Models\Compra')
@extends('layouts.admin')

@section('titulo', 'Detalle de compra')
@section('page-title', 'Compra #' . $compra->id)

@section('contenido')
<div class="card mb-4">
    <div class="card-header">Información general</div>
    <div class="card-body">
        <dl class="row text-break mb-0">
            <dt class="col-sm-4">Proveedor</dt>
            <dd class="col-sm-8">{{ $compra->proveedor->nombre ?? $compra->proveedor->razon_social ?? 'Proveedor '.$compra->proveedor_id }}</dd>
            <dt class="col-sm-4">Sucursal</dt>
            <dd class="col-sm-8">{{ $compra->sucursal->nombre ?? 'Sucursal '.$compra->sucursal_id }}</dd>
            <dt class="col-sm-4">Empleado</dt>
            <dd class="col-sm-8">{{ $compra->empleado?->nombre_completo ?? 'No asignado' }}</dd>
            <dt class="col-sm-4">Fecha</dt>
            <dd class="col-sm-8">{{ $compra->fecha?->format('d/m/Y H:i') }}</dd>
            <dt class="col-sm-4">Estado</dt>
            <dd class="col-sm-8">{{ Compra::etiquetaEstado((int) $compra->estado) }}</dd>
            <dt class="col-sm-4">Observaciones</dt>
            <dd class="col-sm-8">{{ $compra->observaciones ?: 'Sin observaciones' }}</dd>
        </dl>
    </div>
</div>

<div class="card">
    <div class="card-header">Productos comprados</div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle text-nowrap">
                <thead>
                    <tr>
                        <th scope="col">Producto</th>
                        <th scope="col">SKU</th>
                        <th scope="col">Cantidad</th>
                        <th scope="col">Costo unitario</th>
                        <th scope="col">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($compra->detalles as $detalle)
                        <tr>
                            <td class="text-break">{{ $detalle->productoVariante?->producto?->nombre ?? 'Producto no disponible' }}</td>
                            <td>{{ $detalle->productoVariante?->sku ?? 'N/A' }}</td>
                            <td>{{ $detalle->cantidad }}</td>
                            <td>L. {{ number_format($detalle->costo_unitario, 2) }}</td>
                            <td>L. {{ number_format($detalle->subtotal, 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center py-4">No hay detalles registrados.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="text-end">
            <p class="mb-1">Subtotal: L. {{ number_format($compra->subtotal, 2) }}</p>
            <p class="mb-1">Impuesto: L. {{ number_format($compra->impuesto, 2) }}</p>
            <h4 class="mb-0">Total: L. {{ number_format($compra->total, 2) }}</h4>
        </div>

        <div class="d-flex flex-wrap justify-content-end gap-2 mt-4">
            <a href="{{ route('admin.compras.index') }}" class="btn btn-outline-light">Volver</a>
            @if ($compra->estado == Compra::PENDIENTE && auth()->user()->isAdmin())
                <a href="{{ route('admin.compras.edit', $compra) }}" class="btn btn-primary">Editar</a>
            @endif
        </div>
    </div>
</div>
@endsection
