@extends('layouts.admin')

@section('titulo', 'Registrar estantería')

@section('contenido')

<div class="container-fluid px-4">

    <h1 class="mt-4">Registrar estantería</h1>

    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item">
            <a href="{{ route('admin.index') }}">Panel administrativo</a>
        </li>
        <li class="breadcrumb-item">
            <a href="{{ route('admin.estanterias.index') }}">Estanterías</a>
        </li>
        <li class="breadcrumb-item active">Registrar</li>
    </ol>

    <div class="card mb-4">

        <div class="card-header">
            <i class="fas fa-plus me-1"></i>
            Datos de la estantería
        </div>

        <div class="card-body">

            <form action="{{ route('admin.estanterias.store') }}" method="POST">

                @csrf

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
                                    {{ old('sucursal_id') == $sucursal->id ? 'selected' : '' }}>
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
                               value="{{ old('codigo') }}"
                               placeholder="Ejemplo: EST-001">

                        @error('codigo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="pasillo" class="form-label">Pasillo</label>

                        <input type="text" name="pasillo" id="pasillo"
                               class="form-control @error('pasillo') is-invalid @enderror"
                               value="{{ old('pasillo') }}"
                               placeholder="Ejemplo: A">

                        @error('pasillo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="estante" class="form-label">Estante</label>

                        <input type="text" name="estante" id="estante"
                               class="form-control @error('estante') is-invalid @enderror"
                               value="{{ old('estante') }}"
                               placeholder="Ejemplo: E-01">

                        @error('estante')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="nivel" class="form-label">Nivel</label>

                        <input type="text" name="nivel" id="nivel"
                               class="form-control @error('nivel') is-invalid @enderror"
                               value="{{ old('nivel') }}"
                               placeholder="Ejemplo: 1">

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
                                  rows="3"
                                  placeholder="Descripción adicional de la estantería">{{ old('descripcion') }}</textarea>

                        @error('descripcion')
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
                        Guardar estantería
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection
