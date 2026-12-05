<div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
    <h2 class="h5 mb-0">Empleados</h2>
    <span class="text-secondary">{{ $empleados->total() }} registros</span>
</div>
<div class="table-responsive">
    <table class="table table-hover align-middle text-nowrap">
        <thead>
            <tr>
                <th scope="col">ID</th>
                <th scope="col">Identidad</th>
                <th scope="col">Nombre completo</th>
                <th scope="col">Usuario</th>
                <th scope="col">Sucursal</th>
                <th scope="col">Cargo</th>
                <th scope="col">Salario</th>
                <th scope="col">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($empleados as $empleado)
                <tr>
                    <td>{{ $empleado->id }}</td>
                    <td>{{ $empleado->identidad }}</td>
                    <td class="text-break">{{ $empleado->nombre_completo }}</td>
                    <td>{{ $empleado->user?->name ?? 'Sin usuario' }}</td>
                    <td>{{ $empleado->sucursal?->nombre ?? 'Sin sucursal' }}</td>
                    <td>{{ $empleado->cargo }}</td>
                    <td>L. {{ number_format((float) $empleado->salario, 2) }}</td>
                    <td>
                        <div class="d-flex flex-nowrap align-items-center gap-2">
                            <a href="{{ route('admin.empleados.show', $empleado) }}"
                               class="btn btn-outline-info btn-sm d-inline-flex align-items-center justify-content-center p-0"
                               style="width:34px;height:34px"
                               data-catalogo-modal data-titulo="Detalle de empleado"
                               title="Ver" aria-label="Ver empleado">
                                <i class="bi bi-eye" aria-hidden="true"></i>
                            </a>

                            <a href="{{ route('admin.empleados.edit', $empleado) }}"
                               class="btn btn-outline-warning btn-sm d-inline-flex align-items-center justify-content-center p-0"
                               style="width:34px;height:34px"
                               data-catalogo-modal data-titulo="Editar empleado"
                               title="Editar" aria-label="Editar empleado">
                                <i class="bi bi-pencil" aria-hidden="true"></i>
                            </a>

                            <form action="{{ route('admin.empleados.destroy', $empleado) }}" method="POST"
                                  class="d-flex m-0" data-catalogo-form
                                  onsubmit="return confirm('¿Estás seguro de eliminar este empleado?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="btn btn-outline-danger btn-sm d-inline-flex align-items-center justify-content-center p-0"
                                        style="width:34px;height:34px"
                                        title="Eliminar" aria-label="Eliminar empleado">
                                    <i class="bi bi-trash" aria-hidden="true"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center py-4">No hay empleados registrados.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@include('admin.partials.paginacion-catalogos', ['registros' => $empleados])