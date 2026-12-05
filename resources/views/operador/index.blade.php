@extends('layouts.admin')

@section('titulo', 'Panel de operador')
@section('page-title', 'Panel de operador')

@section('contenido')
<section class="admin-welcome" aria-labelledby="operador-titulo">
    <div class="admin-welcome-content">
        <span class="admin-pill"><span></span> Operación de la tienda</span>
        <h2 id="operador-titulo">Bienvenido, {{ auth()->user()->name }}</h2>
        <p>Este es tu espacio de trabajo para las tareas de soporte y almacén.</p>
        <a href="{{ route('inicio') }}" class="btn btn-primary"><i class="bi bi-shop me-2" aria-hidden="true"></i>Ver tienda</a>
    </div>
    <div class="admin-welcome-art" aria-hidden="true"><div class="admin-orbit"></div><i class="bi bi-box-seam"></i><span>GAMING STORE</span></div>
</section>

<div class="admin-section-heading">
    <div><h2>Tareas de almacén</h2><p>Consulta y actualiza la información de tu sucursal.</p></div>
</div>

<div class="row g-3">
    <div class="col-md-6 col-xl-4">
        <a class="admin-module-card" href="{{ route('admin.inventario.index') }}">
            <span class="admin-module-icon"><i class="bi bi-boxes" aria-hidden="true"></i></span>
            <span><strong>Inventario</strong><small>Existencias, alertas y ubicación de los productos.</small></span>
            <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
        </a>
    </div>
    <div class="col-md-6 col-xl-4">
        <a class="admin-module-card" href="{{ route('admin.compras.index') }}">
            <span class="admin-module-icon"><i class="bi bi-bag" aria-hidden="true"></i></span>
            <span><strong>Compras</strong><small>Consulta las compras y registra su recepción.</small></span>
            <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
        </a>
    </div>
    <div class="col-md-6 col-xl-4">
        <a class="admin-module-card" href="{{ route('admin.claves-digitales.index') }}">
            <span class="admin-module-icon"><i class="bi bi-key" aria-hidden="true"></i></span>
            <span><strong>Claves digitales</strong><small>Consulta la disponibilidad y el estado de las claves.</small></span>
            <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
        </a>
    </div>
</div>
@endsection
