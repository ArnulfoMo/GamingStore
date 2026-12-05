@use('App\Models\ClaveDigital')

<div class="d-flex flex-wrap justify-content-between gap-2 mb-2">
    <h2 class="h5 mb-0">Claves registradas</h2>
    <span class="text-secondary">{{ $claves->total() }} registros · los códigos no se muestran</span>
</div>

<div class="table-responsive">
    <table class="table table-hover align-middle">
        <thead>
            <tr>
                <th scope="col">ID</th>
                <th scope="col">Producto</th>
                <th scope="col">SKU</th>
                <th scope="col">Sucursal</th>
                <th scope="col">Estado</th>
                <th scope="col">Cargada</th>
                <th scope="col">Vendida</th>
                <th scope="col">Revelada</th>
                <th scope="col"></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($claves as $clave)
                @php $estadoClave = (int) $clave->estado; @endphp
                <tr>
                    <td>#{{ $clave->id }}</td>
                    <td class="text-break">{{ $clave->productoVariante->producto->nombre ?? 'Producto' }}</td>
                    <td>{{ $clave->productoVariante->sku ?? '—' }}</td>
                    <td>{{ $clave->sucursal->nombre ?? 'Sin sucursal' }}<div class="text-secondary small">{{ $clave->sucursal->tienda->nombre_tienda ?? '' }}</div></td>
                    <td>
                        @if ($estadoClave === ClaveDigital::DISPONIBLE)
                            <span class="badge text-bg-success">Disponible</span>
                        @elseif ($estadoClave === ClaveDigital::VENDIDA)
                            <span class="badge text-bg-secondary">Vendida</span>
                        @else
                            <span class="badge text-bg-danger">Invalidada</span>
                        @endif
                    </td>
                    <td>{{ $clave->created_at?->format('d/m/Y') ?? '—' }}</td>
                    <td>{{ $clave->fecha_venta ? \Illuminate\Support\Carbon::parse($clave->fecha_venta)->format('d/m/Y') : '—' }}</td>
                    <td>{{ $clave->revelada_at ? 'Sí' : 'No' }}</td>
                    @if (auth()->user()->isAdmin())
                    <td class="text-end">
                        @if ($estadoClave === ClaveDigital::DISPONIBLE)
                            <form method="POST" action="{{ route('admin.claves-digitales.estado', $clave) }}"
                                  onsubmit="return confirm('¿Invalidar esta clave? Ya no se podrá vender.')">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Invalidar</button>
                            </form>
                        @elseif ($estadoClave === ClaveDigital::INVALIDADA)
                            <form method="POST" action="{{ route('admin.claves-digitales.estado', $clave) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-outline-success">Habilitar</button>
                            </form>
                        @endif
                    </td>
                    @endif
                </tr>
            @empty
                <tr><td colspan="9" class="text-center text-secondary py-4">No hay claves que coincidan con el filtro.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $claves->links('pagination::bootstrap-5') }}