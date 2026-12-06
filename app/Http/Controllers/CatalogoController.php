<?php

namespace App\Http\Controllers;

use App\Services\PrecioPromocionalService;
use App\Services\InventarioService;
use App\Support\AliasBusquedaCatalogo;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

class CatalogoController extends Controller
{
    public function show(int $productoId, PrecioPromocionalService $preciosPromocionales)
    {
        $producto = DB::table('productos as p')
            ->join('videojuegos as v', 'v.id', '=', 'p.videojuego_id')
            ->leftJoin('clasificaciones_esrb as esrb', 'esrb.id', '=', 'v.clasificacion_esrb_id')
            ->where('p.id', $productoId)->where('p.activo', 1)->where('v.activo', 1)
            ->first([
                'p.id', 'v.id as videojuego_id', 'p.nombre', 'p.descripcion as descripcion_producto',
                'p.imagen', 'v.descripcion', 'v.portada', 'v.imagenes as imagenes_guardadas',
                'v.trailer', 'v.requisitos_tecnicos', 'v.fecha_lanzamiento', 'v.es_preventa',
                'esrb.codigo as clasificacion',
            ]);

        abort_if(! $producto, 404);
        $producto->trailer_embed_url = $this->trailerEmbedUrl($producto->trailer, $producto->nombre);
        $producto->imagen_url = $this->assetPath($producto->portada ?: $producto->imagen);
        $producto->galeria = [];

        if ($producto->nombre === 'Grand Theft Auto VI') {
            foreach (['portada.webp', 'Jason_and_Lucia_15.webp', 'Jason_Duval_11.webp', 'Vice_City_17.webp', 'Vice_City_21.webp'] as $imagen) {
                $path = 'juegos/gta-vi/'.$imagen;
                if (is_file(public_path($path))) {
                    $producto->galeria[] = asset($path);
                }
            }
        }

        foreach (preg_split('/\R+/', (string) $producto->imagenes_guardadas, -1, PREG_SPLIT_NO_EMPTY) as $path) {
            $producto->galeria[] = $this->assetPath($path);
        }
        if ($producto->imagen_url) {
            array_unshift($producto->galeria, $producto->imagen_url);
        }
        $producto->galeria = array_values(array_unique(array_filter($producto->galeria)));
        $producto->imagen_url = $producto->imagen_url ?: ($producto->galeria[0] ?? null);

        $variantes = DB::table('producto_variantes as pv')
            ->leftJoin('plataformas as pl', 'pl.id', '=', 'pv.plataforma_id')
            ->leftJoin('ediciones as e', 'e.id', '=', 'pv.edicion_id')
            ->where('pv.producto_id', $productoId)->where('pv.activo', 1)
            ->orderBy('pl.nombre')->orderBy('e.nombre')
            ->get([
                'pv.id', 'pv.nombre_variante', 'pv.sku', 'pv.formato', 'pv.precio', 'pv.fecha_disponibilidad',
                'pl.nombre as plataforma', 'e.nombre as edicion',
            ]);

        $stocks = app(InventarioService::class)->stocksPorVariante($variantes->pluck('id'));
        $preventas = app(InventarioService::class)->preventas($variantes->pluck('id'));

        $precios = $preciosPromocionales->paraVariantes($variantes);
        $variantes->each(function ($variante) use ($precios, $stocks, $preventas) {
            $variante->stock = (int) $stocks->get($variante->id, 0);
            $variante->preventa = $preventas->has($variante->id);
            $variante->disponible = $variante->stock > 0 || $variante->preventa;
            $precio = $precios[$variante->id] ?? ['precio' => (float) $variante->precio, 'precio_original' => (float) $variante->precio, 'promocion' => null, 'vence' => null];
            $variante->precio_original = $precio['precio_original'];
            $variante->precio = $precio['precio'];
            $variante->promocion = $precio['promocion'];
            $variante->vence_promocion = $precio['vence'];
        });

        $generos = DB::table('videojuego_genero as vg')
            ->join('generos as g', 'g.id', '=', 'vg.genero_id')
            ->where('vg.videojuego_id', $producto->videojuego_id)->orderBy('g.nombre')->pluck('g.nombre');
        return view('cliente.videojuegos.show', compact('producto', 'variantes', 'generos'));
    }

