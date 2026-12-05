@extends(request()->ajax() ? 'layouts.modal' : 'layouts.admin')

@section('titulo', 'Nueva sucursal')
@section('page-title', 'Nueva sucursal')

@section('contenido')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.sucursales.store') }}" method="POST" data-catalogo-form>
            @csrf
            @include('admin.sucursales.partials.form')
        </form>
    </div>
</div>
@endsection