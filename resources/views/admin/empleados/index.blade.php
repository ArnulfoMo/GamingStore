@extends('layouts.admin')

@section('titulo', 'Empleados')
@section('page-title', 'Empleados')

@section('page-actions')
<a href="{{ route('admin.empleados.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Nuevo empleado</a>
@endsection

@section('contenido')
<div class="card">
    <div class="card-body">
        @include('admin.partials.filtro-busqueda', ['accion' => route('admin.empleados.index'), 'placeholder' => 'Nombre, identidad, cargo o sucursal'])
        @include('admin.empleados.partials.tabla')
    </div>
</div>
@endsection
