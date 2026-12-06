
<!DOCTYPE html>
<html lang="es" data-theme="dark" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#18181b">
    <meta name="description" content="Gaming Store — Tu tienda de videojuegos, consolas y accesorios gaming.">

    <title>@yield('title', 'Gaming Store')</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('cliente-assets/images/favicon.svg') }}">

    <!-- Fuentes -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Oxanium:wght@400;500;600;700&family=Source+Sans+3:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap y Font Awesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <!-- CSS -->
    <link href="{{ asset('cliente-assets/css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('cliente-assets/css/gaming.css') }}?v={{ filemtime(public_path('cliente-assets/css/gaming.css')) }}" rel="stylesheet">

    @stack('styles')
</head>

<body class="gaming-home">

<div class="scroll-progress" aria-hidden="true"></div>

<header class="site-header">
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand gaming-brand" href="{{ route('inicio') }}" aria-label="Gaming Store, volver al inicio">
                <img src="{{ asset('cliente-assets/images/logo-pixel.png') }}" alt="" width="42" height="42">
                <span>GAMING<span>STORE</span></span>
            </a>

            <div class="d-flex align-items-center gap-1 order-lg-3">
                <div class="header-actions">

                    <a class="icon-btn" href="{{ route('lista-deseos.index') }}" aria-label="Lista de deseos" title="Lista de deseos">
                        <i class="far fa-heart"></i>
                        <span class="icon-badge js-wishlist-count" data-count-source="server" data-count="{{ $cantidadDeseos }}">{{ $cantidadDeseos }}</span>
                    </a>

                    <a class="icon-btn" href="{{ route('carrito.index') }}" aria-label="Carrito de compras" title="Carrito">
                        <i class="fas fa-cart-shopping"></i>
                        <span class="icon-badge js-cart-count" data-count-source="server" data-count="{{ $cantidadCarrito }}">{{ $cantidadCarrito }}</span>
                    </a>

                    @auth
                        @include('cliente.partials.cuenta-menu', ['usuario' => auth()->user()])
                    @else
                        <a class="icon-btn" href="{{ route('login') }}" aria-label="Iniciar sesión" title="Iniciar sesión">
                            <i class="far fa-user" aria-hidden="true"></i>
                        </a>
                    @endauth

                </div>

                <button class="navbar-toggler ms-1"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#mainNav"
                        aria-controls="mainNav"
                        aria-expanded="false"
                        aria-label="Abrir navegación">
                    <i class="fas fa-bars"></i>
                </button>
            </div>

            <div class="collapse navbar-collapse order-lg-2" id="mainNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="{{ route('inicio') }}">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('tienda.catalogo') ? 'active' : '' }}" href="{{ route('tienda.catalogo') }}">Catálogo</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('tienda.catalogo', ['ofertas' => 1]) }}">Ofertas</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('tienda.catalogo', ['nuevos' => 1]) }}">Novedades</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('tienda.catalogo', ['preventa' => 1]) }}">Preventas</a></li>
                </ul>

                <form class="header-search me-lg-3" role="search" action="{{ route('tienda.catalogo') }}" method="GET" id="gamingSearchForm" data-api-url="{{ route('api.catalogo.index') }}" data-game-base="{{ url('/juegos') }}" data-product-base="{{ url('/productos') }}">
                    <input id="catalogSearch" name="q" type="search" value="{{ request('q') }}"
                           placeholder="Buscar videojuegos, consolas, accesorios…" aria-label="Buscar productos" aria-autocomplete="list" aria-controls="headerSearchSuggestions" aria-expanded="false" autocomplete="off">
                    <div class="search-suggestions" id="headerSearchSuggestions" role="listbox" aria-label="Sugerencias de búsqueda"></div>
                    <button type="submit" aria-label="Buscar">
                        <i class="fas fa-magnifying-glass"></i>
                    </button>
                </form>
            </div>

        </div>
    </nav>
</header>

<!-- Contenido -->
<main>
    @if (session('success') && ! request()->routeIs('login', 'register'))
        <div class="container pt-3"><div class="alert alert-success" role="status">{{ session('success') }}</div></div>
    @endif
    @yield('content')
</main>

<!-- Footer -->
<footer class="site-footer">
    <div class="container">
        <div class="row g-4">

            <div class="col-lg-4 col-md-6">
                <img src="{{ asset('cliente-assets/images/logo-pixel.png') }}"
                     alt="Gaming Store"
                     style="height:48px"
                     class="mb-3">

                <p>
                    Gaming Store es tu tienda especializada en
                    videojuegos, consolas y accesorios gaming.
                    Encuentra tus productos favoritos, precios
                    competitivos y una experiencia de compra segura.
                </p>

            </div>

            <div class="col-lg-2 col-md-6 col-6">
                <h6>Comprar</h6>
                <ul class="footer-links">
                    <li><a href="{{ route('tienda.catalogo') }}">Catálogo</a></li>
                    <li><a href="{{ route('tienda.catalogo', ['formato' => 1]) }}">Productos físicos</a></li>
                    <li><a href="{{ route('tienda.catalogo', ['formato' => 2]) }}">Productos digitales</a></li>
                    <li><a href="{{ route('tienda.catalogo', ['ofertas' => 1]) }}">Ofertas</a></li>
                    <li><a href="{{ route('tienda.catalogo', ['nuevos' => 1]) }}">Novedades</a></li>
                </ul>
            </div>

            <div class="col-lg-2 col-md-6 col-6">
                <h6>Mi cuenta</h6>
                <ul class="footer-links">
                    <li><a href="{{ route('perfil.edit') }}">Mi perfil</a></li>
                    <li><a href="{{ route('direcciones.index') }}">Mis direcciones</a></li>
                    <li><a href="{{ route('carrito.index') }}">Tu carrito</a></li>
                    <li><a href="{{ route('lista-deseos.index') }}">Lista de deseos</a></li>
                    <li><a href="{{ route('licencias.index') }}">Mis juegos y licencias</a></li>
                </ul>
            </div>

            <div class="col-lg-4 col-md-6">
                <h6>Nuestra tienda</h6>

                <ul class="footer-links footer-contact list-unstyled">
                    <li>
                        <i class="fas fa-location-dot"></i>
                        <span>Colonia Los Robles, Tegucigalpa, Honduras</span>
                    </li>
                    <li>
                        <i class="fas fa-phone"></i>
                        <span>+504 2225-7080</span>
                    </li>
                    <li>
                        <i class="fas fa-envelope"></i>
                        <span>ventas@gamingstore.hn</span>
                    </li>
                    <li>
                        <i class="fas fa-clock"></i>
                        <span>Lunes a sábado, de 9:00 a. m. a 6:00 p. m.</span>
                    </li>
                </ul>

            </div>

        </div>

        <div class="footer-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span>
                © {{ date('Y') }}
                Gaming Store. Todos los derechos reservados.
            </span>

        </div>
    </div>
</footer>

<!-- Volver arriba -->
<button class="back-to-top" type="button" aria-label="Volver arriba">
    <i class="fas fa-arrow-up"></i>
</button>

<!-- Scripts -->
@if (request()->routeIs('inicio', 'tienda.catalogo'))
    @include('cliente.partials.compra-rapida')
@endif
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('cliente-assets/js/gaming.js') }}?v={{ filemtime(public_path('cliente-assets/js/gaming.js')) }}"></script>

@stack('scripts')

</body>
</html>
