@extends('layouts.admin')

@section('contenido')

<div class="container-fluid px-4">

    <h1 class="mt-4">Registrar tienda</h1>

    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item">
            <a href="{{ url('/admin') }}">Inicio</a>
        </li>
        <li class="breadcrumb-item">
            <a href="{{ route('admin.tiendas.index') }}">Tiendas</a>
        </li>
        <li class="breadcrumb-item active">Registrar</li>
    </ol>

    <div class="card mb-4">

        <div class="card-header">
            <i class="fas fa-store me-1"></i>
            Información de la tienda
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

            <form action="{{ route('admin.tiendas.store') }}" method="POST">

                @csrf

                <div class="mb-3">
                    <label for="nombre_tienda" class="form-label">
                        Nombre de la tienda
                    </label>

                    <input
                        type="text"
                        name="nombre_tienda"
                        id="nombre_tienda"
                        class="form-control"
                        value="{{ old('nombre_tienda') }}"
                        maxlength="150"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label for="RTN" class="form-label">
                        RTN
                    </label>

                    <input
                        type="text"
                        name="RTN"
                        id="RTN"
                        class="form-control"
                        value="{{ old('RTN') }}"
                        maxlength="20"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label for="telefono" class="form-label">
                        Teléfono
                    </label>

                    <input
                        type="text"
                        name="telefono"
                        id="telefono"
                        class="form-control"
                        value="{{ old('telefono') }}"
                        maxlength="20"
                    >
                </div>

                <div class="mb-3">
                    <label for="correo" class="form-label">
                        Correo electrónico
                    </label>

                    <input
                        type="email"
                        name="correo"
                        id="correo"
                        class="form-control"
                        value="{{ old('correo') }}"
                        maxlength="254"
                    >
                </div>

                <div class="d-flex gap-2">

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i>
                        Guardar tienda
                    </button>

                    <a href="{{ route('admin.tiendas.index') }}"
                       class="btn btn-secondary">
                        Cancelar
                    </a>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection
