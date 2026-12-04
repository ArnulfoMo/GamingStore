@extends('layouts.admin')

@section('titulo', 'Sucursales')
@section('page-title', 'Sucursales')

@section('page-actions')
<a href="{{ route('admin.sucursales.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Nueva sucursal</a>
@endsection

@section('contenido')
<div class="card">
    <div class="card-body">
        @include('admin.partials.filtro-busqueda', ['accion' => route('admin.sucursales.index'), 'placeholder' => 'Sucursal, tienda o ciudad'])
        @include('admin.sucursales.partials.tabla')
    </div>
</div>
@endsection
