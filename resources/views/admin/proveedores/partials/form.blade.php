<div class="mb-3">
    <label for="nombre" class="form-label">Nombre del proveedor <span class="text-danger">*</span></label>
    <input type="text" id="nombre" name="nombre" class="form-control @error('nombre') is-invalid @enderror" value="{{ old('nombre', $proveedor->nombre) }}" required>
    @error('nombre')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="rtn" class="form-label">RTN</label>
    <input type="text" id="rtn" name="rtn" class="form-control @error('rtn') is-invalid @enderror" value="{{ old('rtn', $proveedor->rtn) }}">
    @error('rtn')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="contacto" class="form-label">Persona de contacto</label>
    <input type="text" id="contacto" name="contacto" class="form-control @error('contacto') is-invalid @enderror" value="{{ old('contacto', $proveedor->contacto) }}">
    @error('contacto')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="telefono" class="form-label">Teléfono</label>
    <input type="text" id="telefono" name="telefono" class="form-control @error('telefono') is-invalid @enderror" value="{{ old('telefono', $proveedor->telefono) }}">
    @error('telefono')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="correo" class="form-label">Correo electrónico</label>
    <input type="email" id="correo" name="correo" class="form-control @error('correo') is-invalid @enderror" value="{{ old('correo', $proveedor->correo) }}">
    @error('correo')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="direccion" class="form-label">Dirección</label>
    <textarea id="direccion" name="direccion" class="form-control @error('direccion') is-invalid @enderror" rows="3">{{ old('direccion', $proveedor->direccion) }}</textarea>
    @error('direccion')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="activo" class="form-label">Estado <span class="text-danger">*</span></label>
    <select id="activo" name="activo" class="form-select @error('activo') is-invalid @enderror" required>
        <option value="1" @selected(old('activo', $proveedor->activo ?? 1) == 1)>Activo</option>
        <option value="0" @selected(old('activo', $proveedor->activo ?? 1) == 0)>Inactivo</option>
    </select>
    @error('activo')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="d-flex flex-wrap justify-content-end gap-2 mt-4">
    <a href="{{ route('admin.proveedores.index') }}" class="btn btn-outline-light">Cancelar</a>
    <button type="submit" class="btn btn-primary">Guardar</button>
</div>
