<div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
    <h2 class="h5 mb-0">Estanterías</h2>
    <span class="text-secondary">{{ $estanterias->total() }} registros</span>
</div>
<div class="table-responsive">
    <table class="table table-hover align-middle text-nowrap">
        <thead>
            <tr>
                <th scope="col">ID</th>
                <th scope="col">Sucursal</th>
                <th scope="col">Código</th>
                <th scope="col">Pasillo</th>
                <th scope="col">Estante</th>
                <th scope="col">Nivel</th>
                <th scope="col">Estado</th>
                <th scope="col">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($estanterias as $estanteria)
                <tr>
                    <td>{{ $estanteria->id }}</td>
                    <td class="text-break">{{ $estanteria->sucursal->nombre ?? 'Sin sucursal' }}</td>
                    <td>{{ $estanteria->codigo }}</td>
                    <td>{{ $estanteria->pasillo ?: 'No especificado' }}</td>
                    <td>{{ $estanteria->estante }}</td>
                    <td>{{ $estanteria->nivel ?: 'No especificado' }}</td>
                    <td><span class="badge {{ $estanteria->activo ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $estanteria->activo ? 'Activa' : 'Inactiva' }}</span></td>
                    <td>
                        <div class="d-flex flex-nowrap align-items-center gap-2">
                            <a href="{{ route('admin.estanterias.show', $estanteria) }}"
                               class="btn btn-outline-info btn-sm d-inline-flex align-items-center justify-content-center p-0"
                               style="width:34px;height:34px"
                               data-catalogo-modal data-titulo="Detalle de estantería"
                               title="Ver" aria-label="Ver estantería">
                                <i class="bi bi-eye" aria-hidden="true"></i>
                            </a>

                            <a href="{{ route('admin.estanterias.edit', $estanteria) }}"
                               class="btn btn-outline-warning btn-sm d-inline-flex align-items-center justify-content-center p-0"
                               style="width:34px;height:34px"
                               data-catalogo-modal data-titulo="Editar estantería"
                               title="Editar" aria-label="Editar estantería">
                                <i class="bi bi-pencil" aria-hidden="true"></i>
                            </a>

                            <form action="{{ route('admin.estanterias.destroy', $estanteria) }}" method="POST"
                                  class="m-0" data-catalogo-form
                                  onsubmit="return confirm('¿Eliminar esta estantería?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="btn btn-outline-danger btn-sm d-inline-flex align-items-center justify-content-center p-0"
                                        style="width:34px;height:34px"
                                        title="Eliminar" aria-label="Eliminar estantería">
                                    <i class="bi bi-trash" aria-hidden="true"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center py-4">No hay estanterías registradas.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@include('admin.partials.paginacion-catalogos', ['registros' => $estanterias])