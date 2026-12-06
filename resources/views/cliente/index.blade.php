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

        <section class="catalog-area">
            <div class="catalog-heading">
                <div><span class="gaming-kicker">Encuentra tu siguiente juego</span><h2>Videojuegos y productos</h2></div>
                <a class="btn btn-brand" href="{{ route('tienda.catalogo') }}">Ver catálogo completo <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
            </div>
            @include('cliente.partials.catalog-results', ['productos' => $productos->getCollection()->take(6), 'ocultarPaginacion' => true])
        </section>
    </div>
</div>
@endsection
