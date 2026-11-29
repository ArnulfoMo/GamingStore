@extends('layouts.admin')

@section('titulo', 'Estanterías')

@section('contenido')

<div class="container-fluid px-4">

    <h1 class="mt-4">Estanterías</h1>

    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item">
            <a href="{{ route('admin.index') }}">Panel administrativo</a>
        </li>
        <li class="breadcrumb-item active">Estanterías</li>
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
                <i class="fas fa-warehouse me-1"></i>
                Listado de estanterías
            </div>

            <a href="{{ route('admin.estanterias.create') }}"
               class="btn btn-primary btn-sm">
                <i class="fas fa-plus me-1"></i>
                Nueva estantería
            </a>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-striped">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Sucursal</th>
                            <th>Código</th>
                            <th>Pasillo</th>
                            <th>Estante</th>
                            <th>Nivel</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($estanterias as $estanteria)

                            <tr>
                                <td>{{ $estanteria->id }}</td>

                                <td>
                                    {{ $estanteria->sucursal->nombre ?? 'Sin sucursal' }}
                                </td>

                                <td>{{ $estanteria->codigo }}</td>

                                <td>{{ $estanteria->pasillo ?? 'No especificado' }}</td>

                                <td>{{ $estanteria->estante }}</td>

                                <td>{{ $estanteria->nivel ?? 'No especificado' }}</td>

                                <td>
                                    @if($estanteria->activo)
                                        <span class="badge bg-success">Activa</span>
                                    @else
                                        <span class="badge bg-danger">Inactiva</span>
                                    @endif
                                </td>

                                <td>
                                    <a href="{{ route('admin.estanterias.edit', $estanteria) }}"
                                       class="btn btn-warning btn-sm">
                                        Editar
                                    </a>
                                    <a href="{{ route('admin.estanterias.show', $estanteria) }}"
                                    class="btn btn-info btn-sm">
                                    Ver
                                     </a>

                                    <form action="{{ route('admin.estanterias.destroy', $estanteria) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('¿Estás seguro de eliminar esta estantería?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger btn-sm">
                                            Eliminar
                                        </button>

                                    </form>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="text-center">
                                    No hay estanterías registradas.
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
