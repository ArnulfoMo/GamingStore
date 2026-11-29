<div class="mb-3">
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

<div class="mb-3">
    <label for="direccion_id" class="form-label">Dirección <span class="text-danger">*</span></label>
    <select id="direccion_id" name="direccion_id" class="form-select @error('direccion_id') is-invalid @enderror" required>
        <option value="">Seleccione una dirección</option>
        @foreach ($direcciones as $direccion)
            <option value="{{ $direccion->id }}" @selected(old('direccion_id', $sucursal->direccion_id) == $direccion->id)>Dirección #{{ $direccion->id }}</option>
        @endforeach
    </select>
    @error('direccion_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="nombre" class="form-label">Nombre de la sucursal <span class="text-danger">*</span></label>
    <input type="text" id="nombre" name="nombre" class="form-control @error('nombre') is-invalid @enderror" value="{{ old('nombre', $sucursal->nombre) }}" maxlength="120" required>
    @error('nombre')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="telefono" class="form-label">Teléfono</label>
    <input type="text" id="telefono" name="telefono" class="form-control @error('telefono') is-invalid @enderror" value="{{ old('telefono', $sucursal->telefono) }}" maxlength="20">
    @error('telefono')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

{{-- El estado solo se edita en sucursales existentes: al crear, el controlador la deja activa. --}}
@if ($sucursal->exists)
    <div class="mb-3">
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

<div class="d-flex flex-wrap justify-content-end gap-2 mt-4">
    <a href="{{ route('admin.sucursales.index') }}" class="btn btn-outline-light">Cancelar</a>
    <button type="submit" class="btn btn-primary">Guardar</button>
</div>
