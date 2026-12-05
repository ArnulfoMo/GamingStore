@extends(request()->ajax() ? 'layouts.modal' : 'layouts.admin')

@section('titulo', 'Detalle de tienda')
@section('page-title', 'Detalle de tienda')

@section('contenido')
<div class="card">
    <div class="card-body">
        <dl class="row text-break">
            <dt class="col-sm-4">Nombre</dt>
            <dd class="col-sm-8">{{ $tienda->nombre_tienda }}</dd>
            <dt class="col-sm-4">RTN</dt>
            <dd class="col-sm-8">{{ $tienda->RTN }}</dd>
            <dt class="col-sm-4">Teléfono</dt>
            <dd class="col-sm-8">{{ $tienda->telefono ?: 'No registrado' }}</dd>
            <dt class="col-sm-4">Correo</dt>
            <dd class="col-sm-8">{{ $tienda->correo ?: 'No registrado' }}</dd>
            <dt class="col-sm-4">Sucursales</dt>
            <dd class="col-sm-8">{{ $tienda->sucursales_count }}</dd>
        </dl>
        <div class="d-flex flex-wrap justify-content-end gap-2">
            <a href="{{ route('admin.tiendas.index') }}" class="btn btn-outline-light" data-catalogo-cerrar>Volver</a>
            <a href="{{ route('admin.tiendas.edit', $tienda) }}" class="btn btn-primary" data-catalogo-modal data-titulo="Editar tienda">Editar</a>
        </div>
    </div>
</div>
@endsection
