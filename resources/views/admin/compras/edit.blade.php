@use('App\Models\Compra')
@extends('layouts.admin')

@section('titulo', 'Editar compra')
@section('page-title', 'Editar compra #' . $compra->id)

@section('contenido')
@if ($compra->estado != Compra::PENDIENTE)
    <div class="alert alert-warning">Solo se pueden editar compras pendientes.</div>
@else
    <form action="{{ route('admin.compras.update', $compra) }}" method="POST">
        @csrf
        @method('PUT')
        @include('admin.compras.partials.form')
    </form>
@endif
@endsection
