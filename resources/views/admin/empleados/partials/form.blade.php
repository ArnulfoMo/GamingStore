<div class="alert alert-danger d-none" data-catalogo-errores role="alert"></div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="user_id" class="form-label">Usuario <span class="text-danger">*</span></label>
        <select id="user_id" name="user_id" class="form-select @error('user_id') is-invalid @enderror" required>
            <option value="">Seleccione un usuario</option>
            @foreach ($usuarios as $usuario)
                <option value="{{ $usuario->id }}" @selected(old('user_id', $empleado->user_id) == $usuario->id)>{{ $usuario->name }} - {{ $usuario->email }}</option>
            @endforeach
        </select>
        <div class="form-text">Al guardar, este usuario recibe el rol Operador (los administradores conservan el suyo).</div>
        @error('user_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="sucursal_id" class="form-label">Sucursal <span class="text-danger">*</span></label>
        <select id="sucursal_id" name="sucursal_id" class="form-select @error('sucursal_id') is-invalid @enderror" required>
            <option value="">Seleccione una sucursal</option>
            @foreach ($sucursales as $sucursal)
                <option value="{{ $sucursal->id }}" @selected(old('sucursal_id', $empleado->sucursal_id) == $sucursal->id)>{{ $sucursal->nombre }}</option>
            @endforeach
        </select>
        @error('sucursal_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="identidad" class="form-label">Identidad <span class="text-danger">*</span></label>
        <input type="text" id="identidad" name="identidad" class="form-control @error('identidad') is-invalid @enderror" value="{{ old('identidad', $empleado->identidad) }}" maxlength="14" required>
        @error('identidad')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="cargo" class="form-label">Cargo <span class="text-danger">*</span></label>
        <input type="text" id="cargo" name="cargo" class="form-control @error('cargo') is-invalid @enderror" value="{{ old('cargo', $empleado->cargo) }}" maxlength="80" required>
        @error('cargo')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="primer_nombre" class="form-label">Primer nombre <span class="text-danger">*</span></label>
        <input type="text" id="primer_nombre" name="primer_nombre" class="form-control @error('primer_nombre') is-invalid @enderror" value="{{ old('primer_nombre', $empleado->primer_nombre) }}" maxlength="60" required>
        @error('primer_nombre')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="segundo_nombre" class="form-label">Segundo nombre</label>
        <input type="text" id="segundo_nombre" name="segundo_nombre" class="form-control @error('segundo_nombre') is-invalid @enderror" value="{{ old('segundo_nombre', $empleado->segundo_nombre) }}" maxlength="60">
        @error('segundo_nombre')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="primer_apellido" class="form-label">Primer apellido <span class="text-danger">*</span></label>
        <input type="text" id="primer_apellido" name="primer_apellido" class="form-control @error('primer_apellido') is-invalid @enderror" value="{{ old('primer_apellido', $empleado->primer_apellido) }}" maxlength="60" required>
        @error('primer_apellido')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="segund_apellido" class="form-label">Segundo apellido</label>
        <input type="text" id="segund_apellido" name="segund_apellido" class="form-control @error('segund_apellido') is-invalid @enderror" value="{{ old('segund_apellido', $empleado->segund_apellido) }}" maxlength="60">
        @error('segund_apellido')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="salario" class="form-label">Salario (L.) <span class="text-danger">*</span></label>
        <input type="number" id="salario" name="salario" class="form-control @error('salario') is-invalid @enderror" value="{{ old('salario', $empleado->salario) }}" min="0" step="0.01" required>
        @error('salario')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="d-flex flex-wrap justify-content-end gap-2 mt-4">
    <a href="{{ route('admin.empleados.index') }}" class="btn btn-outline-light" data-catalogo-cerrar>Cancelar</a>
    <button type="submit" class="btn btn-primary">Guardar</button>
</div>