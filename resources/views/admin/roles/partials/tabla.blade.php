<div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
    <h2 class="h5 mb-0">Roles registrados</h2>
    <span class="text-secondary">{{ $roles->total() }} registros</span>
</div>
<div class="table-responsive">
    <table class="table table-hover align-middle text-nowrap">
        <thead>
            <tr>
                <th scope="col">ID</th>
                <th scope="col">Nombre</th>
                <th scope="col">Descripción</th>
                <th scope="col">Usuarios asignados</th>
                <th scope="col">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($roles as $role)
                <tr>
                    <td>{{ $role->id }}</td>
                    <td>{{ ucfirst($role->nombre) }} @if ($role->esBase())<span class="badge text-bg-secondary">Base</span>@endif</td>
                    <td class="text-wrap">{{ $role->descripcion ?: 'Sin descripción' }}</td>
                    <td>{{ $role->users_count }}</td>
                    <td>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('admin.roles.show', $role) }}" class="btn btn-outline-light btn-sm" data-catalogo-modal data-titulo="Detalle de rol">Ver</a>
                            <a href="{{ route('admin.roles.edit', $role) }}" class="btn btn-outline-light btn-sm" data-catalogo-modal data-titulo="Editar rol">Editar</a>
                            @if ($role->esBase() || $role->users_count > 0)
                                <button type="button" class="btn btn-outline-danger btn-sm" disabled title="{{ $role->esBase() ? 'Los roles base se conservan para el funcionamiento del sistema.' : 'Este rol está asignado a usuarios.' }}">Eliminar</button>
                            @else
                                <form action="{{ route('admin.roles.destroy', $role) }}" method="POST" data-catalogo-form onsubmit="return confirm('¿Eliminar este rol?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Eliminar</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center py-4">No hay roles registrados.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@include('admin.partials.paginacion-catalogos', ['registros' => $roles])
