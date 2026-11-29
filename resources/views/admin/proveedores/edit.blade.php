@extends('layouts.admin')

@section('contenido')
<div class="container-fluid px-4">

    <h1 class="mt-4">Editar proveedor</h1>

    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item">
            <a href="{{ route('admin.proveedores.index') }}">Proveedores</a>
        </li>
        <li class="breadcrumb-item active">Editar</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header">
            Modificar datos del proveedor
        </div>

        <div class="card-body">

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.proveedores.update', $proveedor) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="nombre" class="form-label">Nombre del proveedor</label>
                    <input type="text" name="nombre" id="nombre"
                           class="form-control"
                           value="{{ old('nombre', $proveedor->nombre) }}" required>
                </div>

                <div class="mb-3">
                    <label for="rtn" class="form-label">RTN</label>
                    <input type="text" name="rtn" id="rtn"
                           class="form-control"
                           value="{{ old('rtn', $proveedor->rtn) }}">
                </div>

                <div class="mb-3">
                    <label for="contacto" class="form-label">Persona de contacto</label>
                    <input type="text" name="contacto" id="contacto"
                           class="form-control"
                           value="{{ old('contacto', $proveedor->contacto) }}">
                </div>

                <div class="mb-3">
                    <label for="telefono" class="form-label">Teléfono</label>
                    <input type="text" name="telefono" id="telefono"
                           class="form-control"
                           value="{{ old('telefono', $proveedor->telefono) }}">
                </div>

                <div class="mb-3">
                    <label for="correo" class="form-label">Correo electrónico</label>
                    <input type="email" name="correo" id="correo"
                           class="form-control"
                           value="{{ old('correo', $proveedor->correo) }}">
                </div>

                <div class="mb-3">
                    <label for="direccion" class="form-label">Dirección</label>
                    <textarea name="direccion" id="direccion"
                              class="form-control" rows="3">{{ old('direccion', $proveedor->direccion) }}</textarea>
                </div>

                <div class="mb-3">
                    <label for="activo" class="form-label">Estado</label>
                    <select name="activo" id="activo" class="form-select" required>
                        <option value="1"
                            {{ old('activo', $proveedor->activo) == '1' ? 'selected' : '' }}>
                            Activo
                        </option>

                        <option value="0"
                            {{ old('activo', $proveedor->activo) == '0' ? 'selected' : '' }}>
                            Inactivo
                        </option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">
                    Actualizar proveedor
                </button>

                <a href="{{ route('admin.proveedores.index') }}"
                   class="btn btn-secondary">
                    Cancelar
                </a>
            </form>

        </div>
    </div>
</div>
@endsection
