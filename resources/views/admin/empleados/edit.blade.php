@extends(request()->ajax() ? 'layouts.modal' : 'layouts.admin')

@section('titulo', 'Editar empleado')
@section('page-title', 'Editar empleado')

@section('contenido')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.empleados.update', $empleado) }}" method="POST" data-catalogo-form>
            @csrf
            @method('PUT')
            @include('admin.empleados.partials.form')
        </form>
    </div>
</div>
@endsection