    public function index()
    {
        $filtrosPlataforma = ['pc' => 'PC', 'playstation' => 'PlayStation', 'xbox' => 'Xbox', 'nintendo' => 'Nintendo'];
        $plataforma = request('plataforma', 'all');
        if (! array_key_exists($plataforma, $filtrosPlataforma)) {
            $plataforma = 'all';
        }

        $busqueda = trim((string) request('q', ''));
        $generoSeleccionado = filter_var(request('genero'), FILTER_VALIDATE_INT) ?: null;
        $formato = request('formato');
        $esrb = trim((string) request('esrb', ''));
        $soloOfertas = request()->boolean('ofertas');
        $soloNuevos = request()->boolean('nuevos');

        $productos = $this->consultaProductos($plataforma, $filtrosPlataforma, $busqueda, $generoSeleccionado, $formato, $esrb, $soloOfertas, $soloNuevos)
            ->paginate(12)->withQueryString();

        $productos->getCollection()->transform(fn ($producto) => $this->prepararImagen($producto));
        $agotados = app(InventarioService::class)->productosAgotados($productos->pluck('id'));
        $productos->each(function ($producto) use ($agotados) { $producto->agotado = in_array($producto->id, $agotados); });

        if (request()->ajax()) {
            return view('cliente.partials.catalog-results', compact('productos'))->render();
        }

        $destacado = $productos->getCollection()->first();
        if (! $destacado && $busqueda === '' && ! $generoSeleccionado) {
            $destacado = $this->consultaProductos('all', $filtrosPlataforma, 'Grand Theft Auto VI', null, null, '', false, false)->first();
            if ($destacado) {
                $destacado = $this->prepararImagen($destacado);
            }
        }

        $nombresDestacados = [
            'God of War Ragnarök',
            'Grand Theft Auto VI',
            'The Legend of Zelda: Ocarina of Time',
            'Elden Ring',
            'Hollow Knight: Silksong',
            'The Legend of Zelda: Tears of the Kingdom',
        ];
        if ($plataforma !== 'all') {
            $nombresDestacados = match ($plataforma) {
                'nintendo' => ['The Legend of Zelda: Ocarina of Time'],
                'pc' => ['Hollow Knight: Silksong'],
                default => ['Grand Theft Auto VI'],
            };
        } elseif ($generoSeleccionado && $destacado) {
            $nombresDestacados = [$destacado->nombre];
        }

        $heroJuegos = DB::table('productos as p')
            ->join('videojuegos as v', 'v.id', '=', 'p.videojuego_id')
            ->join('producto_variantes as pv', function ($join) {
                $join->on('pv.producto_id', '=', 'p.id')->where('pv.activo', 1);
            })
            ->leftJoin('plataformas as pl', 'pl.id', '=', 'pv.plataforma_id')
            ->leftJoin('promocion_productos as hero_pp', 'hero_pp.producto_variante_id', '=', 'pv.id')
            ->leftJoin('promociones as hero_promo', function ($join) {
                $join->on('hero_promo.id', '=', 'hero_pp.promocion_id')->where('hero_promo.activo', 1)
                    ->where('hero_promo.fecha_inicio', '<=', now())->where('hero_promo.fecha_fin', '>=', now());
            })
            ->where('p.activo', 1)->where('v.activo', 1)->whereIn('p.nombre', $nombresDestacados)
            ->groupBy('p.id', 'p.nombre', 'p.descripcion', 'p.imagen', 'p.videojuego_id', 'v.descripcion', 'v.portada', 'v.trailer', 'v.es_preventa')
            ->orderByRaw('FIELD(p.nombre, '.implode(',', array_fill(0, count($nombresDestacados), '?')).')', $nombresDestacados)
            ->get([
                'p.id', 'p.nombre',
                DB::raw("COALESCE(NULLIF(v.descripcion, ''), p.descripcion) as descripcion"),
                DB::raw("COALESCE(NULLIF(v.portada, ''), NULLIF(p.imagen, '')) as imagen"),
                'p.videojuego_id', 'v.trailer', 'v.es_preventa',
                DB::raw('MIN(CASE WHEN hero_promo.id IS NULL THEN pv.precio WHEN hero_promo.tipo_descuento = 1 THEN pv.precio * (1 - hero_promo.valor_descuento / 100) ELSE GREATEST(0, pv.precio - hero_promo.valor_descuento) END) as precio'),
                DB::raw('MIN(pv.precio) as precio_original'),
                DB::raw('MAX(CASE WHEN hero_promo.id IS NULL THEN 0 ELSE 1 END) as en_oferta'),
                DB::raw('MAX(CASE WHEN pv.formato = 1 THEN 1 ELSE 0 END) as tiene_fisico'),
                DB::raw("GROUP_CONCAT(DISTINCT pl.nombre ORDER BY pl.nombre SEPARATOR ' · ') as plataformas"),
            ])->map(fn ($juego) => $this->prepararImagen($juego))->values();

        $generoDestacado = $generoSeleccionado
            ? DB::table('generos')->where('id', $generoSeleccionado)->value('nombre')
            : null;

        return view('cliente.index', compact(
            'busqueda', 'destacado', 'filtrosPlataforma',
            'heroJuegos', 'generoDestacado', 'generoSeleccionado', 'plataforma',
            'productos', 'formato', 'esrb', 'soloOfertas', 'soloNuevos'
        ));
    }

