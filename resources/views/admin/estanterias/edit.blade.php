@extends(request()->ajax() ? 'layouts.modal' : 'layouts.admin')

@section('titulo', 'Editar estantería')
@section('page-title', 'Editar estantería')

@section('contenido')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.estanterias.update', $estanteria) }}" method="POST" data-catalogo-form>
            @csrf
            @method('PUT')
            @include('admin.estanterias.partials.form')
        </form>
    </div>
</div>
@endsection