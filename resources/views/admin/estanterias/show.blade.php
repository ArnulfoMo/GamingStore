
@extends('layouts.admin')

@section('titulo', 'Detalles de estantería')

@section('contenido')

<div class="container-fluid px-4">

    <h1 class="mt-4">Detalles de estantería</h1>

    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item">
            <a href="{{ route('admin.index') }}">Panel administrativo</a>
        </li>
        <li class="breadcrumb-item">
            <a href="{{ route('admin.estanterias.index') }}">Estanterías</a>
        </li>
        <li class="breadcrumb-item active">Detalles</li>
    </ol>

    <div class="card mb-4">

        <div class="card-header">
            <i class="fas fa-warehouse me-1"></i>
            Información de la estantería
        </div>

        <div class="card-body">

            <div class="row">

                <div class="col-md-6 mb-3">
                    <strong>Código:</strong>
                    <p>{{ $estanteria->codigo }}</p>
                </div>

                <div class="col-md-6 mb-3">
                    <strong>Sucursal:</strong>
                    <p>{{ $estanteria->sucursal->nombre ?? 'Sin sucursal' }}</p>
                </div>

                <div class="col-md-4 mb-3">
                    <strong>Pasillo:</strong>
                    <p>{{ $estanteria->pasillo ?? 'No especificado' }}</p>
                </div>

                <div class="col-md-4 mb-3">
                    <strong>Estante:</strong>
                    <p>{{ $estanteria->estante }}</p>
                </div>

                <div class="col-md-4 mb-3">
                    <strong>Nivel:</strong>
                    <p>{{ $estanteria->nivel ?? 'No especificado' }}</p>
                </div>

                <div class="col-md-12 mb-3">
                    <strong>Descripción:</strong>
                    <p>{{ $estanteria->descripcion ?? 'Sin descripción' }}</p>
                </div>

                <div class="col-md-6 mb-3">
                    <strong>Estado:</strong>

                    @if($estanteria->activo)
                        <span class="badge bg-success">Activa</span>
                    @else
                        <span class="badge bg-danger">Inactiva</span>
                    @endif

                </div>

            </div>

            <div class="d-flex justify-content-end gap-2">

                <a href="{{ route('admin.estanterias.index') }}"
                   class="btn btn-secondary">
                    Volver
                </a>

                <a href="{{ route('admin.estanterias.edit', $estanteria) }}"
                   class="btn btn-warning">
                    Editar estantería
                </a>

            </div>

        </div>
    </div>

</div>

@endsection
