@extends('layouts.admin')

@section('titulo', 'Tiendas')
@section('page-title', 'Tiendas')

@section('page-actions')
<a href="{{ route('admin.tiendas.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Nueva tienda</a>
@endsection

@section('contenido')
<div class="card">
    <div class="card-body">
        @include('admin.tiendas.partials.tabla')
    </div>
</div>
@endsection
