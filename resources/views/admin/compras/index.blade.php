@extends('layouts.admin')

@section('titulo', 'Compras')
@section('page-title', 'Compras')

@section('page-actions')
@if (auth()->user()->isAdmin())
<a href="{{ route('admin.compras.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Nueva compra</a>
@endif
@endsection

@section('contenido')
<div class="card">
    <div class="card-body">
        @include('admin.partials.filtro-busqueda', ['accion' => route('admin.compras.index'), 'placeholder' => 'Proveedor, sucursal o ID de compra'])
        @include('admin.compras.partials.tabla')
    </div>
</div>
@endsection
