@extends('layouts.admin')

@section('titulo', 'Editar promoción')
@section('page-title', 'Editar promoción')

@section('contenido')
<div class="card border"><div class="card-body">
    <p class="text-secondary">Actualiza los datos y las variantes asociadas a esta promoción.</p>
    <form method="POST" action="{{ route('admin.promociones.update', ['promocion' => $promocion->id]) }}">
        @csrf
        @method('PUT')
        <div class="row g-3">
            <div class="col-md-6">
                <label for="nombre" class="form-label">Nombre</label>
                <input id="nombre" name="nombre" maxlength="150" required class="form-control @error('nombre') is-invalid @enderror" value="{{ old('nombre', $promocion->nombre) }}">
                @error('nombre')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-3">
                <label for="tipo_descuento" class="form-label">Tipo de descuento</label>
                <select id="tipo_descuento" name="tipo_descuento" required class="form-select @error('tipo_descuento') is-invalid @enderror">
                    <option value="1" @selected((string) old('tipo_descuento', $promocion->tipo_descuento) === '1')>Porcentaje</option>
                    <option value="2" @selected((string) old('tipo_descuento', $promocion->tipo_descuento) === '2')>Monto fijo (L)</option>
                </select>
                @error('tipo_descuento')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-3">
                <label for="valor_descuento" class="form-label">Valor</label>
                <input id="valor_descuento" name="valor_descuento" type="number" min="0.01" step="0.01" required class="form-control @error('valor_descuento') is-invalid @enderror" value="{{ old('valor_descuento', $promocion->valor_descuento) }}">
                @error('valor_descuento')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label for="fecha_inicio" class="form-label">Fecha y hora de inicio</label>
                <input id="fecha_inicio" name="fecha_inicio" type="datetime-local" required class="form-control @error('fecha_inicio') is-invalid @enderror" value="{{ old('fecha_inicio', $promocion->fecha_inicio->format('Y-m-d\TH:i')) }}">
                @error('fecha_inicio')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label for="fecha_fin" class="form-label">Fecha y hora de finalización</label>
                <input id="fecha_fin" name="fecha_fin" type="datetime-local" required class="form-control @error('fecha_fin') is-invalid @enderror" value="{{ old('fecha_fin', $promocion->fecha_fin->format('Y-m-d\TH:i')) }}">
                @error('fecha_fin')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label for="activo" class="form-label">Estado</label>
                <select id="activo" name="activo" required class="form-select @error('activo') is-invalid @enderror">
                    <option value="1" @selected((string) old('activo', $promocion->activo) === '1')>Activa</option>
                    <option value="0" @selected((string) old('activo', $promocion->activo) === '0')>Inactiva</option>
                </select>
                @error('activo')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12">
                <label for="descripcion" class="form-label">Descripción</label>
                <textarea id="descripcion" name="descripcion" rows="3" class="form-control @error('descripcion') is-invalid @enderror">{{ old('descripcion', $promocion->descripcion) }}</textarea>
                @error('descripcion')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12">
                <label class="form-label">Variantes incluidas</label>
                @error('variantes')<div class="text-danger small mb-2">{{ $message }}</div>@enderror
                @error('variantes.*')<div class="text-danger small mb-2">{{ $message }}</div>@enderror
                @php
                    $seleccionActual = old('variantes', $seleccionadas);
                @endphp
                <div class="border rounded p-3" style="max-height: 280px; overflow-y:auto">
                    @forelse ($variantes as $variante)
                        <label class="d-flex gap-2 align-items-start py-2 border-bottom">
                            <input type="checkbox" name="variantes[]" value="{{ $variante->id }}" @checked(in_array($variante->id, $seleccionActual))>
                            <span>{{ $variante->producto ?? 'Producto' }} — {{ $variante->nombre_variante ?: 'Variante' }} <small class="text-secondary">· SKU {{ $variante->sku }} · L {{ number_format((float) $variante->precio, 2) }}</small></span>
                        </label>
                    @empty
                        <p class="text-secondary mb-0">No hay variantes activas disponibles para promocionar.</p>
                    @endforelse
                </div>
            </div>
        </div>
        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-primary" @disabled($variantes->isEmpty())>Guardar cambios</button>
            <a href="{{ route('admin.promociones.index') }}" class="btn btn-outline-secondary">Cancelar</a>
        </div>
    </form>
</div></div>
@endsection
