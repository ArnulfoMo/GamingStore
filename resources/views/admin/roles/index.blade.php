@extends('layouts.admin')

@section('titulo', 'Roles')
@section('page-title', 'Roles')

@section('page-actions')
<a href="{{ route('admin.roles.create') }}" class="btn btn-primary" data-catalogo-modal data-titulo="Nuevo rol"><i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Nuevo rol</a>
@endsection

@section('contenido')
<div class="card border mb-4">
    <div class="card-body">
        <p class="mb-2">Crea roles para organizar tus usuarios y asígnalos desde <a href="{{ route('admin.usuarios.index') }}">Usuarios y roles</a>.</p>
        <p class="text-secondary mb-0">Los accesos a los paneles de administración y operación corresponden a los roles administrador y operador. Los roles base conservan su nombre y no se pueden eliminar.</p>
    </div>
</div>
@include('admin.partials.filtro-busqueda', ['accion' => route('admin.roles.index'), 'placeholder' => 'Nombre, descripción o ID de rol'])
<div id="catalogo-status" class="alert d-none" role="status" aria-live="polite"></div>
<div class="card">
    <div class="card-body">
        <div data-catalogo-lista data-url="{{ route('admin.roles.index', request()->only('buscar')) }}">
            @include('admin.roles.partials.tabla')
        </div>
    </div>
</div>
@include('admin.partials.modal-catalogos')
@endsection

@push('scripts')
<script src="{{ asset('admin-assets/js/catalogos.js') }}?v={{ filemtime(public_path('admin-assets/js/catalogos.js')) }}"></script>
@endpush
