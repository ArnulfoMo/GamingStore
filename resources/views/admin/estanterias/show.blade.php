@extends(request()->ajax() ? 'layouts.modal' : 'layouts.admin')

@section('titulo', 'Detalle de estantería')
@section('page-title', 'Detalle de estantería')

@section('contenido')
<div class="card">
    <div class="card-body">
        <dl class="row text-break">
            <dt class="col-sm-4">Sucursal</dt>
            <dd class="col-sm-8">{{ $estanteria->sucursal->nombre ?? 'Sin sucursal' }}</dd>
            <dt class="col-sm-4">Código</dt>
            <dd class="col-sm-8">{{ $estanteria->codigo }}</dd>
            <dt class="col-sm-4">Pasillo</dt>
            <dd class="col-sm-8">{{ $estanteria->pasillo ?: 'No especificado' }}</dd>
            <dt class="col-sm-4">Estante</dt>
            <dd class="col-sm-8">{{ $estanteria->estante }}</dd>
            <dt class="col-sm-4">Nivel</dt>
            <dd class="col-sm-8">{{ $estanteria->nivel ?: 'No especificado' }}</dd>
            <dt class="col-sm-4">Descripción</dt>
            <dd class="col-sm-8">{{ $estanteria->descripcion ?: 'Sin descripción' }}</dd>
            <dt class="col-sm-4">Estado</dt>
            <dd class="col-sm-8">{{ $estanteria->activo ? 'Activa' : 'Inactiva' }}</dd>
        </dl>
        <div class="d-flex flex-wrap justify-content-end gap-2">
            <a href="{{ route('admin.estanterias.index') }}" class="btn btn-outline-light" data-catalogo-cerrar>Volver</a>
            <a href="{{ route('admin.estanterias.edit', $estanteria) }}" class="btn btn-primary" data-catalogo-modal data-titulo="Editar estantería">Editar</a>
        </div>
    </div>
</div>
@endsection