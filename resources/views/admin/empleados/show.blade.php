@extends('layouts.admin')

@section('titulo', 'Detalle de empleado')
@section('page-title', 'Detalle de empleado')

@section('contenido')
<div class="card">
    <div class="card-body">
        <dl class="row text-break">
            <dt class="col-sm-4">Código de empleado</dt>
            <dd class="col-sm-8">{{ $empleado->id }}</dd>
            <dt class="col-sm-4">Identidad</dt>
            <dd class="col-sm-8">{{ $empleado->identidad }}</dd>
            <dt class="col-sm-4">Primer nombre</dt>
            <dd class="col-sm-8">{{ $empleado->primer_nombre }}</dd>
            <dt class="col-sm-4">Segundo nombre</dt>
            <dd class="col-sm-8">{{ $empleado->segundo_nombre ?? 'No registrado' }}</dd>
            <dt class="col-sm-4">Primer apellido</dt>
            <dd class="col-sm-8">{{ $empleado->primer_apellido }}</dd>
            <dt class="col-sm-4">Segundo apellido</dt>
            <dd class="col-sm-8">{{ $empleado->segund_apellido ?? 'No registrado' }}</dd>
            <dt class="col-sm-4">Nombre completo</dt>
            <dd class="col-sm-8">{{ $empleado->nombre_completo }}</dd>
            <dt class="col-sm-4">Cargo</dt>
            <dd class="col-sm-8">{{ $empleado->cargo }}</dd>
            <dt class="col-sm-4">Salario</dt>
            <dd class="col-sm-8">L. {{ number_format((float) $empleado->salario, 2) }}</dd>
            <dt class="col-sm-4">Usuario asociado</dt>
            <dd class="col-sm-8">
                {{ $empleado->user?->name ?? 'Sin usuario' }}
                @if ($empleado->user?->email)
                    <span class="text-secondary d-block">{{ $empleado->user->email }}</span>
                @endif
            </dd>
            <dt class="col-sm-4">Sucursal asignada</dt>
            <dd class="col-sm-8">{{ $empleado->sucursal?->nombre ?? 'Sin sucursal' }}</dd>
        </dl>
        <div class="d-flex flex-wrap justify-content-end gap-2">
            <a href="{{ route('admin.empleados.index') }}" class="btn btn-outline-light">Volver</a>
            <a href="{{ route('admin.empleados.edit', $empleado) }}" class="btn btn-primary">Editar</a>
        </div>
    </div>
</div>
@endsection
