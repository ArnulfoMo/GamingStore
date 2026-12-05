@extends(request()->ajax() ? 'layouts.modal' : 'layouts.admin')

@section('titulo', 'Editar rol')
@section('page-title', 'Editar rol')

@section('contenido')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.roles.update', $role) }}" method="POST" data-catalogo-form>
            @csrf
            @method('PUT')
            @include('admin.roles.partials.form')
        </form>
    </div>
</div>
@endsection
