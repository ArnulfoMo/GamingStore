@extends(request()->ajax() ? 'layouts.modal' : 'layouts.admin')

@section('titulo', 'Editar sucursal')
@section('page-title', 'Editar sucursal')

@section('contenido')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.sucursales.update', $sucursal) }}" method="POST" data-catalogo-form>
            @csrf
            @method('PUT')
            @include('admin.sucursales.partials.form')
        </form>
    </div>
</div>
@endsection