    public function catalogo()
    {
        $filtros = request()->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'plataforma' => ['nullable', 'in:all,pc,playstation,xbox,nintendo'],
            'categoria' => ['nullable', 'integer', 'exists:categorias,id'],
            'genero' => ['nullable', 'integer', 'exists:generos,id'],
            'desarrollador' => ['nullable', 'integer', 'exists:desarrolladores,id'],
            'formato' => ['nullable', 'in:1,2'],
            'esrb' => ['nullable', 'string', 'exists:clasificaciones_esrb,codigo'],
            'ofertas' => ['nullable', 'boolean'],
            'nuevos' => ['nullable', 'boolean'],
            'preventa' => ['nullable', 'boolean'],
            'page' => ['nullable', 'integer', 'min:1'],
        ]);

        session()->put('gamingstore.catalog_url', request()->fullUrl());
        $filtrosPlataforma = ['pc' => 'PC', 'playstation' => 'PlayStation', 'xbox' => 'Xbox', 'nintendo' => 'Nintendo'];
        $plataforma = $filtros['plataforma'] ?? 'all';
        $busqueda = trim($filtros['q'] ?? '');
        $generoSeleccionado = $filtros['genero'] ?? null;
        $categoriaSeleccionada = $filtros['categoria'] ?? null;
        $desarrolladorSeleccionado = $filtros['desarrollador'] ?? null;
        $formato = $filtros['formato'] ?? null;
        $esrb = $filtros['esrb'] ?? '';
        $soloOfertas = request()->boolean('ofertas');
        $soloNuevos = request()->boolean('nuevos');
        $soloPreventas = request()->boolean('preventa');

        $productos = $this->consultaProductos($plataforma, $filtrosPlataforma, $busqueda, $generoSeleccionado, $formato, $esrb, $soloOfertas, $soloNuevos, $categoriaSeleccionada, $desarrolladorSeleccionado, $soloPreventas)
            ->paginate(12)->withQueryString();
        $productos->getCollection()->transform(fn ($producto) => $this->prepararImagen($producto));
        $agotados = app(InventarioService::class)->productosAgotados($productos->pluck('id'));
        $productos->each(function ($producto) use ($agotados) { $producto->agotado = in_array($producto->id, $agotados); });
        $categorias = DB::table('categorias')->where('activo', 1)->orderBy('nombre')->get(['id', 'nombre']);
        $generos = DB::table('generos')->orderBy('nombre')->get(['id', 'nombre']);
        $desarrolladores = DB::table('desarrolladores')->orderBy('nombre')->get(['id', 'nombre']);
        $clasificaciones = DB::table('clasificaciones_esrb')->orderBy('codigo')->get(['codigo', 'nombre']);

        return view('cliente.catalogo', compact(
            'productos', 'filtrosPlataforma', 'plataforma', 'busqueda', 'generos', 'generoSeleccionado',
            'categorias', 'categoriaSeleccionada', 'desarrolladores', 'desarrolladorSeleccionado',
            'clasificaciones', 'formato', 'esrb', 'soloOfertas', 'soloNuevos', 'soloPreventas'
        ));
    }

    private function consultaProductos(string $plataforma, array $filtrosPlataforma, string $busqueda, ?int $genero, ?string $formato, string $esrb, bool $ofertas, bool $nuevos, ?int $categoria = null, ?int $desarrollador = null, bool $preventa = false): Builder
    {
        $query = DB::table('productos as p')
            ->join('producto_variantes as pv', function ($join) {
                $join->on('pv.producto_id', '=', 'p.id')->where('pv.activo', 1);
            })
            ->leftJoin('videojuegos as v', 'v.id', '=', 'p.videojuego_id')
            ->leftJoin('clasificaciones_esrb as er', 'er.id', '=', 'v.clasificacion_esrb_id')
            ->leftJoin('videojuego_genero as vg', 'vg.videojuego_id', '=', 'p.videojuego_id')
            ->leftJoin('plataformas as pl', 'pl.id', '=', 'pv.plataforma_id')
            ->leftJoin('promocion_productos as pp', 'pp.producto_variante_id', '=', 'pv.id')
            ->leftJoin('promociones as promo', function ($join) {
                $join->on('promo.id', '=', 'pp.promocion_id')->where('promo.activo', 1)
                    ->where('promo.fecha_inicio', '<=', now())->where('promo.fecha_fin', '>=', now());
            })
            ->where('p.activo', 1)
            ->where(fn ($q) => $q->whereNull('v.id')->orWhere('v.activo', 1))
            ->groupBy('p.id', 'p.nombre', 'p.descripcion', 'p.imagen', 'p.videojuego_id', 'v.trailer', 'v.portada', 'v.fecha_lanzamiento', 'er.codigo');

        if ($categoria) {
            $query->where('p.categoria_id', $categoria);
        }
        if ($desarrollador) {
            $query->whereExists(function ($sub) use ($desarrollador) {
                $sub->selectRaw('1')->from('videojuego_desarrollador as vd')
                    ->whereColumn('vd.videojuego_id', 'p.videojuego_id')->where('vd.desarrollador_id', $desarrollador);
            });
        }
        if ($preventa) {
            $query->where('v.es_preventa', 1);
        }
        if ($plataforma !== 'all') {
            $prefix = $filtrosPlataforma[$plataforma];
            $query->whereExists(function ($sub) use ($prefix) {
                $sub->selectRaw('1')->from('producto_variantes as filtro_variante')
                    ->join('plataformas as filtro_plataforma', 'filtro_plataforma.id', '=', 'filtro_variante.plataforma_id')
                    ->whereColumn('filtro_variante.producto_id', 'p.id')->where('filtro_variante.activo', 1)
                    ->where('filtro_plataforma.nombre', 'like', $prefix === 'PC' ? 'PC' : $prefix.'%');
            });
        }
        if ($genero) {
            $query->whereExists(function ($sub) use ($genero) {
                $sub->selectRaw('1')->from('videojuego_genero as filtro_genero')
                    ->whereColumn('filtro_genero.videojuego_id', 'p.videojuego_id')->where('filtro_genero.genero_id', $genero);
            });
        }
        if ($formato !== null && in_array($formato, ['1', '2'], true)) {
            $query->where('pv.formato', (int) $formato);
        }
        if ($esrb !== '') {
            $query->where('er.codigo', $esrb);
        }
        if ($ofertas) {
            $query->whereNotNull('promo.id');
        }
        if ($nuevos) {
            $query->whereNotNull('v.id')->where('v.fecha_lanzamiento', '>=', now()->subDays(90)->toDateString());
        }
        if ($busqueda !== '') {
            $termino = mb_strtolower($busqueda);
            $aliasJuego = AliasBusquedaCatalogo::VIDEOJUEGOS[$termino] ?? null;
            $aliasProducto = AliasBusquedaCatalogo::PRODUCTOS[$termino] ?? null;

            $query->where(function ($where) use ($busqueda, $aliasJuego, $aliasProducto) {
                $where->where('p.nombre', 'like', '%'.$busqueda.'%')
                    ->orWhere('p.descripcion', 'like', '%'.$busqueda.'%')
                    ->orWhere('v.descripcion', 'like', '%'.$busqueda.'%');

                if ($aliasJuego !== null) {
                    $where->orWhere('p.nombre', 'like', $aliasJuego.'%')
                        ->orWhere('v.nombre', 'like', $aliasJuego.'%');
                }

                if ($aliasProducto !== null) {
                    $likeAlias = '%'.$aliasProducto.'%';
                    $where->orWhere('p.nombre', 'like', $likeAlias)
                        ->orWhere('p.descripcion', 'like', $likeAlias)
                        ->orWhere('pl.nombre', 'like', $likeAlias);
                }
            });
        }

        return $query->orderBy('p.nombre')->select([
            'p.id', 'p.nombre', 'p.descripcion', 'p.videojuego_id', 'v.trailer', 'v.portada', 'er.codigo as clasificacion',
            DB::raw("COALESCE(NULLIF(v.portada, ''), NULLIF(p.imagen, '')) as imagen"),
            DB::raw('MIN(CASE WHEN promo.id IS NULL THEN pv.precio WHEN promo.tipo_descuento = 1 THEN pv.precio * (1 - promo.valor_descuento / 100) ELSE GREATEST(0, pv.precio - promo.valor_descuento) END) as precio'),
            DB::raw('MIN(pv.precio) as precio_original'),
            DB::raw('MAX(CASE WHEN promo.id IS NULL THEN 0 ELSE 1 END) as en_oferta'),
            DB::raw("GROUP_CONCAT(DISTINCT pl.nombre ORDER BY pl.nombre SEPARATOR ' · ') as plataformas"),
            DB::raw("GROUP_CONCAT(DISTINCT CASE WHEN pv.formato = 2 THEN 'Digital' ELSE 'Físico' END ORDER BY pv.formato SEPARATOR ' · ') as formatos"),
            DB::raw("GROUP_CONCAT(DISTINCT vg.genero_id ORDER BY vg.genero_id SEPARATOR ',') as genero_ids"),
        ]);
    }

    private function prepararImagen(object $producto): object
    {
        $producto->imagen_url = $this->assetPath($producto->imagen ?? null);
        $producto->trailer_embed_url = $this->trailerEmbedUrl($producto->trailer ?? null, $producto->nombre ?? null);
        $platforms = mb_strtolower((string) ($producto->plataformas ?? ''));
        $producto->platform_codes = collect([
            'pc' => str_contains($platforms, 'pc'),
            'playstation' => str_contains($platforms, 'playstation'),
            'xbox' => str_contains($platforms, 'xbox'),
            'nintendo' => str_contains($platforms, 'nintendo'),
        ])->filter()->keys()->implode(' ');

        return $producto;
    }

    private function assetPath(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        return asset(ltrim($path, '/'));
    }

    private function trailerEmbedUrl(?string $trailer, ?string $gameName = null): ?string
    {
        $trailer ??= isset($gameName) ? match ($gameName) {
            'The Legend of Zelda: Tears of the Kingdom' => 'https://www.youtube.com/watch?v=uHGShqcAHlQ',
            'Super Mario Bros. Wonder' => 'https://www.youtube.com/watch?v=XvQNlGKNC6o',
            'Mario Kart 8 Deluxe' => 'https://www.youtube.com/watch?v=tKlRN2YpxRE',
            'Elden Ring' => 'https://www.youtube.com/watch?v=qqiC88f9ogU',
            'Dark Souls III' => 'https://www.youtube.com/watch?v=cWBwFhUv1-8',
            'Sekiro: Shadows Die Twice' => 'https://www.youtube.com/watch?v=rXMX4YJ7Lks',
            'Cyberpunk 2077' => 'https://www.youtube.com/watch?v=UnA7tepsc7s',
            'The Witcher 3: Wild Hunt' => 'https://www.youtube.com/watch?v=ehjJ614QfeM',
            'Red Dead Redemption 2' => 'https://www.youtube.com/watch?v=eaW0tYpxyp0',
            'Grand Theft Auto V' => 'https://www.youtube.com/watch?v=hvoD7ehZPcM',
            'God of War Ragnarök' => 'https://www.youtube.com/watch?v=g1wr0DfV73E',
            'Marvel’s Spider-Man 2' => 'https://www.youtube.com/watch?v=9fVYKsEmuRo',
            'Horizon Forbidden West' => 'https://www.youtube.com/watch?v=WpgXz5Z9v-U',
            'Ghost of Tsushima Director’s Cut' => 'https://www.youtube.com/watch?v=sc4_dXjkCl8',
            'Forza Horizon 5' => 'https://www.youtube.com/watch?v=Rv7xLt5yNsM',
            'Halo Infinite' => 'https://www.youtube.com/watch?v=PyMlV5_HRWk',
            'Gears 5' => 'https://www.youtube.com/watch?v=q_Qi14S4Djw',
            'Resident Evil 4' => 'https://www.youtube.com/watch?v=eR1jueJOXPo',
            'Resident Evil Village' => 'https://www.youtube.com/watch?v=QKocYiRHYlI',
            'Street Fighter 6' => 'https://www.youtube.com/watch?v=4EnsDg6DCTE',
            'Final Fantasy VII Remake Intergrade' => 'https://www.youtube.com/watch?v=ERgrFVhL-n4',
            'Final Fantasy XVI' => 'https://www.youtube.com/watch?v=aPT26Dd3OzE',
            'Baldur’s Gate 3' => 'https://www.youtube.com/watch?v=1T22wNvoNiU',
            'Hogwarts Legacy' => 'https://www.youtube.com/watch?v=hyjWaEBZ6TI',
            'Mortal Kombat 1' => 'https://www.youtube.com/watch?v=MYa7L4jp11E',
            'Hollow Knight' => 'https://www.youtube.com/watch?v=UAO2urG23S4',
            'Hollow Knight: Silksong' => 'https://www.youtube.com/watch?v=6XGeJwsUP9c',
            'Dead Cells' => 'https://www.youtube.com/watch?v=RvGaSPTcTxc',
            'The Legend of Zelda: Ocarina of Time' => 'https://www.youtube.com/watch?v=8v8eDMh1o3g',
            'Grand Theft Auto VI' => 'https://www.youtube.com/watch?v=QdBZY2fkU-0',
            default => null,
        } : null;

        if (! $trailer || ! preg_match('~(?:youtube\\.com/(?:watch\\?v=|embed/)|youtu\\.be/)([A-Za-z0-9_-]{11})~', $trailer, $matches)) {
            return null;
        }

        return 'https://www.youtube-nocookie.com/embed/'.$matches[1].'?rel=0';
    }
}
