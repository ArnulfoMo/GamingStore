<div class="alert alert-danger d-none" data-catalogo-errores role="alert"></div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="sucursal_id" class="form-label">Sucursal <span class="text-danger">*</span></label>
        <select id="sucursal_id" name="sucursal_id" class="form-select @error('sucursal_id') is-invalid @enderror" required>
            <option value="">Seleccione una sucursal</option>
            @foreach ($sucursales as $sucursal)
                <option value="{{ $sucursal->id }}" @selected(old('sucursal_id', $estanteria->sucursal_id) == $sucursal->id)>{{ $sucursal->nombre }}</option>
            @endforeach
        </select>
        @error('sucursal_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="codigo" class="form-label">Código <span class="text-danger">*</span></label>
        <input type="text" id="codigo" name="codigo" class="form-control @error('codigo') is-invalid @enderror" value="{{ old('codigo', $estanteria->codigo) }}" maxlength="40" placeholder="Ejemplo: EST-001" required>
        @error('codigo')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4 mb-3">
        <label for="pasillo" class="form-label">Pasillo</label>
        <input type="text" id="pasillo" name="pasillo" class="form-control @error('pasillo') is-invalid @enderror" value="{{ old('pasillo', $estanteria->pasillo) }}" maxlength="40" placeholder="Ejemplo: A">
        @error('pasillo')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4 mb-3">
        <label for="estante" class="form-label">Estante <span class="text-danger">*</span></label>
        <input type="text" id="estante" name="estante" class="form-control @error('estante') is-invalid @enderror" value="{{ old('estante', $estanteria->estante) }}" maxlength="40" placeholder="Ejemplo: E-01" required>
        @error('estante')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4 mb-3">
        <label for="nivel" class="form-label">Nivel</label>
        <input type="text" id="nivel" name="nivel" class="form-control @error('nivel') is-invalid @enderror" value="{{ old('nivel', $estanteria->nivel) }}" maxlength="40" placeholder="Ejemplo: 1">
        @error('nivel')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 mb-3">
        <label for="descripcion" class="form-label">Descripción</label>
        <textarea id="descripcion" name="descripcion" class="form-control @error('descripcion') is-invalid @enderror" rows="3" maxlength="255">{{ old('descripcion', $estanteria->descripcion) }}</textarea>
        @error('descripcion')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    @if ($estanteria->exists)
        <div class="col-md-6 mb-3">
            <label for="activo" class="form-label">Estado <span class="text-danger">*</span></label>
            <select id="activo" name="activo" class="form-select @error('activo') is-invalid @enderror" required>
                <option value="1" @selected(old('activo', $estanteria->activo) == 1)>Activa</option>
                <option value="0" @selected(old('activo', $estanteria->activo) == 0)>Inactiva</option>
            </select>
            @error('activo')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    @endif
</div>

<div class="d-flex flex-wrap justify-content-end gap-2 mt-4">
    <a href="{{ route('admin.estanterias.index') }}" class="btn btn-outline-light" data-catalogo-cerrar>Cancelar</a>
    <button type="submit" class="btn btn-primary">Guardar</button>
</div>