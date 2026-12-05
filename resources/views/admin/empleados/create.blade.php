@extends(request()->ajax() ? 'layouts.modal' : 'layouts.admin')

@section('titulo', 'Nuevo empleado')
@section('page-title', 'Nuevo empleado')

@section('contenido')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.empleados.store') }}" method="POST" data-catalogo-form>
            @csrf
            @include('admin.empleados.partials.form')
        </form>
    </div>
</div>
@endsection