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
                    <td>{{ $proveedor->rtn ?? 'No registrado' }}</td>
                    <td>{{ $proveedor->contacto ?? 'No registrado' }}</td>
                    <td>{{ $proveedor->telefono ?? 'No registrado' }}</td>
                    <td class="text-break">{{ $proveedor->correo ?? 'No registrado' }}</td>
                    <td><span class="badge {{ $proveedor->activo ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $proveedor->activo ? 'Activo' : 'Inactivo' }}</span></td>
                    <td>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('admin.proveedores.show', $proveedor) }}" class="btn btn-outline-light btn-sm">Ver</a>
                            <a href="{{ route('admin.proveedores.edit', $proveedor) }}" class="btn btn-outline-light btn-sm">Editar</a>
                            <form action="{{ route('admin.proveedores.destroy', $proveedor) }}" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar este proveedor?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm">Eliminar</button>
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
