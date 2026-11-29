@extends('layouts.admin')

@section('contenido')
<div class="container-fluid px-4">

    <h1 class="mt-4">Proveedores</h1>

    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item">
            <a href="{{ url('/admin') }}">Inicio</a>
        </li>
        <li class="breadcrumb-item active">Proveedores</li>
    </ol>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>
                <i class="fas fa-truck me-1"></i>
                Listado de proveedores
            </span>

            <a href="{{ route('admin.proveedores.create') }}"
               class="btn btn-primary btn-sm">
                Registrar proveedor
            </a>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>RTN</th>
                            <th>Contacto</th>
                            <th>Teléfono</th>
                            <th>Correo</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($proveedores as $proveedor)
                            <tr>
                                <td>{{ $proveedor->nombre }}</td>
                                <td>{{ $proveedor->rtn ?? 'No registrado' }}</td>
                                <td>{{ $proveedor->contacto ?? 'No registrado' }}</td>
                                <td>{{ $proveedor->telefono ?? 'No registrado' }}</td>
                                <td>{{ $proveedor->correo ?? 'No registrado' }}</td>

                                <td>
                                    @if($proveedor->activo)
                                        <span class="badge bg-success">Activo</span>
                                    @else
                                        <span class="badge bg-secondary">Inactivo</span>
                                    @endif
                                </td>

                                <td>
                                    <a href="{{ route('admin.proveedores.show', $proveedor) }}"
                                       class="btn btn-info btn-sm">
                                        Ver
                                    </a>

                                    <a href="{{ route('admin.proveedores.edit', $proveedor) }}"
                                       class="btn btn-warning btn-sm">
                                        Editar
                                    </a>

                                    <form action="{{ route('admin.proveedores.destroy', $proveedor) }}"
                                          method="POST"
                                          class="d-inline">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-danger btn-sm"
                                                onclick="return confirm('¿Estás seguro de eliminar este proveedor?')">
                                            Eliminar
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">
                                    No hay proveedores registrados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $proveedores->links() }}
        </div>
    </div>
</div>
@endsection
