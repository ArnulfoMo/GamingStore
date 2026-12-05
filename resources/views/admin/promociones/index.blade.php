@extends('layouts.admin')

@section('titulo', 'Promociones')
@section('page-title', 'Promociones')

@section('page-actions')
    <a href="{{ route('admin.promociones.create') }}" class="btn btn-primary">Crear promoción</a>
@endsection

@section('contenido')
    @if (session('success'))
        <div class="alert alert-success" role="status">{{ session('success') }}</div>
    @endif

    <div class="card border"><div class="card-body">
        @include('admin.partials.filtro-busqueda', ['accion' => route('admin.promociones.index'), 'placeholder' => 'Promoción, producto o SKU'])
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h2 class="h5 mb-1">Ofertas registradas</h2>
                <small class="text-secondary">Cada promoción se aplica a las variantes seleccionadas.</small>
            </div>
            <span class="text-secondary">{{ $promociones->total() }} registros</span>
        </div>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead><tr>
                    <th>Promoción</th><th>Descuento</th><th>Vigencia</th><th>Variantes</th><th>Estado</th><th><span class="visually-hidden">Acciones</span></th>
                </tr></thead>
                <tbody>
                    @forelse ($promociones as $promocion)
                        <tr>
                            <td class="fw-semibold">{{ $promocion->nombre }}</td>
                            <td>{{ $promocion->tipo_descuento === 1 ? number_format((float) $promocion->valor_descuento, 2).'%' : 'L '.number_format((float) $promocion->valor_descuento, 2) }}</td>
                            <td>{{ $promocion->fecha_inicio->format('d/m/Y H:i') }}<br><small class="text-secondary">al {{ $promocion->fecha_fin->format('d/m/Y H:i') }}</small></td>
                            <td>{{ $promocion->variantes_count }}</td>
                            <td><span class="badge {{ $promocion->activo ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $promocion->activo ? 'Activa' : 'Inactiva' }}</span></td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.promociones.edit', ['promocion' => $promocion->id]) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                                @if ($promocion->activo)
                                    <form method="POST" action="{{ route('admin.promociones.destroy', ['promocion' => $promocion->id]) }}" class="d-inline" onsubmit="return confirm('¿Desactivar esta promoción?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Desactivar</button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('admin.promociones.estado', ['promocion' => $promocion->id]) }}" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-outline-success">Activar</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-4">No hay promociones registradas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $promociones->links('pagination::bootstrap-5') }}
    </div></div>
@endsection
