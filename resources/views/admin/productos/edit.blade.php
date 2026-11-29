@extends('layouts.admin')

@section('titulo', 'Editar producto')
@section('page-title', 'Editar producto')

@section('contenido')
<div class="card border"><div class="card-body">
    <p class="text-secondary">Editando: <strong>{{ $producto->nombre }}</strong></p>
    <form method="POST" action="{{ route('admin.productos.update', $producto->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row g-3">
            <div class="col-md-6">
                <label for="nombre" class="form-label">Nombre</label>
                <input id="nombre" name="nombre" maxlength="180" required class="form-control @error('nombre') is-invalid @enderror" value="{{ old('nombre', $producto->nombre) }}">
                @error('nombre')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label for="categoria_id" class="form-label">Categoría</label>
                <select id="categoria_id" name="categoria_id" required class="form-select @error('categoria_id') is-invalid @enderror">
                    <option value="">Seleccionar categoría</option>
                    @foreach ($categorias as $categoria)
                        <option value="{{ $categoria->id }}" @selected((string) old('categoria_id', $producto->categoria_id) === (string) $categoria->id)>{{ $categoria->nombre }}</option>
                    @endforeach
                </select>
                @error('categoria_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label for="imagen" class="form-label">Cambiar imagen del producto</label>
                @if ($producto->imagen)
                    <div class="mb-2"><img src="{{ asset(ltrim($producto->imagen, '/')) }}" alt="Imagen actual de {{ $producto->nombre }}" style="max-width:180px;max-height:120px;object-fit:contain"></div>
                @endif
                <input id="imagen" name="imagen" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="form-control @error('imagen') is-invalid @enderror">
                @error('imagen')<div class="invalid-feedback">{{ $message }}</div>@enderror
                <div class="form-text">JPG, JPEG, PNG o WEBP; máximo 4 MB. Si lo dejas vacío, se conserva la imagen.</div>
            </div>
            <div class="col-md-4">
                <label for="sku" class="form-label">SKU</label>
                <input id="sku" name="sku" maxlength="80" required class="form-control @error('sku') is-invalid @enderror" value="{{ old('sku', $variante->sku ?? '') }}">
                @error('sku')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label for="codigo_barras" class="form-label">Código de barras (opcional)</label>
                <input id="codigo_barras" name="codigo_barras" maxlength="100" class="form-control @error('codigo_barras') is-invalid @enderror" value="{{ old('codigo_barras', $variante->codigo_barras ?? '') }}">
                @error('codigo_barras')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label for="precio" class="form-label">Precio (L)</label>
                <input id="precio" name="precio" type="number" min="0" step="0.01" required class="form-control @error('precio') is-invalid @enderror" value="{{ old('precio', $variante->precio ?? '') }}">
                @error('precio')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12"><small class="text-secondary">Este formulario administra una sola variante en formato físico.</small></div>
            <div class="col-md-6">
                <label for="activo" class="form-label">Estado</label>
                <select id="activo" name="activo" required class="form-select @error('activo') is-invalid @enderror">
                    <option value="1" @selected((string) old('activo', $producto->activo) === '1')>Activo</option>
                    <option value="0" @selected((string) old('activo', $producto->activo) === '0')>Inactivo</option>
                </select>
            </div>
            <div class="col-12">
                <label for="descripcion" class="form-label">Descripción</label>
                <textarea id="descripcion" name="descripcion" rows="4" class="form-control @error('descripcion') is-invalid @enderror">{{ old('descripcion', $producto->descripcion) }}</textarea>
                @error('descripcion')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-primary">Guardar cambios</button>
            <a href="{{ route('admin.productos.index') }}" class="btn btn-outline-secondary">Cancelar</a>
        </div>
    </form>
</div></div>
@endsection
