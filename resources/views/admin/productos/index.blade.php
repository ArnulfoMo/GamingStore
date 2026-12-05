@extends('layouts.admin')

@section('titulo', 'Productos')
@section('page-title', 'Productos')

@section('page-actions')
    <a href="{{ route('admin.productos.create') }}" class="btn btn-primary">Agregar producto</a>
@endsection

@section('contenido')
<div class="card border">
    <div class="card-body">
        @if (session('success'))<div class="alert alert-success" role="status">{{ session('success') }}</div>@endif
        @include('admin.partials.filtro-busqueda', ['accion' => route('admin.productos.index'), 'placeholder' => 'Producto, categoría o SKU'])
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h2 class="h5 mb-1">Productos registrados</h2>
                <small class="text-secondary">Consolas, accesorios y artículos físicos. Los videojuegos se administran en su propio módulo.</small>
            </div>
            <span class="text-secondary">{{ $productos->total() }} registros</span>
        </div>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Categoría</th>
                        <th>SKU</th>
                        <th>Precio</th>
                        <th>Estado</th>
                        <th><span class="visually-hidden">Acciones</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($productos as $producto)
                        <tr>
                            <td class="fw-semibold">{{ $producto->nombre }}</td>
                            <td>{{ $producto->categoria_nombre ?? '—' }}</td>
                            <td>{{ $producto->sku ?? 'Sin SKU' }}</td>
                            <td>{{ $producto->precio !== null ? 'L ' . number_format($producto->precio, 2) : 'Sin precio' }}</td>
                            <td>{{ $producto->activo ? 'Activo' : 'Inactivo' }}</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.productos.edit', $producto->id) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                                @if ($producto->activo)
                                    <form method="POST" action="{{ route('admin.productos.destroy', $producto->id) }}" class="d-inline" onsubmit="return confirm('¿Desactivar este producto?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Desactivar</button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('admin.productos.estado', $producto->id) }}" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-outline-success">Activar</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-4">No hay productos registrados.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $productos->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
