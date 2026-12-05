@php
    // Filas de productos: lo que el usuario envió (si hubo error de validación),
    // los detalles de la compra (al editar) o una fila vacía (al crear).
    $filas = old('detalles');
    if ($filas === null) {
        $filas = $compra->exists
            ? $compra->detalles->map(fn ($detalle) => [
                'producto_variante_id' => $detalle->producto_variante_id,
                'cantidad' => $detalle->cantidad,
                'costo_unitario' => $detalle->costo_unitario,
            ])->all()
            : [['producto_variante_id' => '', 'cantidad' => 1, 'costo_unitario' => '']];
    }
    $filas = array_values($filas);

    // Al editar se deduce el tipo de ISV con que se guardó la compra
    $modoIsv = old('tasa_isv');
    if ($modoIsv === null) {
        if ($compra->exists) {
            $es15 = abs((float) $compra->impuesto - round((float) $compra->subtotal * 0.15, 2)) < 0.005;
            $modoIsv = $es15 ? '0.15' : (((float) $compra->impuesto == 0.0) ? '0' : 'manual');
        } else {
            $modoIsv = '0.15';
        }
    }
@endphp

<div class="card mb-4">
    <div class="card-header">Información de la compra</div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="proveedor_id" class="form-label">Proveedor <span class="text-danger">*</span></label>
                <select id="proveedor_id" name="proveedor_id" class="form-select @error('proveedor_id') is-invalid @enderror" required>
                    <option value="">Seleccionar proveedor</option>
                    @foreach ($proveedores as $proveedor)
                        <option value="{{ $proveedor->id }}" @selected(old('proveedor_id', $compra->proveedor_id) == $proveedor->id)>{{ $proveedor->nombre ?? $proveedor->razon_social ?? 'Proveedor '.$proveedor->id }}</option>
                    @endforeach
                </select>
                @error('proveedor_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label for="sucursal_id" class="form-label">Sucursal <span class="text-danger">*</span></label>
                <select id="sucursal_id" name="sucursal_id" class="form-select @error('sucursal_id') is-invalid @enderror" required>
                    <option value="">Seleccionar sucursal</option>
                    @foreach ($sucursales as $sucursal)
                        <option value="{{ $sucursal->id }}" @selected(old('sucursal_id', $compra->sucursal_id) == $sucursal->id)>{{ $sucursal->nombre ?? 'Sucursal '.$sucursal->id }}</option>
                    @endforeach
                </select>
                @error('sucursal_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label for="empleado_id" class="form-label">Empleado responsable</label>
                <select id="empleado_id" name="empleado_id" class="form-select @error('empleado_id') is-invalid @enderror">
                    <option value="">Sin asignar</option>
                    @foreach ($empleados as $empleado)
                        <option value="{{ $empleado->id }}" data-sucursal="{{ $empleado->sucursal_id }}" @selected(old('empleado_id', $compra->empleado_id) == $empleado->id)>{{ $empleado->nombre_completo }}</option>
                    @endforeach
                </select>
                @error('empleado_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label for="fecha" class="form-label">Fecha de compra <span class="text-danger">*</span></label>
                <input type="datetime-local" id="fecha" name="fecha" class="form-control @error('fecha') is-invalid @enderror" value="{{ old('fecha', ($compra->fecha ?? now())->format('Y-m-d\TH:i')) }}" required>
                @error('fecha')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12 mb-3">
                <label for="observaciones" class="form-label">Observaciones</label>
                <textarea id="observaciones" name="observaciones" class="form-control @error('observaciones') is-invalid @enderror" rows="3">{{ old('observaciones', $compra->observaciones) }}</textarea>
                @error('observaciones')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <span>Productos de la compra</span>
        <button type="button" id="agregarProducto" class="btn btn-primary btn-sm">Agregar producto</button>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table align-middle" id="tablaProductos">
                <thead>
                    <tr>
                        <th scope="col">Producto / Variante</th>
                        <th scope="col">Cantidad</th>
                        <th scope="col">Costo unitario (L.)</th>
                        <th scope="col">Subtotal (L.)</th>
                        <th scope="col"><span class="visually-hidden">Quitar</span></th>
                    </tr>
                </thead>
                <tbody id="productosBody">
                    @foreach ($filas as $indice => $fila)
                        @include('admin.compras.partials.fila-detalle', ['indice' => $indice, 'fila' => $fila])
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="row justify-content-end">
            <div class="col-md-4">
                <label for="subtotalGeneral" class="form-label">Subtotal</label>
                <input type="text" id="subtotalGeneral" class="form-control mb-2" value="0.00" readonly>

                <label for="tasa_isv" class="form-label">ISV</label>
                <select id="tasa_isv" name="tasa_isv" class="form-select mb-2 @error('tasa_isv') is-invalid @enderror">
                    <option value="0.15" @selected($modoIsv === '0.15')>ISV 15%</option>
                    <option value="0" @selected($modoIsv === '0')>Exento (0%)</option>
                    <option value="manual" @selected($modoIsv === 'manual')>Manual</option>
                </select>
                @error('tasa_isv')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

                <label for="impuesto" class="form-label">Impuesto (L.)</label>
                <input type="number" id="impuesto" name="impuesto" class="form-control mb-2 @error('impuesto') is-invalid @enderror" value="{{ old('impuesto', $compra->impuesto ?? 0) }}" min="0" step="0.01" @if ($modoIsv !== 'manual') readonly @endif>
                @error('impuesto')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

                <label for="totalGeneral" class="form-label">Total</label>
                <input type="text" id="totalGeneral" class="form-control fw-bold" value="0.00" readonly>
            </div>
        </div>

        <small class="text-secondary">Los totales se calculan en pantalla; el servidor los vuelve a calcular al guardar.</small>
    </div>
</div>

<div class="d-flex flex-wrap justify-content-end gap-2">
    <a href="{{ route('admin.compras.index') }}" class="btn btn-outline-light">Cancelar</a>
    <button type="submit" class="btn btn-primary">{{ $compra->exists ? 'Guardar cambios' : 'Registrar compra' }}</button>
</div>

@push('scripts')
    @include('admin.compras.partials.scripts')
@endpush