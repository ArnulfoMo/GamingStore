<div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
    <h2 class="h5 mb-0">Sucursales</h2>
    <span class="text-secondary">{{ $sucursales->total() }} registros</span>
</div>
<div class="table-responsive">
    <table class="table table-hover align-middle text-nowrap">
        <thead>
            <tr>
                <th scope="col">ID</th>
                <th scope="col">Nombre</th>
                <th scope="col">Tienda</th>
                <th scope="col">Ciudad</th>
                <th scope="col">Teléfono</th>
                <th scope="col">Estado</th>
                <th scope="col">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($sucursales as $sucursal)
                <tr>
                    <td>{{ $sucursal->id }}</td>
                    <td class="text-break">{{ $sucursal->nombre }}</td>
                    <td class="text-break">{{ $sucursal->tienda->nombre_tienda ?? 'Sin tienda' }}</td>
                    <td>{{ $sucursal->direccion->ciudad ?? 'No registrada' }}</td>
                    <td>{{ $sucursal->telefono ?: 'No registrado' }}</td>
                    <td><span class="badge {{ $sucursal->activo ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $sucursal->activo ? 'Activa' : 'Inactiva' }}</span></td>
                    <td>
                        <div class="d-flex flex-nowrap align-items-center gap-2">
                            <a href="{{ route('admin.sucursales.show', $sucursal) }}"
                               class="btn btn-outline-info btn-sm d-inline-flex align-items-center justify-content-center p-0"
                               style="width:34px;height:34px"
                               data-catalogo-modal data-titulo="Detalle de sucursal"
                               title="Ver" aria-label="Ver sucursal">
                                <i class="bi bi-eye" aria-hidden="true"></i>
                            </a>

                            <a href="{{ route('admin.sucursales.edit', $sucursal) }}"
                               class="btn btn-outline-warning btn-sm d-inline-flex align-items-center justify-content-center p-0"
                               style="width:34px;height:34px"
                               data-catalogo-modal data-titulo="Editar sucursal"
                               title="Editar" aria-label="Editar sucursal">
                                <i class="bi bi-pencil" aria-hidden="true"></i>
                            </a>

                            <form action="{{ route('admin.sucursales.destroy', $sucursal) }}" method="POST"
                                  class="d-flex m-0" data-catalogo-form
                                  onsubmit="return confirm('¿Deseas eliminar esta sucursal?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="btn btn-outline-danger btn-sm d-inline-flex align-items-center justify-content-center p-0"
                                        style="width:34px;height:34px"
                                        title="Eliminar" aria-label="Eliminar sucursal">
                                    <i class="bi bi-trash" aria-hidden="true"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center py-4">No hay sucursales registradas.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@include('admin.partials.paginacion-catalogos', ['registros' => $sucursales])