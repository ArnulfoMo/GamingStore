<div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
    <h2 class="h5 mb-0">Sucursales</h2>
    <span class="text-secondary">{{ $sucursales->count() }} registros</span>
</div>
<div class="table-responsive">
    <table class="table table-hover align-middle text-nowrap">
        <thead>
            <tr>
                <th scope="col">ID</th>
                <th scope="col">Nombre</th>
                <th scope="col">Tienda</th>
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
                    <td>{{ $sucursal->tienda->nombre_tienda ?? 'Sin tienda' }}</td>
                    <td>{{ $sucursal->telefono ?? 'No registrado' }}</td>
                    <td><span class="badge {{ $sucursal->activo ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $sucursal->activo ? 'Activa' : 'Inactiva' }}</span></td>
                    <td>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('admin.sucursales.show', $sucursal) }}" class="btn btn-outline-light btn-sm">Ver</a>
                            <a href="{{ route('admin.sucursales.edit', $sucursal) }}" class="btn btn-outline-light btn-sm">Editar</a>
                            <form action="{{ route('admin.sucursales.destroy', $sucursal) }}" method="POST" onsubmit="return confirm('¿Deseas eliminar esta sucursal?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm">Eliminar</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center py-4">No hay sucursales registradas.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
