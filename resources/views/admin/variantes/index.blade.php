@extends('layouts.admin')

@section('titulo', 'Variantes')
@section('page-title', 'Variantes de producto')
@section('page-actions')<a class="btn btn-primary" href="{{ route('admin.variantes.create') }}">Agregar variante</a>@endsection

@section('contenido')
<div class="card border"><div class="card-body">
    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @include('admin.partials.filtro-busqueda', ['accion' => route('admin.variantes.index'), 'placeholder' => 'Producto, SKU, plataforma o edición'])
    <div class="table-responsive"><table class="table align-middle">
        <thead><tr><th>Producto</th><th>Plataforma</th><th>Edición</th><th>Formato</th><th>SKU</th><th>Precio</th><th>Estado</th><th></th></tr></thead>
        <tbody>@forelse ($variantes as $variante)
            <tr><td>{{ $variante->producto }}</td><td>{{ $variante->plataforma ?: '—' }}</td><td>{{ $variante->edicion ?: '—' }}</td><td>{{ $variante->formato == 2 ? 'Digital' : 'Físico' }}</td><td>{{ $variante->sku }}</td><td>L {{ number_format($variante->precio, 2) }}</td><td>{{ $variante->activo ? 'Activa' : 'Inactiva' }}</td>
                <td class="text-end text-nowrap"><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.variantes.edit', $variante->id) }}">Editar</a>@if ($variante->activo)<form class="d-inline" method="POST" action="{{ route('admin.variantes.destroy', $variante->id) }}" onsubmit="return confirm('¿Desactivar esta variante?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Desactivar</button></form>@else<form class="d-inline" method="POST" action="{{ route('admin.variantes.estado', $variante->id) }}">@csrf @method('PATCH')<button class="btn btn-sm btn-outline-success">Activar</button></form>@endif</td></tr>
        @empty<tr><td colspan="8" class="text-center">No hay variantes registradas.</td></tr>@endforelse</tbody>
    </table></div>
    {{ $variantes->links('pagination::bootstrap-5') }}
</div></div>
@endsection
