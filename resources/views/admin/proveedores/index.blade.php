@extends('layouts.admin')

@section('titulo', 'Proveedores')
@section('page-title', 'Proveedores')

@section('page-actions')
<a href="{{ route('admin.proveedores.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Nuevo proveedor</a>
@endsection

@section('contenido')
@include('admin.partials.filtro-busqueda', ['accion' => route('admin.proveedores.index'), 'placeholder' => 'Proveedor, RTN, contacto o correo'])
<div class="card">
    <div class="card-body">
        @include('admin.proveedores.partials.tabla')
    </div>
</div>
@endsection
