<div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
    <h2 class="h5 mb-0">Tiendas</h2>
    <span class="text-secondary">{{ $tiendas->count() }} registros</span>
</div>
<div class="table-responsive">
    <table class="table table-hover align-middle text-nowrap">
        <thead>
            <tr>
                <th scope="col">ID</th>
                <th scope="col">Nombre</th>
                <th scope="col">RTN</th>
                <th scope="col">Teléfono</th>
                <th scope="col">Correo</th>
                <th scope="col">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($tiendas as $tienda)
                <tr>
                    <td>{{ $tienda->id }}</td>
                    <td class="text-break">{{ $tienda->nombre_tienda }}</td>
                    <td>{{ $tienda->RTN }}</td>
                    <td>{{ $tienda->telefono ?? 'No registrado' }}</td>
                    <td class="text-break">{{ $tienda->correo ?? 'No registrado' }}</td>
                    <td>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('admin.tiendas.show', $tienda) }}" class="btn btn-outline-light btn-sm">Ver</a>
                            <a href="{{ route('admin.tiendas.edit', $tienda) }}" class="btn btn-outline-light btn-sm">Editar</a>
                            <form action="{{ route('admin.tiendas.destroy', $tienda) }}" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar esta tienda?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm">Eliminar</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center py-4">No hay tiendas registradas.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
