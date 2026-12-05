@extends('layouts.cliente')

@section('title', 'Gaming Store | Videojuegos y productos')

@section('content')
<div class="gaming-hub">
    <div class="container">
        <nav class="platform-strip" aria-label="Filtrar por plataforma">
            <a href="{{ route('inicio') }}" class="{{ $plataforma === 'all' ? 'active' : '' }}" @if($plataforma === 'all') aria-current="true" @endif>Todos</a>
            @foreach($filtrosPlataforma as $codigo => $nombre)
                <a href="{{ route('inicio', array_merge(request()->except('page'), ['plataforma' => $codigo])) }}" class="{{ $plataforma === $codigo ? 'active' : '' }}" @if($plataforma === $codigo) aria-current="true" @endif>{{ $nombre }}</a>
            @endforeach
        </nav>

        <section class="gaming-heading">
            <div>
                <span class="gaming-kicker">Juega a tu manera</span>
                <h1>Tu próxima aventura empieza aquí</h1>
                <p>Videojuegos, consolas y equipo para la siguiente partida.</p>
            </div>
        </section>

        @if($heroJuegos->isNotEmpty())
        <section class="launch-section" aria-label="Juegos destacados">
            <div class="launch-stage" id="launchSlides">
                @foreach($heroJuegos as $juego)
                    <article class="launch-slide" data-launch-slide data-interval="4000" @if(!$loop->first) hidden @endif>
                        <div class="launch-screen">
                            @if($juego->imagen_url)<img class="launch-art" src="{{ $juego->imagen_url }}" alt="Portada de {{ $juego->nombre }}" @if($loop->first) fetchpriority="high" @else loading="lazy" @endif>@endif
                            @if($juego->trailer_embed_url)
                                <iframe class="launch-video" data-video-src="{{ $juego->trailer_embed_url }}" title="Tráiler de {{ $juego->nombre }}" allow="autoplay; encrypted-media; picture-in-picture" allowfullscreen hidden></iframe>
                            @endif
                            <button type="button" class="launch-side-arrow launch-side-arrow-prev" data-launch-prev aria-label="Juego anterior">‹</button>
                            <button type="button" class="launch-side-arrow launch-side-arrow-next" data-launch-next aria-label="Siguiente juego">›</button>
                        </div>
                        <div class="launch-copy">
                            <span class="launch-badge">{{ $juego->nombre === 'Grand Theft Auto VI' ? 'Próximamente · Preventa' : 'Juego destacado' }}</span>
                            @if($juego->nombre === 'Hollow Knight: Silksong')<span class="launch-dlc">Próximo DLC · Sea of Sorrow</span>@endif
                            <h2>{{ $juego->nombre }}</h2>
                            <p>{{ $juego->descripcion }}</p>
                            <div class="launch-meta">{{ $juego->plataformas ?: 'Varias plataformas' }}</div>
                            <div class="launch-price-row">@if($juego->en_oferta)<del class="promo-price-old">Desde L {{ number_format((float)$juego->precio_original, 2) }}</del>@endif<strong class="launch-price {{ $juego->en_oferta ? 'promo-price-current' : '' }}">Desde L {{ number_format((float)$juego->precio, 2) }}</strong>@if($juego->en_oferta)<span class="game-promo-badge">Oferta</span>@endif</div>
                            <div class="launch-actions">
                                <a class="btn btn-brand" href="{{ route('tienda.videojuegos.show', $juego->id) }}">Ver juego <span aria-hidden="true">↗</span></a>
                                @if(file_exists(public_path('modelos3d/'.\Illuminate\Support\Str::slug($juego->nombre).'.html')))
                                    <a class="launch-model-link" href="{{ asset('modelos3d/'.\Illuminate\Support\Str::slug($juego->nombre).'.html') }}">Formato físico: Modelo 3D</a>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
            <div class="launch-controls">
                <div class="launch-dots" id="launchDots">
                    @foreach($heroJuegos as $juego)<button type="button" data-launch-dot="{{ $loop->index }}" aria-label="Mostrar {{ $juego->nombre }}" @if($loop->first) aria-current="true" @endif></button>@endforeach
                </div>
                <span class="launch-count" id="launchCount">01 / {{ sprintf('%02d', $heroJuegos->count()) }}</span>
            </div>
        </section>
        @endif

        @if($generoDestacado)
            <section class="genre-feature">
                <span class="gaming-kicker">Género destacado</span>
                <h2>{{ $generoDestacado }}</h2>
                <p>Descubre juegos de {{ mb_strtolower($generoDestacado) }} disponibles en Gaming Store.</p>
            </section>
        @endif

        <section class="catalog-area" id="catalogo">
            <div class="catalog-heading">
                <div><span class="gaming-kicker">Encuentra tu siguiente juego</span><h2>Videojuegos y productos</h2></div>
                <span class="catalog-subtitle">Catálogo de GamingStore</span>
            </div>

            <form class="catalog-filters" id="catalogFilters" action="{{ route('inicio') }}" method="GET">
                <input type="hidden" name="plataforma" value="{{ $plataforma }}">
                <label>Género
                    <select name="genero"><option value="">Todos</option>@foreach($generos as $genero)<option value="{{ $genero->id }}" @selected((string)$generoSeleccionado === (string)$genero->id)>{{ $genero->nombre }}</option>@endforeach</select>
                </label>
                <label>Formato
                    <select name="formato"><option value="">Todos</option><option value="1" @selected($formato==='1')>Físico</option><option value="2" @selected($formato==='2')>Digital</option></select>
                </label>
                <label>ESRB
                    <select name="esrb"><option value="">Todas</option>@foreach($clasificaciones as $clasificacion)<option value="{{ $clasificacion->codigo }}" @selected($esrb===$clasificacion->codigo)>{{ $clasificacion->codigo }}</option>@endforeach</select>
                </label>
                <label class="filter-check"><input type="checkbox" name="ofertas" value="1" @checked($soloOfertas)> Ofertas</label>
                <label class="filter-check"><input type="checkbox" name="nuevos" value="1" @checked($soloNuevos)> Novedades</label>
                <div class="catalog-search-wrap">
                    <input type="search" id="catalogQuery" name="q" value="{{ $busqueda }}" placeholder="Buscar juegos y productos" aria-label="Buscar en el catálogo" aria-autocomplete="list" aria-controls="catalogSearchSuggestions" aria-expanded="false" autocomplete="off">
                    <div class="search-suggestions" id="catalogSearchSuggestions" role="listbox" aria-label="Sugerencias de búsqueda"></div>
                </div>
                <button class="btn btn-brand" type="submit">Aplicar filtros</button>
                <a class="filter-reset" href="{{ route('inicio') }}">Limpiar</a>
            </form>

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
@endsection
