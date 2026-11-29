
@extends('layouts.admin')

@section('titulo', 'Editar estantería')

@section('contenido')

<div class="container-fluid px-4">

    <h1 class="mt-4">Editar estantería</h1>

    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item">
            <a href="{{ route('admin.index') }}">Panel administrativo</a>
        </li>
        <li class="breadcrumb-item">
            <a href="{{ route('admin.estanterias.index') }}">Estanterías</a>
        </li>
        <li class="breadcrumb-item active">Editar</li>
    </ol>

    <div class="card mb-4">

        <div class="card-header">
            <i class="fas fa-edit me-1"></i>
            Modificar datos de la estantería
        </div>

        <div class="card-body">

            <form action="{{ route('admin.estanterias.update', $estanteria) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label for="sucursal_id" class="form-label">
                            Sucursal
                        </label>

                        <select name="sucursal_id" id="sucursal_id"
                                class="form-select @error('sucursal_id') is-invalid @enderror">

                            <option value="">Seleccione una sucursal</option>

                            @foreach($sucursales as $sucursal)
                                <option value="{{ $sucursal->id }}"
                                    {{ old('sucursal_id', $estanteria->sucursal_id) == $sucursal->id ? 'selected' : '' }}>
                                    {{ $sucursal->nombre }}
                                </option>
                            @endforeach

                        </select>

                        @error('sucursal_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="codigo" class="form-label">Código</label>

                        <input type="text" name="codigo" id="codigo"
                               class="form-control @error('codigo') is-invalid @enderror"
                               value="{{ old('codigo', $estanteria->codigo) }}">

                        @error('codigo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="pasillo" class="form-label">Pasillo</label>

                        <input type="text" name="pasillo" id="pasillo"
                               class="form-control @error('pasillo') is-invalid @enderror"
                               value="{{ old('pasillo', $estanteria->pasillo) }}">

                        @error('pasillo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="estante" class="form-label">Estante</label>

                        <input type="text" name="estante" id="estante"
                               class="form-control @error('estante') is-invalid @enderror"
                               value="{{ old('estante', $estanteria->estante) }}">

                        @error('estante')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="nivel" class="form-label">Nivel</label>

                        <input type="text" name="nivel" id="nivel"
                               class="form-control @error('nivel') is-invalid @enderror"
                               value="{{ old('nivel', $estanteria->nivel) }}">

                        @error('nivel')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-12 mb-3">
                        <label for="descripcion" class="form-label">
                            Descripción
                        </label>

                        <textarea name="descripcion" id="descripcion"
                                  class="form-control @error('descripcion') is-invalid @enderror"
                                  rows="3">{{ old('descripcion', $estanteria->descripcion) }}</textarea>

                        @error('descripcion')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="activo" class="form-label">Estado</label>

                        <select name="activo" id="activo"
                                class="form-select @error('activo') is-invalid @enderror">

                            <option value="1"
                                {{ old('activo', $estanteria->activo) == '1' ? 'selected' : '' }}>
                                Activa
                            </option>

                            <option value="0"
                                {{ old('activo', $estanteria->activo) == '0' ? 'selected' : '' }}>
                                Inactiva
                            </option>

                        </select>

                        @error('activo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <div class="d-flex justify-content-end gap-2">

                    <a href="{{ route('admin.estanterias.index') }}"
                       class="btn btn-secondary">
                        Cancelar
                    </a>

                    <button type="submit" class="btn btn-primary">
                        Actualizar estantería
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection
