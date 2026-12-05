@extends('layouts.admin')
@section('titulo', 'Editar variante')
@section('page-title', 'Editar variante')
@section('contenido')
<div class="card border"><div class="card-body">
<form method="POST" action="{{ route('admin.variantes.update', $variante->id) }}">@csrf @method('PUT')
    <div class="row g-3">
        <div class="col-md-6"><label class="form-label">Producto</label><select name="producto_id" id="producto_id" required class="form-select">@foreach ($productos as $producto)<option value="{{ $producto->id }}" data-videojuego-id="{{ $producto->videojuego_id ?? '' }}" @selected(old('producto_id', $variante->producto_id) == $producto->id)>{{ $producto->nombre }}</option>@endforeach</select></div>
        <div class="col-md-6"><label class="form-label">Plataforma (opcional)</label><select name="plataforma_id" class="form-select"><option value="">No aplica</option>@foreach ($plataformas as $plataforma)<option value="{{ $plataforma->id }}" @selected(old('plataforma_id', $variante->plataforma_id) == $plataforma->id)>{{ $plataforma->nombre }}</option>@endforeach</select></div>
        <div class="col-md-6"><label class="form-label">Edición (opcional)</label><select name="edicion_id" id="edicion_id" class="form-select"><option value="">No aplica</option>@foreach ($ediciones as $edicion)<option value="{{ $edicion->id }}" data-videojuego-id="{{ $edicion->videojuego_id }}" @selected(old('edicion_id', $variante->edicion_id) == $edicion->id)>{{ $edicion->videojuego }} · {{ $edicion->nombre }}</option>@endforeach</select>@error('edicion_id')<div class="text-danger">{{ $message }}</div>@enderror</div>
        <div class="col-md-6"><label class="form-label">Nombre de variante</label><input name="nombre_variante" maxlength="150" class="form-control" value="{{ old('nombre_variante', $variante->nombre_variante) }}"></div>
        <div class="col-md-4"><label class="form-label">Formato</label><select name="formato" required class="form-select"><option value="1" @selected(old('formato', $variante->formato) == 1)>Físico</option><option value="2" @selected(old('formato', $variante->formato) == 2)>Digital / virtual</option></select></div>
        <div class="col-md-4"><label class="form-label">Precio (L)</label><input name="precio" type="number" min="0" step="0.01" required class="form-control" value="{{ old('precio', $variante->precio) }}"></div>
        <div class="col-md-4"><label class="form-label">Disponible desde</label><input name="fecha_disponibilidad" type="date" class="form-control" value="{{ old('fecha_disponibilidad', $variante->fecha_disponibilidad) }}"></div>
        <div class="col-md-6"><label class="form-label">SKU</label><input name="sku" maxlength="80" class="form-control" value="{{ old('sku', $variante->sku) }}"></div>
        <div class="col-md-6"><label class="form-label">Código de barras</label><input name="codigo_barras" maxlength="100" class="form-control" value="{{ old('codigo_barras', $variante->codigo_barras) }}"></div>
        <div class="col-12"><label class="form-label">Estado</label><select name="activo" class="form-select"><option value="1" @selected(old('activo', $variante->activo) == 1)>Activa</option><option value="0" @selected(old('activo', $variante->activo) == 0)>Inactiva</option></select></div>
    </div><div class="mt-4"><button class="btn btn-primary">Guardar cambios</button> <a class="btn btn-outline-secondary" href="{{ route('admin.variantes.index') }}">Cancelar</a></div>
</form></div></div>
@push('scripts')
<script src="{{ asset('admin-assets/js/variantes.js') }}"></script>
@endpush
@endsection
