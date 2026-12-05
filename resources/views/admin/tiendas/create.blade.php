@extends(request()->ajax() ? 'layouts.modal' : 'layouts.admin')

@section('titulo', 'Nueva tienda')
@section('page-title', 'Nueva tienda')

@section('contenido')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.tiendas.store') }}" method="POST">
            @csrf
            @include('admin.tiendas.partials.form', ['tienda' => new \App\Models\Tienda])
        </form>
    </div>
</div>
@endsection
