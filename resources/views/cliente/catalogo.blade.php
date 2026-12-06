@extends('layouts.cliente')

@section('title', 'Catálogo | Gaming Store')

@section('content')
<div class="gaming-hub catalog-page">
    <div class="container">
        <nav class="catalog-breadcrumb" aria-label="Ruta de navegación">
            <a href="{{ route('inicio') }}">Inicio</a><span aria-hidden="true">/</span><span aria-current="page">Catálogo</span>
        </nav>
        <header class="catalog-page-heading">
            <div><span class="gaming-kicker">Encuentra tu próxima partida</span><h1>Catálogo</h1></div>
            <span class="catalog-page-icon" aria-hidden="true"><i class="fas fa-gamepad"></i></span>
        </header>

        <div class="catalog-layout">
            <aside aria-label="Filtros del catálogo">
                <form class="catalog-filters catalog-sidebar" id="catalogFilters" action="{{ route('tienda.catalogo') }}" method="GET">
                    <div class="catalog-filter-heading"><h2><i class="fas fa-sliders" aria-hidden="true"></i> Filtros</h2><a class="filter-reset" href="{{ route('tienda.catalogo') }}">Limpiar</a></div>
                    <div class="catalog-search-group">
                        <label for="catalogQuery">Buscar en el catálogo</label>
                        <div class="catalog-search-field">
                            <input type="search" id="catalogQuery" name="q" value="{{ $busqueda }}" placeholder="Buscar juegos y productos" maxlength="100" autocomplete="off" aria-autocomplete="list" aria-controls="catalogSearchSuggestions" aria-expanded="false">
                            <div class="search-suggestions" id="catalogSearchSuggestions" role="listbox" aria-label="Sugerencias del catálogo"></div>
                        </div>
                    </div>
                    <label>Categoría
                        <select name="categoria"><option value="">Todas las opciones</option>@foreach($categorias as $categoria)<option value="{{ $categoria->id }}" @selected((string)$categoriaSeleccionada === (string)$categoria->id)>{{ $categoria->nombre }}</option>@endforeach</select>
                    </label>
                    <label>Plataforma
                        <select name="plataforma"><option value="all">Todas las opciones</option>@foreach($filtrosPlataforma as $codigo => $nombre)<option value="{{ $codigo }}" @selected($plataforma === $codigo)>{{ $nombre }}</option>@endforeach</select>
                    </label>
                    <label>Género
                        <select name="genero"><option value="">Todas las opciones</option>@foreach($generos as $genero)<option value="{{ $genero->id }}" @selected((string)$generoSeleccionado === (string)$genero->id)>{{ $genero->nombre }}</option>@endforeach</select>
                    </label>
                    <label>Desarrollador
                        <select name="desarrollador"><option value="">Todas las opciones</option>@foreach($desarrolladores as $desarrollador)<option value="{{ $desarrollador->id }}" @selected((string)$desarrolladorSeleccionado === (string)$desarrollador->id)>{{ $desarrollador->nombre }}</option>@endforeach</select>
                    </label>
                    <label>Clasificación ESRB
                        <select name="esrb"><option value="">Todas las opciones</option>@foreach($clasificaciones as $clasificacion)<option value="{{ $clasificacion->codigo }}" @selected($esrb === $clasificacion->codigo)>{{ $clasificacion->codigo }} — {{ $clasificacion->nombre }}</option>@endforeach</select>
                    </label>
                    <label>Formato
                        <select name="formato"><option value="">Físico y digital</option><option value="1" @selected($formato === '1')>Físico</option><option value="2" @selected($formato === '2')>Digital</option></select>
                    </label>
                    <fieldset class="catalog-discover">
                        <legend>Descubre más</legend>
                        <label class="filter-check"><input type="checkbox" name="ofertas" value="1" @checked($soloOfertas)> Ofertas</label>
                        <label class="filter-check"><input type="checkbox" name="nuevos" value="1" @checked($soloNuevos)> Novedades</label>
                        <label class="filter-check"><input type="checkbox" name="preventa" value="1" @checked($soloPreventas)> Preventas</label>
                    </fieldset>
                    <button class="btn btn-brand" type="submit"><i class="fas fa-filter" aria-hidden="true"></i> Aplicar filtros</button>
                </form>
            </aside>

            <section class="catalog-content" aria-label="Productos del catálogo">
                <div class="catalog-toolbar">
                    <div><h2>Explora el catálogo</h2><span id="catalogTotal">{{ $productos->total() }} productos</span></div>
                    <div class="catalog-view-options" role="group" aria-label="Vista del catálogo">
                        <button type="button" data-catalog-view="grid" aria-label="Ver cuadrícula" aria-pressed="true"><i class="fas fa-grip" aria-hidden="true"></i></button>
                        <button type="button" data-catalog-view="list" aria-label="Ver lista" aria-pressed="false"><i class="fas fa-list" aria-hidden="true"></i></button>
                    </div>
                </div>
                <div id="catalogResults"
                     data-api-url="{{ route('api.catalogo.index') }}"
                     data-game-base="{{ url('/juegos') }}"
                     data-product-base="{{ url('/productos') }}"
                     aria-live="polite">
                    @include('cliente.partials.catalog-results')
                </div>
            </section>
        </div>
    </div>
</div>
@endsection
