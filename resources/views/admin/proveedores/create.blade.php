@extends(request()->ajax() ? 'layouts.modal' : 'layouts.admin')

@section('titulo', 'Nuevo proveedor')
@section('page-title', 'Nuevo proveedor')

@section('contenido')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.proveedores.store') }}" method="POST" data-catalogo-form>
            @csrf
            @include('admin.proveedores.partials.form')
        </form>
    </div>
</div>
@endsection
