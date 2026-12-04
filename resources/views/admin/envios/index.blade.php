
@extends('layouts.admin')

@section('titulo', 'Gestión de envíos')
@section('page-title', 'Gestión de envíos')

@section('contenido')

@php
    $estados = [
        0 => [
            'nombre' => 'Pendiente',
            'clase' => 'bg-warning text-dark',
            'icono' => 'bi-clock'
        ],
        1 => [
            'nombre' => 'En tránsito',
            'clase' => 'bg-info text-dark',
            'icono' => 'bi-truck'
        ],
        2 => [
            'nombre' => 'Entregado',
            'clase' => 'bg-success',
            'icono' => 'bi-check-circle'
        ],
        3 => [
            'nombre' => 'Incidencia',
            'clase' => 'bg-danger',
            'icono' => 'bi-exclamation-triangle'
        ],
    ];
@endphp

<div class="container-fluid">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <strong>Revisa los siguientes errores:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-3 mb-4">

        @foreach([
            ['Total de envíos', $totalEnvios, 'box-seam', 'primary'],
            ['Pendientes', $enviosPendientes, 'clock', 'warning'],
            ['En tránsito', $enviosEnTransito, 'truck', 'info'],
            ['Entregados', $enviosEntregados, 'check-circle', 'success'],
        ] as $indicador)

            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">
                                {{ $indicador[0] }}
                            </p>
                            <h3 class="fw-bold mb-0">
                                {{ $indicador[1] }}
                            </h3>
                        </div>

                        <div class="rounded-circle bg-{{ $indicador[3] }} bg-opacity-10 p-3">
                            <i class="bi bi-{{ $indicador[2] }} text-{{ $indicador[3] }} fs-3"></i>
                        </div>
                    </div>
                </div>
            </div>

        @endforeach

    </div>

    @if($enviosConIncidencia > 0)
        <div class="alert alert-danger">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            Hay {{ $enviosConIncidencia }} envío(s) con incidencias.
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">

        <div>
            <h5 class="mb-1">Administración de envíos</h5>
            <p class="text-muted mb-0">
                Gestiona los despachos y las empresas de transporte.
            </p>
        </div>

        <div class="d-flex gap-2 flex-wrap">
            <button class="btn btn-outline-primary"
                    type="button"
                    data-bs-toggle="modal"
                    data-bs-target="#modalEmpresa">
                <i class="bi bi-building-add me-1"></i>
                Agregar empresa
            </button>

            <button class="btn btn-primary"
                    type="button"
                    data-bs-toggle="modal"
                    data-bs-target="#modalEnvio">
                <i class="bi bi-plus-circle me-1"></i>
                Registrar envío
            </button>
        </div>

    </div>

    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-dark text-white py-3">
            <h5 class="mb-0">
                <i class="bi bi-truck me-2"></i>
                Registro de envíos
            </h5>
        </div>

        <div class="card-body">

            <form method="GET"
                  action="{{ route('admin.envios.index') }}"
                  class="mb-4">

                <div class="row g-3">

                    <div class="col-lg-3 col-md-6">
                        <label class="form-label">Buscar</label>
                        <input type="text"
                               name="buscar"
                               class="form-control"
                               placeholder="Número de seguimiento"
                               value="{{ request('buscar') }}">
                    </div>

                    <div class="col-lg-2 col-md-6">
                        <label class="form-label">Empresa</label>
                        <select name="empresa_envio_id" class="form-select">
                            <option value="">Todas</option>

                            @foreach($empresas as $empresa)
                                <option value="{{ $empresa->id }}"
                                    @selected(request('empresa_envio_id') == $empresa->id)>
                                    {{ $empresa->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-2 col-md-6">
                        <label class="form-label">Estado</label>
                        <select name="estado" class="form-select">
                            <option value="">Todos</option>

                            @foreach($estados as $codigo => $estado)
                                <option value="{{ $codigo }}"
                                    @selected(request('estado') !== null && request('estado') == $codigo)>
                                    {{ $estado['nombre'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-2 col-md-6">
                        <label class="form-label">Sucursal</label>
                        <select name="sucursal_id" class="form-select">
                            <option value="">Todas</option>

                            @foreach($sucursales as $sucursal)
                                <option value="{{ $sucursal->id }}"
                                    @selected(request('sucursal_id') == $sucursal->id)>
                                    {{ $sucursal->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label class="form-label">Fecha desde</label>
                        <input type="date"
                               name="desde"
                               class="form-control"
                               value="{{ request('desde') }}">
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label class="form-label">Fecha hasta</label>
                        <input type="date"
                               name="hasta"
                               class="form-control"
                               value="{{ request('hasta') }}">
                    </div>

                    <div class="col-12 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search me-1"></i>
                            Buscar
                        </button>

                        <a href="{{ route('admin.envios.index') }}"
                           class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-counterclockwise me-1"></i>
                            Limpiar
                        </a>
                    </div>

                </div>
            </form>

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>Seguimiento</th>
                            <th>Venta</th>
                            <th>Empresa</th>
                            <th>Sucursal</th>
                            <th>Estado</th>
                            <th>Despacho</th>
                            <th>Entrega estimada</th>
                            <th>Entrega real</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($envios as $envio)

                            @php
                                $estado = $estados[$envio->estado] ?? [
                                    'nombre' => 'Desconocido',
                                    'clase' => 'bg-secondary',
                                    'icono' => 'bi-question-circle'
                                ];
                            @endphp

                            <tr>
                                <td>
                                    <span class="fw-semibold">
                                        {{ $envio->numero_seguimiento ?? 'Sin asignar' }}
                                    </span>
                                </td>

                                <td>
                                    <span class="badge bg-secondary">
                                        #{{ $envio->venta?->numero_orden ?? $envio->venta_id }}
                                    </span>
                                </td>

                                <td>
                                    {{ $envio->empresaEnvio?->nombre ?? 'No asignada' }}
                                </td>

                                <td>
                                    {{ $envio->sucursal?->nombre ?? 'No asignada' }}
                                </td>

                                <td>
                                    <span class="badge {{ $estado['clase'] }}">
                                        <i class="bi {{ $estado['icono'] }} me-1"></i>
                                        {{ $estado['nombre'] }}
                                    </span>
                                </td>

                                <td>
                                    {{ $envio->fecha_despacho?->format('d/m/Y H:i') ?? 'Sin despacho' }}
                                </td>

                                <td>
                                    {{ $envio->fecha_entrega_estimada?->format('d/m/Y H:i') ?? 'No definida' }}
                                </td>

                                <td>
                                    {{ $envio->fecha_entrega?->format('d/m/Y H:i') ?? 'Pendiente' }}
                                </td>

                                <td class="text-center">

                                    <a href="{{ route('admin.envios.show', $envio) }}"
                                       class="btn btn-sm btn-outline-primary"
                                       title="Consultar envío">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <button type="button"
                                            class="btn btn-sm btn-outline-warning"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editarEnvio{{ $envio->id }}"
                                            title="Actualizar envío">
                                        <i class="bi bi-pencil"></i>
                                    </button>

                                </td>
                            </tr>

                            {{-- MODAL PARA ACTUALIZAR ENVÍO --}}
                            <div class="modal fade"
                                 id="editarEnvio{{ $envio->id }}"
                                 tabindex="-1"
                                 aria-hidden="true">

                                <div class="modal-dialog modal-lg modal-dialog-centered">
                                    <div class="modal-content">

                                        <form method="POST"
                                              action="{{ route('admin.envios.update', $envio) }}">

                                            @csrf
                                            @method('PUT')

                                            <div class="modal-header">
                                                <h5 class="modal-title">
                                                    Actualizar envío #{{ $envio->id }}
                                                </h5>
                                                <button type="button"
                                                        class="btn-close"
                                                        data-bs-dismiss="modal"></button>
                                            </div>

                                            <div class="modal-body">

                                                <div class="row g-3">

                                                    <div class="col-md-6">
                                                        <label class="form-label">Empresa</label>
                                                        <select name="empresa_envio_id"
                                                                class="form-select"
                                                                required>
                                                            @foreach($empresas as $empresa)
                                                                @if($empresa->activo || $empresa->id == $envio->empresa_envio_id)
                                                                    <option value="{{ $empresa->id }}"
                                                                        @selected($envio->empresa_envio_id == $empresa->id)>
                                                                        {{ $empresa->nombre }}
                                                                    </option>
                                                                @endif
                                                            @endforeach
                                                        </select>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <label class="form-label">Sucursal</label>
                                                        <select name="sucursal_id" class="form-select">
                                                            <option value="">Sin asignar</option>
                                                            @foreach($sucursales as $sucursal)
                                                                <option value="{{ $sucursal->id }}"
                                                                    @selected($envio->sucursal_id == $sucursal->id)>
                                                                    {{ $sucursal->nombre }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <label class="form-label">Número de seguimiento</label>
                                                        <input type="text"
                                                               name="numero_seguimiento"
                                                               class="form-control"
                                                               maxlength="100"
                                                               value="{{ $envio->numero_seguimiento }}">
                                                    </div>

                                                    <div class="col-md-6">
                                                        <label class="form-label">Estado</label>
                                                        <select name="estado" class="form-select" required>
                                                            @foreach($estados as $codigo => $estado)
                                                                <option value="{{ $codigo }}"
                                                                    @selected($envio->estado == $codigo)>
                                                                    {{ $estado['nombre'] }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>

                                                    <div class="col-md-4">
                                                        <label class="form-label">Fecha de despacho</label>
                                                        <input type="datetime-local"
                                                               name="fecha_despacho"
                                                               class="form-control"
                                                               value="{{ $envio->fecha_despacho?->format('Y-m-d\TH:i') }}">
                                                    </div>

                                                    <div class="col-md-4">
                                                        <label class="form-label">Entrega estimada</label>
                                                        <input type="datetime-local"
                                                               name="fecha_entrega_estimada"
                                                               class="form-control"
                                                               value="{{ $envio->fecha_entrega_estimada?->format('Y-m-d\TH:i') }}">
                                                    </div>

                                                    <div class="col-md-4">
                                                        <label class="form-label">Entrega real</label>
                                                        <input type="datetime-local"
                                                               name="fecha_entrega"
                                                               class="form-control"
                                                               value="{{ $envio->fecha_entrega?->format('Y-m-d\TH:i') }}">
                                                    </div>

                                                    <div class="col-12">
                                                        <label class="form-label">Observaciones</label>
                                                        <textarea name="observaciones"
                                                                  class="form-control"
                                                                  rows="3">{{ $envio->observaciones }}</textarea>
                                                    </div>

                                                </div>

                                            </div>

                                            <div class="modal-footer">
                                                <button type="button"
                                                        class="btn btn-secondary"
                                                        data-bs-dismiss="modal">
                                                    Cancelar
                                                </button>

                                                <button type="submit" class="btn btn-primary">
                                                    Guardar cambios
                                                </button>
                                            </div>

                                        </form>

                                    </div>
                                </div>
                            </div>

                        @empty

                            <tr>
                                <td colspan="9" class="text-center py-5">
                                    <i class="bi bi-inbox fs-1 text-muted d-block mb-2"></i>
                                    <p class="text-muted mb-0">
                                        No se encontraron envíos.
                                    </p>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">
                <span class="text-muted small">
                    Mostrando {{ $envios->firstItem() ?? 0 }}
                    - {{ $envios->lastItem() ?? 0 }}
                    de {{ $envios->total() }} registros
                </span>

                {{ $envios->links('pagination::bootstrap-5') }}
            </div>

        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-dark text-white py-3">
            <h5 class="mb-0">
                <i class="bi bi-buildings me-2"></i>
                Empresas de envío registradas
            </h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead>
                        <tr>
                            <th>Empresa</th>
                            <th>Teléfono</th>
                            <th>Correo</th>
                            <th>Sitio web</th>
                            <th>Estado</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($empresas as $empresa)

                            <tr>
                                <td class="fw-semibold">
                                    {{ $empresa->nombre }}
                                </td>

                                <td>{{ $empresa->telefono ?? 'No registrado' }}</td>

                                <td>{{ $empresa->correo ?? 'No registrado' }}</td>

                                <td>
                                    @if($empresa->sitio_web)
                                        <a href="{{ $empresa->sitio_web }}"
                                           target="_blank"
                                           rel="noopener noreferrer">
                                            Visitar sitio
                                            <i class="bi bi-box-arrow-up-right"></i>
                                        </a>
                                    @else
                                        No registrado
                                    @endif
                                </td>

                                <td>
                                    @if($empresa->activo)
                                        <span class="badge bg-success">Activa</span>
                                    @else
                                        <span class="badge bg-secondary">Inactiva</span>
                                    @endif
                                </td>

                                <td class="text-center">

                                    <button type="button"
                                            class="btn btn-sm btn-outline-primary"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editarEmpresa{{ $empresa->id }}">
                                        <i class="bi bi-pencil"></i>
                                    </button>

                                    <form method="POST"
                                          action="{{ route('admin.empresas-envio.toggle', $empresa) }}"
                                          class="d-inline">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="btn btn-sm {{ $empresa->activo ? 'btn-outline-danger' : 'btn-outline-success' }}"
                                                title="{{ $empresa->activo ? 'Desactivar' : 'Activar' }}">
                                            <i class="bi {{ $empresa->activo ? 'bi-toggle-on' : 'bi-toggle-off' }}"></i>
                                        </button>
                                    </form>

                                </td>
                            </tr>

                            <div class="modal fade"
                                 id="editarEmpresa{{ $empresa->id }}"
                                 tabindex="-1"
                                 aria-hidden="true">

                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">

                                        <form method="POST"
                                              action="{{ route('admin.empresas-envio.update', $empresa) }}">

                                            @csrf
                                            @method('PUT')

                                            <div class="modal-header">
                                                <h5 class="modal-title">
                                                    Editar empresa
                                                </h5>
                                                <button type="button"
                                                        class="btn-close"
                                                        data-bs-dismiss="modal"></button>
                                            </div>

                                            <div class="modal-body">

                                                <div class="mb-3">
                                                    <label class="form-label">Nombre</label>
                                                    <input type="text"
                                                           name="nombre"
                                                           class="form-control"
                                                           maxlength="150"
                                                           value="{{ $empresa->nombre }}"
                                                           required>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">Teléfono</label>
                                                    <input type="text"
                                                           name="telefono"
                                                           class="form-control"
                                                           maxlength="20"
                                                           value="{{ $empresa->telefono }}">
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">Correo electrónico</label>
                                                    <input type="email"
                                                           name="correo"
                                                           class="form-control"
                                                           value="{{ $empresa->correo }}">
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">Sitio web</label>
                                                    <input type="url"
                                                           name="sitio_web"
                                                           class="form-control"
                                                           value="{{ $empresa->sitio_web }}">
                                                </div>

                                            </div>

                                            <div class="modal-footer">
                                                <button type="button"
                                                        class="btn btn-secondary"
                                                        data-bs-dismiss="modal">
                                                    Cancelar
                                                </button>

                                                <button type="submit" class="btn btn-primary">
                                                    Guardar cambios
                                                </button>
                                            </div>

                                        </form>

                                    </div>
                                </div>
                            </div>

                        @empty

                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    No hay empresas registradas.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>
            </div>

        </div>
    </div>

</div>

<div class="modal fade" id="modalEnvio" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <form method="POST" action="{{ route('admin.envios.store') }}">

                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-truck me-2"></i>
                        Registrar nuevo envío
                    </h5>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">Venta</label>

                            <select name="venta_id" class="form-select" required>
                                <option value="">Seleccionar venta</option>

                                @foreach($ventasDisponibles as $venta)
                                    <option value="{{ $venta->id }}">
                                        {{ $venta->numero_orden }} - Venta #{{ $venta->id }}
                                    </option>
                                @endforeach
                            </select>

                            @if($ventasDisponibles->isEmpty())
                                <small class="text-muted">
                                    No hay ventas disponibles para registrar.
                                </small>
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Empresa de envío</label>

                            <select name="empresa_envio_id" class="form-select" required>
                                <option value="">Seleccionar empresa</option>

                                @foreach($empresas->where('activo', 1) as $empresa)
                                    <option value="{{ $empresa->id }}">
                                        {{ $empresa->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Sucursal</label>

                            <select name="sucursal_id" class="form-select">
                                <option value="">Sin asignar</option>

                                @foreach($sucursales as $sucursal)
                                    <option value="{{ $sucursal->id }}">
                                        {{ $sucursal->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Número de seguimiento</label>

                            <input type="text"
                                   name="numero_seguimiento"
                                   class="form-control"
                                   maxlength="100"
                                   placeholder="Ej. GS-2026-001">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Fecha de despacho</label>

                            <input type="datetime-local"
                                   name="fecha_despacho"
                                   class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Entrega estimada</label>

                            <input type="datetime-local"
                                   name="fecha_entrega_estimada"
                                   class="form-control">
                        </div>

                        <div class="col-12">
                            <label class="form-label">Observaciones</label>

                            <textarea name="observaciones"
                                      class="form-control"
                                      rows="3"
                                      placeholder="Información adicional del despacho"></textarea>
                        </div>

                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">
                        Cancelar
                    </button>

                    <button type="submit"
                            class="btn btn-primary"
                            @disabled($ventasDisponibles->isEmpty() || $empresas->where('activo', 1)->isEmpty())>
                        Registrar envío
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

<div class="modal fade" id="modalEmpresa" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form method="POST"
                  action="{{ route('admin.empresas-envio.store') }}">

                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-building-add me-2"></i>
                        Registrar empresa de envío
                    </h5>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label">Nombre de la empresa</label>

                        <input type="text"
                               name="nombre"
                               class="form-control"
                               maxlength="150"
                               placeholder="Ej. Cargo Expreso"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Teléfono</label>

                        <input type="text"
                               name="telefono"
                               class="form-control"
                               maxlength="20"
                               placeholder="Número de contacto">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Correo electrónico</label>

                        <input type="email"
                               name="correo"
                               class="form-control"
                               placeholder="empresa@correo.com">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Sitio web</label>

                        <input type="url"
                               name="sitio_web"
                               class="form-control"
                               placeholder="https://www.empresa.com">
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">
                        Cancelar
                    </button>

                    <button type="submit" class="btn btn-primary">
                        Registrar empresa
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

@endsection
