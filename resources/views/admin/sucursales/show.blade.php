@extends(request()->ajax() ? 'layouts.modal' : 'layouts.admin')

@section('titulo', 'Detalle de sucursal')
@section('page-title', 'Detalle de sucursal')

@section('contenido')
<div class="card">
    <div class="card-body">
        <dl class="row text-break">
            <dt class="col-sm-4">Nombre</dt>
            <dd class="col-sm-8">{{ $sucursal->nombre }}</dd>
            <dt class="col-sm-4">Tienda</dt>
            <dd class="col-sm-8">{{ $sucursal->tienda->nombre_tienda ?? 'Sin tienda asignada' }}</dd>
            <dt class="col-sm-4">Teléfono</dt>
            <dd class="col-sm-8">{{ $sucursal->telefono ?: 'No registrado' }}</dd>
            <dt class="col-sm-4">Departamento</dt>
            <dd class="col-sm-8">{{ $sucursal->direccion->departamento ?? 'No registrado' }}</dd>
            <dt class="col-sm-4">Ciudad</dt>
            <dd class="col-sm-8">{{ $sucursal->direccion->ciudad ?? 'No registrada' }}</dd>
            <dt class="col-sm-4">Colonia</dt>
            <dd class="col-sm-8">{{ $sucursal->direccion->colonia ?? 'No registrada' }}</dd>
            <dt class="col-sm-4">Calle</dt>
            <dd class="col-sm-8">{{ $sucursal->direccion->calle ?? 'No registrada' }}</dd>
            <dt class="col-sm-4">Referencia</dt>
            <dd class="col-sm-8">{{ $sucursal->direccion->referencia ?? 'Sin referencia' }}</dd>
            <dt class="col-sm-4">Estado</dt>
            <dd class="col-sm-8">{{ $sucursal->activo ? 'Activa' : 'Inactiva' }}</dd>
        </dl>
        <div class="d-flex flex-wrap justify-content-end gap-2">
            <a href="{{ route('admin.sucursales.index') }}" class="btn btn-outline-light" data-catalogo-cerrar>Volver</a>
            <a href="{{ route('admin.sucursales.edit', $sucursal) }}" class="btn btn-primary" data-catalogo-modal data-titulo="Editar sucursal">Editar</a>
        </div>
    </div>
</div>
@endsection