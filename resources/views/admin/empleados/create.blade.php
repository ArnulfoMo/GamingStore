@extends('layouts.admin')

@section('titulo', 'Nuevo empleado')
@section('page-title', 'Nuevo empleado')

@section('contenido')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.empleados.store') }}" method="POST">
            @csrf
            @include('admin.empleados.partials.form', ['empleado' => new \App\Models\Empleado])
        </form>
    </div>
</div>
@endsection
