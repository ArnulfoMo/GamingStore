@extends('layouts.admin')

@section('contenido')

<div class="container-fluid px-4">

    <h1 class="mt-4">Tiendas</h1>

    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item">
            <a href="{{ url('/admin') }}">Inicio</a>
        </li>
        <li class="breadcrumb-item active">Tiendas</li>
    </ol>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="card mb-4">

        <div class="card-header d-flex justify-content-between align-items-center">

            <div>
                <i class="fas fa-store me-1"></i>
                Listado de tiendas
            </div>

            <a href="{{ route('admin.tiendas.create') }}"
               class="btn btn-primary btn-sm">
                <i class="fas fa-plus me-1"></i>
                Registrar tienda
            </a>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-striped">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>RTN</th>
                            <th>Teléfono</th>
                            <th>Correo</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($tiendas as $tienda)

                            <tr>
                                <td>{{ $tienda->id }}</td>
                                <td>{{ $tienda->nombre_tienda }}</td>
                                <td>{{ $tienda->RTN }}</td>
                                <td>{{ $tienda->telefono ?? 'No registrado' }}</td>
                                <td>{{ $tienda->correo ?? 'No registrado' }}</td>

                                <td>

                                    <a href="{{ route('admin.tiendas.edit', $tienda->id) }}"
                                       class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i>
                                        Editar
                                    </a>

                                    <form action="{{ route('admin.tiendas.destroy', $tienda->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('¿Estás seguro de eliminar esta tienda?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-danger btn-sm">
                                            <i class="fas fa-trash"></i>
                                            Eliminar
                                        </button>

                                    </form>

                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="text-center">
                                    No hay tiendas registradas.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>
    </div>

</div>

@endsection
