@php
    $direccion = $sucursal->direccion;
    $departamentos = [
        'Atlántida', 'Choluteca', 'Colón', 'Comayagua', 'Copán', 'Cortés', 'El Paraíso',
        'Francisco Morazán', 'Gracias a Dios', 'Intibucá', 'Islas de la Bahía', 'La Paz',
        'Lempira', 'Ocotepeque', 'Olancho', 'Santa Bárbara', 'Valle', 'Yoro',
    ];
    $departamentoActual = old('departamento', $direccion->departamento ?? '');
    // Si un valor guardado no está en la lista, se conserva como opción
    if ($departamentoActual !== '' && ! in_array($departamentoActual, $departamentos, true)) {
        $departamentos[] = $departamentoActual;
    }
@endphp

<div class="alert alert-danger d-none" data-catalogo-errores role="alert"></div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="tienda_id" class="form-label">Tienda <span class="text-danger">*</span></label>
        <select id="tienda_id" name="tienda_id" class="form-select @error('tienda_id') is-invalid @enderror" required>
            <option value="">Seleccione una tienda</option>
            @foreach ($tiendas as $tienda)
                <option value="{{ $tienda->id }}" @selected(old('tienda_id', $sucursal->tienda_id) == $tienda->id)>{{ $tienda->nombre_tienda }}</option>
            @endforeach
        </select>
        @error('tienda_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="nombre" class="form-label">Nombre de la sucursal <span class="text-danger">*</span></label>
        <input type="text" id="nombre" name="nombre" class="form-control @error('nombre') is-invalid @enderror" value="{{ old('nombre', $sucursal->nombre) }}" maxlength="120" required>
        @error('nombre')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="telefono" class="form-label">Teléfono</label>
        <input type="text" id="telefono" name="telefono" class="form-control @error('telefono') is-invalid @enderror" value="{{ old('telefono', $sucursal->telefono) }}" maxlength="20">
        @error('telefono')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- El estado solo se edita en sucursales existentes: al crear, queda activa. --}}
    @if ($sucursal->exists)
        <div class="col-md-6 mb-3">
            <label for="activo" class="form-label">Estado <span class="text-danger">*</span></label>
            <select id="activo" name="activo" class="form-select @error('activo') is-invalid @enderror" required>
                <option value="1" @selected(old('activo', $sucursal->activo) == 1)>Activa</option>
                <option value="0" @selected(old('activo', $sucursal->activo) == 0)>Inactiva</option>
            </select>
            @error('activo')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    @endif
</div>

<h3 class="h6 mt-2 mb-3">Dirección de la sucursal</h3>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="departamento" class="form-label">Departamento <span class="text-danger">*</span></label>
        <select id="departamento" name="departamento" class="form-select @error('departamento') is-invalid @enderror" required>
            <option value="">Seleccione un departamento</option>
            @foreach ($departamentos as $nombreDepartamento)
                <option value="{{ $nombreDepartamento }}" @selected($departamentoActual === $nombreDepartamento)>{{ $nombreDepartamento }}</option>
            @endforeach
        </select>
        @error('departamento')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="ciudad" class="form-label">Ciudad <span class="text-danger">*</span></label>
        <input type="text" id="ciudad" name="ciudad" class="form-control @error('ciudad') is-invalid @enderror" value="{{ old('ciudad', $direccion->ciudad ?? '') }}" maxlength="100" required>
        @error('ciudad')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="colonia" class="form-label">Colonia o barrio</label>
        <input type="text" id="colonia" name="colonia" class="form-control @error('colonia') is-invalid @enderror" value="{{ old('colonia', $direccion->colonia ?? '') }}" maxlength="120">
        @error('colonia')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="calle" class="form-label">Calle y local</label>
        <input type="text" id="calle" name="calle" class="form-control @error('calle') is-invalid @enderror" value="{{ old('calle', $direccion->calle ?? '') }}" maxlength="255">
        @error('calle')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 mb-3">
        <label for="referencia" class="form-label">Referencia</label>
        <input type="text" id="referencia" name="referencia" class="form-control @error('referencia') is-invalid @enderror" value="{{ old('referencia', $direccion->referencia ?? '') }}" maxlength="255" placeholder="Ejemplo: frente a la plaza, segundo nivel">
        @error('referencia')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="d-flex flex-wrap justify-content-end gap-2 mt-4">
    <a href="{{ route('admin.sucursales.index') }}" class="btn btn-outline-light" data-catalogo-cerrar>Cancelar</a>
    <button type="submit" class="btn btn-primary">Guardar</button>
</div>