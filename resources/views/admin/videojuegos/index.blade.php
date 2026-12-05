@extends('layouts.admin')
@section('titulo', 'Videojuegos')
@section('page-title', 'Videojuegos')
@section('page-actions')
<a href="{{ route('admin.videojuegos.create') }}" class="btn btn-primary">Agregar videojuego</a>
@endsection
@section('contenido')
<div class="card border"><div class="card-body">
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@include('admin.partials.filtro-busqueda', ['accion' => route('admin.videojuegos.index'), 'placeholder' => 'Nombre o alias de videojuego'])
<div class="table-responsive"><table class="table align-middle"><thead><tr><th>Videojuego</th><th>Estreno</th><th>Estado</th><th></th></tr></thead><tbody>
@forelse($videojuegos as $videojuego)
<tr><td class="fw-semibold">{{ $videojuego->nombre }}</td><td>{{ $videojuego->fecha_lanzamiento ?: '—' }}</td><td>{{ $videojuego->activo ? 'Activo' : 'Inactivo' }}</td><td class="text-end text-nowrap"><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.videojuegos.edit',$videojuego->id) }}">Editar</a>@if($videojuego->activo)<form class="d-inline" method="POST" action="{{ route('admin.videojuegos.destroy',$videojuego->id) }}" onsubmit="return confirm('¿Desactivar este videojuego?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Desactivar</button></form>@else<form class="d-inline" method="POST" action="{{ route('admin.videojuegos.estado', $videojuego->id) }}">@csrf @method('PATCH')<button class="btn btn-sm btn-outline-success">Activar</button></form>@endif</td></tr>
@empty
<tr><td colspan="4" class="text-center py-4">Todavía no hay videojuegos. Puedes agregarlos con el botón superior.</td></tr>
@endforelse
</tbody></table></div>{{ $videojuegos->links('pagination::bootstrap-5') }}
</div></div>
@endsection
