@extends('layouts.admin')

@section('titulo', 'Registrar compra')
@section('page-title', 'Registrar compra')

@section('contenido')
<form action="{{ route('admin.compras.store') }}" method="POST">
    @csrf
    @include('admin.compras.partials.form', ['compra' => new \App\Models\Compra])
</form>
@endsection
