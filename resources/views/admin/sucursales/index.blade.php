
@extends('layouts.admin')

@section('titulo', 'Sucursales')

@section('contenido')

<div class="container-fluid px-4">

    <h1 class="mt-4">Sucursales</h1>

    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Administración</li>
        <li class="breadcrumb-item active">Sucursales</li>
    </ol>

    <div class="card mb-4">

        <div class="card-header d-flex justify-content-between align-items-center">
            <span>
                <i class="fas fa-store me-1"></i>
                Listado de sucursales
            </span>

            <a href="{{ route('admin.sucursales.create') }}" class="btn btn-primary btn-sm">
                Nueva sucursal
            </a>
        </div>

        <div class="card-body">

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

            <div class="table-responsive">

                <table class="table table-bordered table-striped">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Tienda</th>
                            <th>Teléfono</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($sucursales as $sucursal)

                            <tr>
                                <td>{{ $sucursal->id }}</td>
                                <td>{{ $sucursal->nombre }}</td>
                                <td>{{ $sucursal->tienda->nombre_tienda ?? 'Sin tienda' }}</td>
                                <td>{{ $sucursal->telefono ?? 'No registrado' }}</td>

                                <td>
                                    @if($sucursal->activo)
                                        <span class="badge bg-success">Activa</span>
                                    @else
                                        <span class="badge bg-danger">Inactiva</span>
                                    @endif
                                </td>

                                <td>

                                    <a href="{{ route('admin.sucursales.show', $sucursal->id) }}"
                                       class="btn btn-info btn-sm">
                                        Ver
                                    </a>

                                    <a href="{{ route('admin.sucursales.edit', $sucursal->id) }}"
                                       class="btn btn-warning btn-sm">
                                        Editar
                                    </a>

                                    <form action="{{ route('admin.sucursales.destroy', $sucursal->id) }}"
                                          method="POST"
                                          class="d-inline">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-danger btn-sm"
                                                onclick="return confirm('¿Deseas eliminar esta sucursal?')">
                                            Eliminar
                                        </button>

                                    </form>

                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="text-center">
                                    No hay sucursales registradas.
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
