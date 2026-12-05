<div class="d-flex flex-wrap justify-content-between gap-2 mb-2">
    <h2 class="h5 mb-0">Existencias por sucursal</h2>
    <span class="text-secondary">{{ $inventario->total() }} registros</span>
</div>

<div class="table-responsive">
    <table class="table table-hover align-middle">
        <thead>
            <tr>
                <th scope="col">Producto</th>
                <th scope="col">SKU / Código de barras</th>
                <th scope="col">Sucursal</th>
                <th scope="col" class="text-end">Stock</th>
                <th scope="col" style="width:110px">Mínimo</th>
                <th scope="col" style="min-width:220px">Ubicación</th>
                <th scope="col">Estado</th>
                <th scope="col"></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($inventario as $item)
                @php
                    $variante = $item->productoVariante;
                    $opciones = $estanterias[$item->sucursal_id] ?? collect();
                @endphp
                <tr>
                    <td class="text-break">
                        <strong>{{ $variante->producto->nombre ?? 'Producto' }}</strong>
                        @if ($variante?->nombre_variante)
                            <div class="small text-secondary">{{ $variante->nombre_variante }}</div>
                        @endif
                    </td>
                    <td class="small">
                        {{ $variante->sku ?? '—' }}
                        <div class="text-secondary">{{ $variante->codigo_barras ?? 'Sin código de barras' }}</div>
                    </td>
                    <td>{{ $item->sucursal->nombre ?? '—' }}<div class="text-secondary small">{{ $item->sucursal->tienda->nombre_tienda ?? '' }}</div></td>
                    <td class="text-end fw-bold">{{ $item->stock }}</td>
                    <td>
                        <input type="number" min="0" max="100000" name="stock_minimo" form="inv-{{ $item->id }}"
                               value="{{ old('stock_minimo', $item->stock_minimo) }}" class="form-control form-control-sm"
                               aria-label="Stock mínimo">
                    </td>
                    <td>
                        <select name="estanteria_id" form="inv-{{ $item->id }}" class="form-select form-select-sm" aria-label="Estantería">
                            <option value="">Sin ubicación</option>
                            @foreach ($opciones as $est)
                                <option value="{{ $est->id }}" @selected($item->estanteria_id === $est->id)>
                                    {{ $est->codigo }} · Pasillo {{ $est->pasillo ?? '—' }} · Estante {{ $est->estante }}{{ $est->nivel ? ' · Nivel '.$est->nivel : '' }}
                                </option>
                            @endforeach
                        </select>
                    </td>
                    <td>
                        @if ($item->stock <= 0)
                            <span class="badge text-bg-danger">Agotado</span>
                        @elseif ($item->stock <= $item->stock_minimo)
                            <span class="badge text-bg-warning">Reponer</span>
                        @else
                            <span class="badge text-bg-success">Normal</span>
                        @endif
                    </td>
                    <td>
                        <form id="inv-{{ $item->id }}" method="POST" action="{{ route('admin.inventario.update', $item) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-sm btn-primary">Guardar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center text-secondary py-4">
                        No hay existencias que coincidan. Recibe una compra de productos físicos para generar inventario.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $inventario->links('pagination::bootstrap-5') }}