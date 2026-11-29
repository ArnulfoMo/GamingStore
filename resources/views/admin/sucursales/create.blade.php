
@extends('layouts.admin')

@section('titulo', 'Registrar sucursal')

@section('contenido')

<div class="container-fluid px-4">

    <h1 class="mt-4">Registrar sucursal</h1>

    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item">Administración</li>
        <li class="breadcrumb-item">
            <a href="{{ route('admin.sucursales.index') }}">Sucursales</a>
        </li>
        <li class="breadcrumb-item active">Registrar</li>
    </ol>

    <div class="card mb-4">

        <div class="card-header">
            <i class="fas fa-store me-1"></i>
            Información de la sucursal
        </div>

        <div class="card-body">

            @if($errors->any())
                <div class="alert alert-danger">
                    <strong>Hay errores en el formulario:</strong>
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.sucursales.store') }}" method="POST">

                @csrf

                <div class="mb-3">
                    <label for="tienda_id" class="form-label">Tienda</label>

                    <select name="tienda_id" id="tienda_id" class="form-select" required>
                        <option value="">Seleccione una tienda</option>

                        @foreach($tiendas as $tienda)
                            <option value="{{ $tienda->id }}"
                                {{ old('tienda_id') == $tienda->id ? 'selected' : '' }}>
                                {{ $tienda->nombre_tienda }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div class="mb-3">
                    <label for="direccion_id" class="form-label">Dirección</label>

                    <select name="direccion_id" id="direccion_id" class="form-select" required>
                        <option value="">Seleccione una dirección</option>

                        @foreach($direcciones as $direccion)
                            <option value="{{ $direccion->id }}"
                                {{ old('direccion_id') == $direccion->id ? 'selected' : '' }}>
                                Dirección #{{ $direccion->id }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div class="mb-3">
                    <label for="nombre" class="form-label">Nombre de la sucursal</label>

                    <input type="text"
                           name="nombre"
                           id="nombre"
                           class="form-control"
                           value="{{ old('nombre') }}"
                           maxlength="120"
                           required>
                </div>

                <div class="mb-3">
                    <label for="telefono" class="form-label">Teléfono</label>

                    <input type="text"
                           name="telefono"
                           id="telefono"
                           class="form-control"
                           value="{{ old('telefono') }}"
                           maxlength="20">
                </div>

                <div class="d-flex gap-2">

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i>
                        Guardar sucursal
                    </button>

                    <a href="{{ route('admin.sucursales.index') }}"
                       class="btn btn-secondary">
                        Cancelar
                    </a>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection
