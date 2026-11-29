@extends('layouts.admin')
@section('titulo', 'Agregar edición')
@section('page-title', 'Agregar edición')
@section('contenido')
<div class="card border"><div class="card-body"><form method="POST" action="{{ route('admin.ediciones.store') }}">@csrf
    <div class="mb-3"><label class="form-label">Videojuego</label><select class="form-select" name="videojuego_id" required><option value="">Seleccionar</option>@foreach ($videojuegos as $videojuego)<option value="{{ $videojuego->id }}" @selected(old('videojuego_id') == $videojuego->id)>{{ $videojuego->nombre }}</option>@endforeach</select>@error('videojuego_id')<div class="text-danger">{{ $message }}</div>@enderror</div>
    <div class="mb-3"><label class="form-label">Nombre de edición</label><input class="form-control" name="nombre" maxlength="100" required value="{{ old('nombre') }}" placeholder="Estándar, Deluxe..."><small>La combinación videojuego y nombre debe ser única.</small>@error('nombre')<div class="text-danger">{{ $message }}</div>@enderror</div>
    <div class="mb-3"><label class="form-label">Descripción</label><textarea class="form-control" name="descripcion" rows="4">{{ old('descripcion') }}</textarea></div>
    <button class="btn btn-primary">Guardar edición</button> <a class="btn btn-outline-secondary" href="{{ route('admin.ediciones.index') }}">Cancelar</a>
</form></div></div>
@endsection
