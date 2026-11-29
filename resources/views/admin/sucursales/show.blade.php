
@extends('layouts.admin')

@section('titulo', 'Detalles de sucursal')

@section('contenido')

<div class="container-fluid px-4">

    <h1 class="mt-4">Detalles de sucursal</h1>

    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item">Administración</li>
        <li class="breadcrumb-item">
            <a href="{{ route('admin.sucursales.index') }}">Sucursales</a>
        </li>
        <li class="breadcrumb-item active">Detalles</li>
    </ol>

    <div class="card mb-4">

        <div class="card-header">
            <i class="fas fa-store me-1"></i>
            Información de la sucursal
        </div>

        <div class="card-body">

            <div class="row mb-3">
                <div class="col-md-6">
                    <strong>ID:</strong>
                    <p>{{ $sucursal->id }}</p>
                </div>

                <div class="col-md-6">
                    <strong>Nombre:</strong>
                    <p>{{ $sucursal->nombre }}</p>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <strong>Tienda:</strong>
                    <p>{{ $sucursal->tienda->nombre_tienda ?? 'Sin tienda asignada' }}</p>
                </div>

                <div class="col-md-6">
                    <strong>Dirección ID:</strong>
                    <p>{{ $sucursal->direccion_id }}</p>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <strong>Teléfono:</strong>
                    <p>{{ $sucursal->telefono ?? 'No registrado' }}</p>
                </div>

                <div class="col-md-6">
                    <strong>Estado:</strong>

                    @if($sucursal->activo)
                        <p><span class="badge bg-success">Activa</span></p>
                    @else
                        <p><span class="badge bg-danger">Inactiva</span></p>
                    @endif
                </div>
            </div>

            <hr>

            <div class="d-flex gap-2">

                <a href="{{ route('admin.sucursales.edit', $sucursal->id) }}"
                   class="btn btn-warning">
                    <i class="fas fa-edit me-1"></i>
                    Editar
                </a>

                <a href="{{ route('admin.sucursales.index') }}"
                   class="btn btn-secondary">
                    Volver al listado
                </a>

            </div>

        </div>
    </div>

</div>

@endsection
