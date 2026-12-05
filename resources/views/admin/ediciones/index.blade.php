@extends('layouts.admin')
@section('titulo', 'Ediciones')
@section('page-title', 'Ediciones de videojuegos')
@section('page-actions')<a class="btn btn-primary" href="{{ route('admin.ediciones.create') }}">Agregar edición</a>@endsection
@section('contenido')
<div class="card border"><div class="card-body">
    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if (session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
    @include('admin.partials.filtro-busqueda', ['accion' => route('admin.ediciones.index'), 'placeholder' => 'Edición o videojuego'])
    <div class="table-responsive"><table class="table align-middle"><thead><tr><th>Videojuego</th><th>Edición</th><th>Descripción</th><th></th></tr></thead><tbody>
    @forelse ($ediciones as $edicion)<tr><td>{{ $edicion->videojuego }}</td><td>{{ $edicion->nombre }}</td><td>{{ $edicion->descripcion ?: '—' }}</td><td class="text-end text-nowrap"><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.ediciones.edit', ['edicion' => $edicion->id]) }}">Editar</a><form class="d-inline" method="POST" action="{{ route('admin.ediciones.destroy', ['edicion' => $edicion->id]) }}" onsubmit="return confirm('¿Eliminar esta edición?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Eliminar</button></form></td></tr>
    @empty<tr><td colspan="4" class="text-center">No hay ediciones registradas.</td></tr>@endforelse
    </tbody></table></div>{{ $ediciones->links('pagination::bootstrap-5') }}
</div></div>
@endsection
