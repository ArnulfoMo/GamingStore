@extends('layouts.admin')

@section('contenido')
<div class="container-fluid px-4">

    <h1 class="mt-4">Detalles del proveedor</h1>

    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item">
            <a href="{{ route('admin.proveedores.index') }}">Proveedores</a>
        </li>
        <li class="breadcrumb-item active">Detalles</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header">
            Información del proveedor
        </div>

        <div class="card-body">

            <p><strong>Nombre:</strong> {{ $proveedor->nombre }}</p>
            <p><strong>RTN:</strong> {{ $proveedor->rtn ?? 'No registrado' }}</p>
            <p><strong>Contacto:</strong> {{ $proveedor->contacto ?? 'No registrado' }}</p>
            <p><strong>Teléfono:</strong> {{ $proveedor->telefono ?? 'No registrado' }}</p>
            <p><strong>Correo:</strong> {{ $proveedor->correo ?? 'No registrado' }}</p>
            <p><strong>Dirección:</strong> {{ $proveedor->direccion ?? 'No registrada' }}</p>

            <p>
                <strong>Estado:</strong>
                @if($proveedor->activo)
                    <span class="badge bg-success">Activo</span>
                @else
                    <span class="badge bg-secondary">Inactivo</span>
                @endif
            </p>

            <a href="{{ route('admin.proveedores.edit', $proveedor) }}"
               class="btn btn-warning">
                Editar
            </a>

            <a href="{{ route('admin.proveedores.index') }}"
               class="btn btn-secondary">
                Volver al listado
            </a>

        </div>
    </div>
</div>
@endsection
