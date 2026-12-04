@if ($productos->isNotEmpty())
    @php
        $estantesCatalogo = $productos->getCollection()->groupBy(fn ($producto) => $producto->videojuego_id ? 'games' : 'hardware');
    @endphp
    <div class="catalog-shelves" id="storeProducts">
        @foreach ($estantesCatalogo as $tipoEstante => $articulos)
            @php($esEstanteJuegos = $tipoEstante === 'games')
            <section class="catalog-shelf" @if($tipoEstante === 'hardware') id="productos" @endif>
                <header class="catalog-shelf-head"><div class="catalog-shelf-heading"><span class="catalog-shelf-icon" aria-hidden="true"><i class="fa-solid {{ $esEstanteJuegos ? 'fa-gamepad' : 'fa-headset' }}"></i></span><div><span class="catalog-shelf-kicker">{{ $esEstanteJuegos ? 'Juega en tu plataforma' : 'Prepara tu setup' }}</span><h3 class="catalog-shelf-title">{{ $esEstanteJuegos ? 'Videojuegos' : 'Consolas y accesorios' }}</h3><p class="catalog-shelf-summary">{{ $esEstanteJuegos ? 'Encuentra tu próxima aventura.' : 'Equipo para acompañar cada partida.' }}</p></div></div><span class="catalog-shelf-count">{{ $articulos->count() }} {{ $esEstanteJuegos ? 'juegos' : 'productos' }}</span></header>
                <div class="product-grid">
                    @foreach ($articulos as $producto)
                        <article class="product" data-trailer-url="{{ $producto->videojuego_id && $producto->trailer_embed_url ? $producto->trailer_embed_url : '' }}">
                            <a class="product-link" href="{{ $producto->videojuego_id ? route('tienda.videojuegos.show', $producto->id) : route('tienda.productos.show', $producto->id) }}" aria-label="Ver {{ $producto->nombre }}">
                                <div class="cover cover-{{ $loop->iteration % 5 }}">
                                    @if ($producto->imagen_url)<img src="{{ $producto->imagen_url }}" alt="" loading="lazy">@else<span class="cover-art-mark" aria-hidden="true">{{ $producto->videojuego_id ? 'GS' : 'HW' }}</span>@endif
                                    @if ($producto->videojuego_id && $producto->trailer_embed_url)<div class="product-preview" data-trailer-preview aria-hidden="true"></div>@endif
                                    <span class="cover-title"><small>{{ $producto->videojuego_id ? 'GAMINGSTORE' : 'EQUIPO GAMING' }}</small>{{ $producto->nombre }}</span>
                                </div>
                                <div class="product-info"><span class="badge">{{ $producto->videojuego_id ? 'Videojuego' : 'Accesorio' }} @if ($producto->en_oferta) · Oferta @endif</span><h3 class="product-name">{{ $producto->nombre }}</h3><div class="product-meta">{{ $producto->plataformas ?: 'Varias plataformas' }}</div><div class="product-price">@if ($producto->en_oferta)<del class="promo-price-old">Desde L {{ number_format((float) $producto->precio_original, 2) }}</del>@endif<span class="{{ $producto->en_oferta ? 'promo-price-current' : '' }}">Desde L {{ number_format((float) $producto->precio, 2) }}</span><small>{{ $producto->formatos ?: 'Disponible' }}</small></div></div>
                            </a>
                        </article>
                    @endforeach
                </div>
            </section>
        @endforeach
    </div>
    <div class="catalog-pagination">{{ $productos->links('pagination::bootstrap-5') }}</div>
@else
    <div class="empty-catalog"><strong>No encontramos artículos con esos filtros.</strong><span>Cambia o limpia algún filtro para ver más resultados.</span></div>
@endif
