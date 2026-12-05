@extends(request()->ajax() ? 'layouts.modal' : 'layouts.admin')

@section('titulo', 'Nueva estantería')
@section('page-title', 'Nueva estantería')

@section('contenido')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.estanterias.store') }}" method="POST" data-catalogo-form>
            @csrf
            @include('admin.estanterias.partials.form')
        </form>
    </div>
</div>
@endsection