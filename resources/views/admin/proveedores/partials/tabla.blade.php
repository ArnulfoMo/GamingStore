<div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
    <h2 class="h5 mb-0">Proveedores</h2>
    <span class="text-secondary">{{ $proveedores->total() }} registros</span>
</div>
<div class="table-responsive">
    <table class="table table-hover align-middle text-nowrap">
        <thead>
            <tr>
                <th scope="col">Nombre</th>
                <th scope="col">RTN</th>
                <th scope="col">Contacto</th>
                <th scope="col">Teléfono</th>
                <th scope="col">Correo</th>
                <th scope="col">Estado</th>
                <th scope="col">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($proveedores as $proveedor)
                <tr>
                    <td class="text-break">{{ $proveedor->nombre }}</td>
                    <td>{{ $proveedor->rtn ?: 'No registrado' }}</td>
                    <td>{{ $proveedor->contacto ?: 'No registrado' }}</td>
                    <td>{{ $proveedor->telefono ?: 'No registrado' }}</td>
                    <td class="text-break">{{ $proveedor->correo ?: 'No registrado' }}</td>
                    <td><span class="badge {{ $proveedor->activo ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $proveedor->activo ? 'Activo' : 'Inactivo' }}</span></td>
                    <td>
                        <div class="d-flex flex-nowrap align-items-center gap-2">
                            <a href="{{ route('admin.proveedores.show', $proveedor) }}"
                               class="btn btn-outline-info btn-sm d-inline-flex align-items-center justify-content-center p-0"
                               style="width:34px;height:34px"
                               data-catalogo-modal data-titulo="Detalle de proveedor"
                               title="Ver" aria-label="Ver proveedor">
                                <i class="bi bi-eye" aria-hidden="true"></i>
                            </a>

                            <a href="{{ route('admin.proveedores.edit', $proveedor) }}"
                               class="btn btn-outline-warning btn-sm d-inline-flex align-items-center justify-content-center p-0"
                               style="width:34px;height:34px"
                               data-catalogo-modal data-titulo="Editar proveedor"
                               title="Editar" aria-label="Editar proveedor">
                                <i class="bi bi-pencil" aria-hidden="true"></i>
                            </a>

                            <form action="{{ route('admin.proveedores.destroy', $proveedor) }}" method="POST"
                                  class="d-flex m-0" data-catalogo-form
                                  onsubmit="return confirm('¿Estás seguro de eliminar este proveedor?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="btn btn-outline-danger btn-sm d-inline-flex align-items-center justify-content-center p-0"
                                        style="width:34px;height:34px"
                                        title="Eliminar" aria-label="Eliminar proveedor">
                                    <i class="bi bi-trash" aria-hidden="true"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center py-4">No hay proveedores registrados.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@include('admin.partials.paginacion-catalogos', ['registros' => $proveedores])
