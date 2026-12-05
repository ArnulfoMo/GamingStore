@extends('layouts.admin')
@section('titulo', 'Editar videojuego')
@section('page-title', 'Editar videojuego')
@section('contenido')
<div class="card border"><div class="card-body">
@if(!$tieneVarianteActiva)
<div class="alert alert-warning d-flex flex-wrap align-items-center justify-content-between gap-3" role="alert">
    <div><strong>Este videojuego todavía no aparece en la tienda.</strong><br>Para publicarlo, agrega al menos una variante activa con plataforma, formato y precio.</div>
    @if($productoVinculado)<a class="btn btn-primary" href="{{ route('admin.variantes.create', ['producto_id' => $productoVinculado->id]) }}">Crear variante y precio</a>@else<span>Guarda los cambios para crear el producto asociado y después agregar su variante.</span>@endif
</div>
@endif
<form method="POST" action="{{ route('admin.videojuegos.update', $videojuego->id) }}" enctype="multipart/form-data">@csrf @method('PUT')
<div class="row g-3">
<div class="col-md-6"><label class="form-label" for="nombre">Nombre</label><input id="nombre" name="nombre" maxlength="180" required class="form-control" value="{{ old('nombre',$videojuego->nombre) }}">@error('nombre')<div class="text-danger">{{ $message }}</div>@enderror</div>
<div class="col-md-6"><label class="form-label" for="clasificacion_esrb_id">Clasificación ESRB</label><select id="clasificacion_esrb_id" name="clasificacion_esrb_id" required class="form-select">@foreach($clasificaciones as $clasificacion)<option value="{{ $clasificacion->id }}" @selected(old('clasificacion_esrb_id',$videojuego->clasificacion_esrb_id)==$clasificacion->id)>{{ $clasificacion->codigo }} — {{ $clasificacion->nombre }}</option>@endforeach</select></div>
<div class="col-12"><label class="form-label" for="descripcion">Descripción</label><textarea id="descripcion" name="descripcion" rows="3" class="form-control">{{ old('descripcion',$videojuego->descripcion) }}</textarea></div>
<div class="col-md-6"><label class="form-label" for="portada_archivo">Cambiar portada</label><input id="portada_archivo" type="file" name="portada_archivo" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="form-control"><small class="text-secondary">JPG, JPEG, PNG o WEBP; máximo 4 MB. Si no eliges otra, se conserva la actual.</small>@error('portada_archivo')<div class="text-danger">{{ $message }}</div>@enderror</div>
<div class="col-md-6"><label class="form-label" for="imagenes_archivo">Agregar imágenes a la galería</label><input id="imagenes_archivo" type="file" name="imagenes_archivo[]" multiple accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="form-control"><small class="text-secondary">Las imágenes existentes se conservan.</small></div>
@if($videojuego->portada)<div class="col-12"><img src="{{ asset($videojuego->portada) }}" alt="Portada actual" style="max-width:220px;border-radius:10px"></div>@endif
<div class="col-md-6"><label class="form-label" for="trailer">Enlace del tráiler</label><input id="trailer" name="trailer" type="url" class="form-control" value="{{ old('trailer',$videojuego->trailer) }}"></div>
<div class="col-md-6"><label class="form-label" for="fecha_lanzamiento">Fecha de lanzamiento</label><input id="fecha_lanzamiento" name="fecha_lanzamiento" type="date" class="form-control" value="{{ old('fecha_lanzamiento',$videojuego->fecha_lanzamiento) }}"></div>
<div class="col-12"><label class="form-label" for="requisitos_tecnicos">Requisitos técnicos</label><textarea id="requisitos_tecnicos" name="requisitos_tecnicos" rows="4" class="form-control">{{ old('requisitos_tecnicos',$videojuego->requisitos_tecnicos) }}</textarea></div>
<div class="col-md-4"><label class="form-label" for="es_preventa">Preventa</label><select id="es_preventa" name="es_preventa" class="form-select"><option value="0" @selected(old('es_preventa',$videojuego->es_preventa)=='0')>No</option><option value="1" @selected(old('es_preventa',$videojuego->es_preventa)=='1')>Sí</option></select></div>
<div class="col-md-4"><label class="form-label" for="activo">Estado</label><select id="activo" name="activo" class="form-select"><option value="1" @selected(old('activo',$videojuego->activo)=='1')>Activo</option><option value="0" @selected(old('activo',$videojuego->activo)=='0')>Inactivo</option></select></div>
<div class="col-md-4"></div>
<div class="col-md-4"><label class="form-label d-block">Plataformas</label><div class="border rounded p-2" style="max-height: 180px; overflow-y: auto">@foreach($plataformas as $plataforma)<div class="form-check"><input class="form-check-input" type="checkbox" name="plataformas[]" id="plataforma-{{ $plataforma->id }}" value="{{ $plataforma->id }}" @checked(in_array($plataforma->id, old('plataformas', $plataformasElegidas)))><label class="form-check-label" for="plataforma-{{ $plataforma->id }}">{{ $plataforma->nombre }}</label></div>@endforeach</div><small class="text-secondary">Puedes seleccionar varias plataformas.</small>@error('plataformas')<div class="text-danger">{{ $message }}</div>@enderror</div>
<div class="col-md-4"><label class="form-label d-block">Géneros</label><div class="border rounded p-2" style="max-height: 180px; overflow-y: auto">@foreach($generos as $genero)<div class="form-check"><input class="form-check-input" type="checkbox" name="generos[]" id="genero-{{ $genero->id }}" value="{{ $genero->id }}" @checked(in_array($genero->id, old('generos', $generosElegidos)))><label class="form-check-label" for="genero-{{ $genero->id }}">{{ $genero->nombre }}</label></div>@endforeach</div><small class="text-secondary">Puedes seleccionar varios géneros.</small>@error('generos')<div class="text-danger">{{ $message }}</div>@enderror</div>
<div class="col-md-4"><label class="form-label">Desarrolladores</label><select name="desarrolladores[]" multiple class="form-select" size="5">@foreach($desarrolladores as $desarrollador)<option value="{{ $desarrollador->id }}" @selected(in_array($desarrollador->id,old('desarrolladores',$desarrolladoresElegidos)))>{{ $desarrollador->nombre }}</option>@endforeach</select></div>
</div>
<div class="d-flex gap-2 mt-4"><button class="btn btn-primary">Guardar cambios</button><a href="{{ route('admin.videojuegos.index') }}" class="btn btn-outline-secondary">Volver al listado</a></div>
</form>
</div></div>
@endsection
