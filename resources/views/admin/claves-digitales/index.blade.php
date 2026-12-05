@extends('layouts.admin')

@section('titulo', 'Claves digitales')
@section('page-title', 'Administración de claves digitales')

@section('contenido')
@if ($errors->any())
    <div class="alert alert-danger" role="alert">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if (auth()->user()->isAdmin())
<div class="card mb-4">
    <div class="card-body">
        <h2 class="h5">Cargar lote de claves</h2>
        <p class="text-secondary small">
            Una clave por línea (también se aceptan comas o punto y coma). Se cifran al guardar y las repetidas se descartan.
            Formato: letras mayúsculas, números y guiones, de 5 a 100 caracteres.
        </p>

        <form method="POST" action="{{ route('admin.claves-digitales.store') }}" enctype="multipart/form-data" class="row g-3">
            @csrf
            <div class="col-md-6">
                <label for="producto_variante_id" class="form-label">Variante digital</label>
                <select id="producto_variante_id" name="producto_variante_id" class="form-select" required>
                    <option value="">Selecciona una variante</option>
                    @foreach ($variantes as $variante)
                        <option value="{{ $variante->id }}" @selected((int) old('producto_variante_id') === $variante->id)>
                            {{ $variante->producto->nombre ?? 'Producto' }}{{ $variante->nombre_variante ? ' — '.$variante->nombre_variante : '' }} ({{ $variante->sku }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label for="sucursal_id" class="form-label">Sucursal</label>
                <select id="sucursal_id" name="sucursal_id" class="form-select" required>
                    <option value="">Selecciona una sucursal</option>
                    @foreach ($sucursales as $sucursal)
                        <option value="{{ $sucursal->id }}" @selected((int) old('sucursal_id') === $sucursal->id)>{{ $sucursal->nombre }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12">
                <label for="codigos" class="form-label">Claves</label>
                <textarea id="codigos" name="codigos" rows="6" class="form-control" autocomplete="off"
                          placeholder="ABCDE-12345-FGHIJ&#10;QWERT-67890-ASDFG"></textarea>
            </div>
            <div class="col-md-6">
                <label for="archivo" class="form-label">O sube un archivo (.txt o .csv, máx. 1 MB)</label>
                <input type="file" id="archivo" name="archivo" accept=".txt,.csv" class="form-control">
            </div>
            <div class="col-md-6 d-flex align-items-end justify-content-end">
                <button type="submit" class="btn btn-primary"><i class="bi bi-upload me-1" aria-hidden="true"></i>Cargar lote</button>
            </div>
        </form>
    </div>
</div>
@endif

<div class="card mb-4">
    <div class="card-body">
        <h2 class="h5">Resumen por variante y sucursal</h2>
        <div class="table-responsive">
            <table class="table table-sm align-middle mb-0">
                <thead>
                    <tr>
                        <th scope="col">Producto</th>
                        <th scope="col">SKU</th>
                        <th scope="col">Sucursal</th>
                        <th scope="col" class="text-end">Disponibles</th>
                        <th scope="col" class="text-end">Vendidas</th>
                        <th scope="col" class="text-end">Invalidadas</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($resumen as $fila)
                        <tr>
                            <td>{{ $fila->productoVariante->producto->nombre ?? 'Producto' }}</td>
                            <td>{{ $fila->productoVariante->sku ?? '—' }}</td>
                            <td>{{ $fila->sucursal->nombre ?? 'Sin sucursal' }}<div class="text-secondary small">{{ $fila->sucursal->tienda->nombre_tienda ?? '' }}</div></td>
                            <td class="text-end">{{ $fila->disponibles }}</td>
                            <td class="text-end">{{ $fila->vendidas }}</td>
                            <td class="text-end">{{ $fila->invalidadas }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-secondary py-3">Aún no hay claves cargadas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.claves-digitales.index') }}" class="row g-2 mb-3">
            <div class="col-md-3">
                <label for="f_buscar" class="visually-hidden">Buscar producto o SKU</label>
                <input id="f_buscar" type="search" name="buscar" value="{{ $buscar }}" class="form-control" placeholder="Producto o SKU">
            </div>
            <div class="col-md-3">
                <label for="f_variante" class="visually-hidden">Variante</label>
                <select id="f_variante" name="variante_id" class="form-select">
                    <option value="">Todas las variantes</option>
                    @foreach ($variantes as $variante)
                        <option value="{{ $variante->id }}" @selected($varianteId === $variante->id)>{{ $variante->producto->nombre ?? 'Producto' }} ({{ $variante->sku }})</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label for="f_sucursal" class="visually-hidden">Sucursal</label>
                <select id="f_sucursal" name="sucursal_id" class="form-select">
                    <option value="">Todas las sucursales</option>
                    @foreach ($sucursales as $sucursal)
                        <option value="{{ $sucursal->id }}" @selected($sucursalId === $sucursal->id)>{{ $sucursal->nombre }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label for="f_estado" class="visually-hidden">Estado</label>
                <select id="f_estado" name="estado" class="form-select">
                    <option value="">Todos los estados</option>
                    <option value="1" @selected($estado === '1')>Disponible</option>
                    <option value="2" @selected($estado === '2')>Vendida</option>
                    <option value="3" @selected($estado === '3')>Invalidada</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button class="btn btn-primary flex-fill" type="submit">Filtrar</button>
                <a href="{{ route('admin.claves-digitales.index') }}" class="btn btn-outline-secondary">Limpiar</a>
            </div>
        </form>

        @include('admin.claves-digitales.partials.tabla')
    </div>
</div>
@endsection
