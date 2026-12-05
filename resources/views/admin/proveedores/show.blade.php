@extends(request()->ajax() ? 'layouts.modal' : 'layouts.admin')

@section('titulo', 'Detalle de proveedor')
@section('page-title', 'Detalle de proveedor')

@section('contenido')
<div class="card">
    <div class="card-body">
        <dl class="row text-break">
            <dt class="col-sm-4">Nombre</dt>
            <dd class="col-sm-8">{{ $proveedor->nombre }}</dd>
            <dt class="col-sm-4">RTN</dt>
            <dd class="col-sm-8">{{ $proveedor->rtn ?: 'No registrado' }}</dd>
            <dt class="col-sm-4">Contacto</dt>
            <dd class="col-sm-8">{{ $proveedor->contacto ?: 'No registrado' }}</dd>
            <dt class="col-sm-4">Teléfono</dt>
            <dd class="col-sm-8">{{ $proveedor->telefono ?: 'No registrado' }}</dd>
            <dt class="col-sm-4">Correo</dt>
            <dd class="col-sm-8">{{ $proveedor->correo ?: 'No registrado' }}</dd>
            <dt class="col-sm-4">Dirección</dt>
            <dd class="col-sm-8">{{ $proveedor->direccion ?: 'No registrada' }}</dd>
            <dt class="col-sm-4">Estado</dt>
            <dd class="col-sm-8">{{ $proveedor->activo ? 'Activo' : 'Inactivo' }}</dd>
        </dl>
        <div class="d-flex flex-wrap justify-content-end gap-2">
            <a href="{{ route('admin.proveedores.index') }}" class="btn btn-outline-light" data-catalogo-cerrar>Volver</a>
            <a href="{{ route('admin.proveedores.edit', $proveedor) }}" class="btn btn-primary" data-catalogo-modal data-titulo="Editar proveedor">Editar</a>
        </div>
    </div>
</div>
@endsection