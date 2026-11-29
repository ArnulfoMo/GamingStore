@extends('layouts.admin')

@section('titulo', 'Nueva sucursal')
@section('page-title', 'Nueva sucursal')

@section('contenido')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.sucursales.store') }}" method="POST">
            @csrf
            @include('admin.sucursales.partials.form', ['sucursal' => new \App\Models\Sucursal])
        </form>
    </div>
</div>
@endsection
