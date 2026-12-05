@extends('layouts.admin')
@section('titulo', 'Agregar videojuego')
@section('page-title', 'Agregar videojuego')
@section('contenido')
<div class="card border"><div class="card-body">
<form method="POST" action="{{ route('admin.videojuegos.store') }}" enctype="multipart/form-data">@csrf
<div class="row g-3">
<div class="col-md-6"><label class="form-label" for="nombre">Nombre</label><input id="nombre" name="nombre" maxlength="180" required class="form-control" value="{{ old('nombre') }}">@error('nombre')<div class="text-danger">{{ $message }}</div>@enderror</div>
<div class="col-md-6"><label class="form-label" for="clasificacion_esrb_id">Clasificación ESRB</label><select id="clasificacion_esrb_id" name="clasificacion_esrb_id" required class="form-select"><option value="">Seleccionar</option>@foreach($clasificaciones as $clasificacion)<option value="{{ $clasificacion->id }}" @selected(old('clasificacion_esrb_id')==$clasificacion->id)>{{ $clasificacion->codigo }} — {{ $clasificacion->nombre }}</option>@endforeach</select>@error('clasificacion_esrb_id')<div class="text-danger">{{ $message }}</div>@enderror</div>
<div class="col-12"><label class="form-label" for="descripcion">Descripción</label><textarea id="descripcion" name="descripcion" rows="3" class="form-control">{{ old('descripcion') }}</textarea></div>
<div class="col-md-6"><label class="form-label" for="portada_archivo">Portada</label><input id="portada_archivo" type="file" name="portada_archivo" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="form-control"><small class="text-secondary">JPG, JPEG, PNG o WEBP; máximo 4 MB.</small>@error('portada_archivo')<div class="text-danger">{{ $message }}</div>@enderror</div>
<div class="col-md-6"><label class="form-label" for="imagenes_archivo">Imágenes adicionales</label><input id="imagenes_archivo" type="file" name="imagenes_archivo[]" multiple accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="form-control"><small class="text-secondary">Se guardan en el campo de galería del videojuego.</small>@error('imagenes_archivo.*')<div class="text-danger">{{ $message }}</div>@enderror</div>
<div class="col-md-6"><label class="form-label" for="trailer">Enlace del tráiler</label><input id="trailer" name="trailer" type="url" class="form-control" value="{{ old('trailer') }}" placeholder="https://www.youtube.com/watch?v=..."></div>
<div class="col-md-6"><label class="form-label" for="fecha_lanzamiento">Fecha de lanzamiento</label><input id="fecha_lanzamiento" name="fecha_lanzamiento" type="date" class="form-control" value="{{ old('fecha_lanzamiento') }}"></div>
<div class="col-12"><label class="form-label" for="requisitos_tecnicos">Requisitos técnicos</label><textarea id="requisitos_tecnicos" name="requisitos_tecnicos" rows="4" class="form-control">{{ old('requisitos_tecnicos') }}</textarea></div>
<div class="col-md-4"><label class="form-label" for="es_preventa">Preventa</label><select id="es_preventa" name="es_preventa" class="form-select"><option value="0" @selected(old('es_preventa','0')=='0')>No</option><option value="1" @selected(old('es_preventa')=='1')>Sí</option></select></div>
<div class="col-md-4"><label class="form-label" for="activo">Estado</label><select id="activo" name="activo" class="form-select"><option value="1" @selected(old('activo','1')=='1')>Activo</option><option value="0" @selected(old('activo')=='0')>Inactivo</option></select></div>
<div class="col-md-4"></div>
<div class="col-md-4"><label class="form-label">Plataformas</label><select name="plataformas[]" multiple class="form-select" size="5">@foreach($plataformas as $plataforma)<option value="{{ $plataforma->id }}" @selected(in_array($plataforma->id, old('plataformas',[])))>{{ $plataforma->nombre }}</option>@endforeach</select></div>
<div class="col-md-4"><label class="form-label d-block">Géneros</label><div class="border rounded p-2" style="max-height: 180px; overflow-y: auto">@foreach($generos as $genero)<div class="form-check"><input class="form-check-input" type="checkbox" name="generos[]" id="genero-{{ $genero->id }}" value="{{ $genero->id }}" @checked(in_array($genero->id, old('generos', [])))><label class="form-check-label" for="genero-{{ $genero->id }}">{{ $genero->nombre }}</label></div>@endforeach</div><small class="text-secondary">Puedes seleccionar varios géneros.</small>@error('generos')<div class="text-danger">{{ $message }}</div>@enderror</div>
<div class="col-md-4"><label class="form-label">Desarrolladores</label><select name="desarrolladores[]" multiple class="form-select" size="5">@foreach($desarrolladores as $desarrollador)<option value="{{ $desarrollador->id }}" @selected(in_array($desarrollador->id, old('desarrolladores',[])))>{{ $desarrollador->nombre }}</option>@endforeach</select></div>
</div>
<div class="d-flex gap-2 mt-4"><button class="btn btn-primary">Guardar videojuego</button><a href="{{ route('admin.videojuegos.index') }}" class="btn btn-outline-secondary">Cancelar</a></div>
</form>
</div></div>
@endsection
