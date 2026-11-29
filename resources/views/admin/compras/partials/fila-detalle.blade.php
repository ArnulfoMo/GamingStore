<tr class="producto-fila">
    <td>
        <select name="detalles[{{ $indice }}][producto_variante_id]" class="form-select variante" aria-label="Producto / variante" required>
            <option value="">Seleccionar variante</option>
            @foreach ($variantes as $variante)
                <option value="{{ $variante->id }}" data-precio="{{ $variante->precio }}" @selected(($fila['producto_variante_id'] ?? '') == $variante->id)>
                    {{ $variante->producto?->nombre ?? 'Producto' }} - {{ $variante->nombre_variante ?? 'Variante' }} ({{ $variante->sku }})
                </option>
            @endforeach
        </select>
    </td>
    <td>
        <input type="number" name="detalles[{{ $indice }}][cantidad]" class="form-control cantidad" aria-label="Cantidad" min="1" value="{{ $fila['cantidad'] ?? 1 }}" required>
    </td>
    <td>
        <input type="number" name="detalles[{{ $indice }}][costo_unitario]" class="form-control costo" aria-label="Costo unitario" min="0.01" step="0.01" value="{{ $fila['costo_unitario'] ?? '' }}" required>
    </td>
    <td>
        <input type="text" class="form-control subtotal-fila" aria-label="Subtotal" value="0.00" readonly>
    </td>
    <td>
        <button type="button" class="btn btn-outline-danger btn-sm eliminar" aria-label="Quitar producto">X</button>
    </td>
</tr>
