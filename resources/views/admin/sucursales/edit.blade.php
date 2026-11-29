
@extends('layouts.admin')

@section('titulo', 'Editar sucursal')

@section('contenido')

<div class="container-fluid px-4">

    <h1 class="mt-4">Editar sucursal</h1>

    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item">Administración</li>
        <li class="breadcrumb-item">
            <a href="{{ route('admin.sucursales.index') }}">Sucursales</a>
        </li>
        <li class="breadcrumb-item active">Editar</li>
    </ol>

    <div class="card mb-4">

        <div class="card-header">
            <i class="fas fa-edit me-1"></i>
            Modificar información de la sucursal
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

            <form action="{{ route('admin.sucursales.update', $sucursal->id) }}" method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="tienda_id" class="form-label">Tienda</label>

                    <select name="tienda_id" id="tienda_id" class="form-select" required>

                        <option value="">Seleccione una tienda</option>

                        @foreach($tiendas as $tienda)
                            <option value="{{ $tienda->id }}"
                                {{ old('tienda_id', $sucursal->tienda_id) == $tienda->id ? 'selected' : '' }}>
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
                                {{ old('direccion_id', $sucursal->direccion_id) == $direccion->id ? 'selected' : '' }}>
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
                           value="{{ old('nombre', $sucursal->nombre) }}"
                           maxlength="120"
                           required>
                </div>

                <div class="mb-3">
                    <label for="telefono" class="form-label">Teléfono</label>

                    <input type="text"
                           name="telefono"
                           id="telefono"
                           class="form-control"
                           value="{{ old('telefono', $sucursal->telefono) }}"
                           maxlength="20">
                </div>

                <div class="mb-3">
                    <label for="activo" class="form-label">Estado</label>

                    <select name="activo" id="activo" class="form-select" required>
                        <option value="1"
                            {{ old('activo', $sucursal->activo) == 1 ? 'selected' : '' }}>
                            Activa
                        </option>

                        <option value="0"
                            {{ old('activo', $sucursal->activo) == 0 ? 'selected' : '' }}>
                            Inactiva
                        </option>
                    </select>
                </div>

                <div class="d-flex gap-2">

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i>
                        Actualizar sucursal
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
