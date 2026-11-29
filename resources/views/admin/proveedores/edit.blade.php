@extends('layouts.admin')

@section('titulo', 'Editar proveedor')
@section('page-title', 'Editar proveedor')

@section('contenido')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.proveedores.update', $proveedor) }}" method="POST">
            @csrf
            @method('PUT')
            @include('admin.proveedores.partials.form')
        </form>
    </div>
</div>
@endsection
