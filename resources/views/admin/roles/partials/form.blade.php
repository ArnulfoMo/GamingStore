<div class="alert alert-danger d-none" data-catalogo-errores role="alert"></div>

<div class="mb-3">
    <label for="nombre" class="form-label">Nombre <span class="text-danger">*</span></label>
    <input type="text" id="nombre" name="nombre" class="form-control @error('nombre') is-invalid @enderror" value="{{ old('nombre', $role->nombre) }}" maxlength="50" @readonly($role->esBase()) required>
    @error('nombre')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
    @if ($role->esBase())
        <p class="small text-secondary mt-2">Puedes editar la descripción. El nombre se conserva porque determina los accesos del sistema.</p>
    @endif
</div>

<div class="mb-3">
    <label for="descripcion" class="form-label">Descripción</label>
    <textarea id="descripcion" name="descripcion" class="form-control @error('descripcion') is-invalid @enderror" rows="3" maxlength="255">{{ old('descripcion', $role->descripcion) }}</textarea>
    @error('descripcion')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="d-flex flex-wrap justify-content-end gap-2 mt-4">
    <a href="{{ route('admin.roles.index') }}" class="btn btn-outline-light" data-catalogo-cerrar>Cancelar</a>
    <button type="submit" class="btn btn-primary">Guardar</button>
</div>
