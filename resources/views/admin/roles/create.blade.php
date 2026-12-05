@extends(request()->ajax() ? 'layouts.modal' : 'layouts.admin')

@section('titulo', 'Nuevo rol')
@section('page-title', 'Nuevo rol')

@section('contenido')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.roles.store') }}" method="POST" data-catalogo-form>
            @csrf
            @include('admin.roles.partials.form')
        </form>
    </div>
</div>
@endsection
