@use('App\Models\Compra')

<div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
    <h2 class="h5 mb-0">Compras a proveedores</h2>
    <span class="text-secondary">{{ $compras->total() }} registros</span>
</div>
<div class="table-responsive">
    <table class="table table-hover align-middle text-nowrap">
        <thead>
            <tr>
                <th scope="col">ID</th>
                <th scope="col">Proveedor</th>
                <th scope="col">Sucursal</th>
                <th scope="col">Empleado</th>
                <th scope="col">Fecha</th>
                <th scope="col">Total</th>
                <th scope="col">Estado</th>
                <th scope="col">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($compras as $compra)
                <tr>
                    <td>{{ $compra->id }}</td>
                    <td class="text-break">{{ $compra->proveedor->nombre ?? $compra->proveedor->razon_social ?? 'Proveedor '.$compra->proveedor_id }}</td>
                    <td>{{ $compra->sucursal->nombre ?? 'Sucursal '.$compra->sucursal_id }}</td>
                    <td>{{ $compra->empleado?->nombre_completo ?? 'No asignado' }}</td>
                    <td>{{ $compra->fecha?->format('d/m/Y') }}</td>
                    <td>L. {{ number_format($compra->total, 2) }}</td>
                    <td><span class="badge text-bg-secondary">{{ Compra::etiquetaEstado((int) $compra->estado) }}</span></td>
                    <td>@include('admin.compras.partials.acciones')</td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center py-4">No hay compras registradas.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@include('admin.partials.paginacion-catalogos', ['registros' => $compras])
