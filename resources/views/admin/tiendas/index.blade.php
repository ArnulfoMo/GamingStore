@extends('layouts.admin')

@section('titulo', 'Tiendas')
@section('page-title', 'Tiendas')

@section('page-actions')
<a href="{{ route('admin.tiendas.create') }}" class="btn btn-primary" data-catalogo-modal data-titulo="Nueva tienda"><i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Nueva tienda</a>
@endsection

@section('contenido')
<div id="catalogo-status" class="alert d-none" role="status" aria-live="polite"></div>
<div class="card">
    <div class="card-body">
        <div data-catalogo-lista data-url="{{ route('admin.tiendas.index') }}">
            @include('admin.tiendas.partials.tabla')
        </div>
    </div>
</div>
@include('admin.partials.modal-catalogos')
@endsection

@push('scripts')
<script src="{{ asset('admin-assets/js/catalogos.js') }}?v={{ filemtime(public_path('admin-assets/js/catalogos.js')) }}"></script>
@endpush