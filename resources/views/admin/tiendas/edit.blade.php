@extends(request()->ajax() ? 'layouts.modal' : 'layouts.admin')

@section('titulo', 'Editar tienda')
@section('page-title', 'Editar tienda')

@section('contenido')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.tiendas.update', $tienda) }}" method="POST" data-catalogo-form>
            @csrf
            @method('PUT')
            @include('admin.tiendas.partials.form')
        </form>
    </div>
</div>
@endsection