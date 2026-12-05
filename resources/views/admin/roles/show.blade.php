@extends(request()->ajax() ? 'layouts.modal' : 'layouts.admin')

@section('titulo', 'Detalle de rol')
@section('page-title', 'Detalle de rol')

@section('contenido')
<div class="card">
    <div class="card-body">
        <dl class="row text-break">
            <dt class="col-sm-4">Nombre</dt>
            <dd class="col-sm-8">{{ ucfirst($role->nombre) }}</dd>
            <dt class="col-sm-4">Descripción</dt>
            <dd class="col-sm-8">{{ $role->descripcion ?: 'Sin descripción' }}</dd>
            <dt class="col-sm-4">Usuarios asignados</dt>
            <dd class="col-sm-8">{{ $role->users_count }}</dd>
            <dt class="col-sm-4">Tipo</dt>
            <dd class="col-sm-8">{{ $role->esBase() ? 'Rol base del sistema' : 'Rol personalizado' }}</dd>
        </dl>
        <div class="d-flex flex-wrap justify-content-end gap-2">
            <a href="{{ route('admin.roles.index') }}" class="btn btn-outline-light" data-catalogo-cerrar>Volver</a>
            <a href="{{ route('admin.roles.edit', $role) }}" class="btn btn-primary" data-catalogo-modal data-titulo="Editar rol">Editar</a>
        </div>
    </div>
</div>
@endsection
