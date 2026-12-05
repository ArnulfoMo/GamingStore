<div class="alert alert-danger d-none" data-catalogo-errores role="alert"></div>

<div class="row">
    <div class="col-12 mb-3">
        <label for="nombre_tienda" class="form-label">Nombre de la tienda <span class="text-danger">*</span></label>
        <input type="text" id="nombre_tienda" name="nombre_tienda" class="form-control @error('nombre_tienda') is-invalid @enderror" value="{{ old('nombre_tienda', $tienda->nombre_tienda) }}" maxlength="150" required>
        @error('nombre_tienda')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="RTN" class="form-label">RTN <span class="text-danger">*</span></label>
        <input type="text" id="RTN" name="RTN" class="form-control @error('RTN') is-invalid @enderror" value="{{ old('RTN', $tienda->RTN) }}" maxlength="20" required>
        @error('RTN')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="telefono" class="form-label">Teléfono</label>
        <input type="text" id="telefono" name="telefono" class="form-control @error('telefono') is-invalid @enderror" value="{{ old('telefono', $tienda->telefono) }}" maxlength="20">
        @error('telefono')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 mb-3">
        <label for="correo" class="form-label">Correo electrónico</label>
        <input type="email" id="correo" name="correo" class="form-control @error('correo') is-invalid @enderror" value="{{ old('correo', $tienda->correo) }}" maxlength="254">
        @error('correo')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="d-flex flex-wrap justify-content-end gap-2 mt-4">
    <a href="{{ route('admin.tiendas.index') }}" class="btn btn-outline-light" data-catalogo-cerrar>Cancelar</a>
    <button type="submit" class="btn btn-primary">Guardar</button>
</div>
