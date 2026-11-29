@extends('layouts.admin')

@section('titulo', $titulo.' | Panel Administrativo')
@section('page-title', $titulo)

@section('contenido')
<section class="card border-0 shadow-sm" aria-labelledby="modulo-titulo">
    <div class="card-body p-4 p-lg-5">
        <span class="badge text-bg-secondary mb-3">{{ $modulo }}</span>
        <h2 id="modulo-titulo" class="h4 text-white">Administración de {{ mb_strtolower($titulo) }}</h2>
        <p class="text-secondary mb-4">{{ $descripcion }}</p>

        <div class="alert alert-info mb-4" role="status">
            Esta pantalla ya está disponible en el panel. La consulta y edición de datos de este apartado todavía está pendiente de conectarse.
        </div>

        <a href="{{ route('admin.index') }}" class="btn btn-outline-light">Volver al resumen</a>
    </div>
</section>
@endsection
