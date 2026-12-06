<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Services\PrecioPromocionalService;
use App\Services\InventarioService;
use App\Support\AliasBusquedaCatalogo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CatalogoVideojuegosController extends Controller
{
    public function index(Request $request, PrecioPromocionalService $precios)
    {
        $filtros = $request->validate([
            'q' => ['sometimes', 'string', 'max:100'],
            'plataforma' => ['sometimes', 'string', 'in:all,pc,playstation,xbox,nintendo'],
            'genero' => ['sometimes', 'integer', 'exists:generos,id'],
            'categoria' => ['sometimes', 'integer', 'exists:categorias,id'],
            'desarrollador' => ['sometimes', 'integer', 'exists:desarrolladores,id'],
            'formato' => ['sometimes', 'integer', 'in:1,2'],
            'esrb' => ['sometimes', 'string', 'exists:clasificaciones_esrb,codigo'],
            'ofertas' => ['sometimes', 'boolean'],
            'nuevos' => ['sometimes', 'boolean'],
            'preventa' => ['sometimes', 'boolean'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:50'],
            'page' => ['sometimes', 'integer', 'min:1'],
        ]);
        $consulta = DB::table('productos as p')
            ->leftJoin('videojuegos as v', 'v.id', '=', 'p.videojuego_id')
            ->leftJoin('clasificaciones_esrb as er', 'er.id', '=', 'v.clasificacion_esrb_id')
            ->where('p.activo', 1)
            ->whereExists(function ($sub) {
                $sub->selectRaw('1')
                    ->from('producto_variantes as pv')
                    ->whereColumn('pv.producto_id', 'p.id')
                    ->where('pv.activo', 1);
            });
        $consulta->where(function ($q) {
            $q->whereNull('v.id')->orWhere('v.activo', 1);
        });
        if (! empty($filtros['categoria'])) {
            $consulta->where('p.categoria_id', $filtros['categoria']);
        }
        if (! empty($filtros['desarrollador'])) {
            $consulta->whereExists(function ($sub) use ($filtros) {
                $sub->selectRaw('1')->from('videojuego_desarrollador as vd')
                    ->whereColumn('vd.videojuego_id', 'v.id')->where('vd.desarrollador_id', $filtros['desarrollador']);
            });
        }
        if (! empty($filtros['preventa'])) {
            $consulta->where('v.es_preventa', 1);
        }
        if (! empty($filtros['q'])) {
            $buscar = trim($filtros['q']);
            $termino = '%' . addcslashes($buscar, '%_\\') . '%';
            $aliasJuego = AliasBusquedaCatalogo::VIDEOJUEGOS[mb_strtolower($buscar)] ?? null;
            $aliasProducto = AliasBusquedaCatalogo::PRODUCTOS[mb_strtolower($buscar)] ?? null;
            $aliasPlataforma = AliasBusquedaCatalogo::PLATAFORMAS[mb_strtolower($buscar)] ?? null;

            $consulta->where(function ($q) use ($termino, $aliasJuego, $aliasProducto, $aliasPlataforma) {
                $q->where('p.nombre', 'like', $termino)
                    ->orWhere('p.descripcion', 'like', $termino)
                    ->orWhere('v.descripcion', 'like', $termino);

                if ($aliasJuego !== null) {
                    $q->orWhere('p.nombre', 'like', $aliasJuego . '%')
                        ->orWhere('v.nombre', 'like', $aliasJuego . '%');
                }

                if ($aliasProducto !== null) {
                    $likeAlias = '%' . $aliasProducto . '%';
                    $q->orWhere('p.nombre', 'like', $likeAlias)
                        ->orWhere('p.descripcion', 'like', $likeAlias);
                }

                if ($aliasPlataforma !== null) {
                    $q->orWhereExists(function ($sub) use ($aliasPlataforma) {
                        $sub->selectRaw('1')->from('producto_variantes as filtro_variante')
                            ->join('plataformas as filtro_plataforma', 'filtro_plataforma.id', '=', 'filtro_variante.plataforma_id')
                            ->whereColumn('filtro_variante.producto_id', 'p.id')
                            ->where('filtro_variante.activo', 1)
                            ->where('filtro_plataforma.nombre', 'like', $aliasPlataforma . '%');
                    });
                }
            });
        }
        if (! empty($filtros['plataforma']) && $filtros['plataforma'] !== 'all') {
            $prefijoPlataforma = [
                'pc' => 'PC',
                'playstation' => 'PlayStation',
                'xbox' => 'Xbox',
                'nintendo' => 'Nintendo',
            ][$filtros['plataforma']];
            $consulta->whereExists(function ($sub) use ($prefijoPlataforma) {
                $sub->selectRaw('1')->from('producto_variantes as pv')
                    ->join('plataformas as pl', 'pl.id', '=', 'pv.plataforma_id')
                    ->whereColumn('pv.producto_id', 'p.id')->where('pv.activo', 1)
                    ->where('pl.nombre', 'like', $prefijoPlataforma . '%');
            });
        }
        if (! empty($filtros['genero'])) {
            $consulta->whereExists(function ($sub) use ($filtros) {
                $sub->selectRaw('1')->from('videojuego_genero as vg')
                    ->whereColumn('vg.videojuego_id', 'v.id')
                    ->where('vg.genero_id', $filtros['genero']);
            });
        }
        if (! empty($filtros['formato'])) {
            $consulta->whereExists(function ($sub) use ($filtros) {
                $sub->selectRaw('1')->from('producto_variantes as pv')
                    ->whereColumn('pv.producto_id', 'p.id')->where('pv.activo', 1)
                    ->where('pv.formato', $filtros['formato']);
            });
        }
        if (! empty($filtros['esrb'])) {
            $consulta->where('er.codigo', $filtros['esrb']);
        }
        if (! empty($filtros['ofertas'])) {
            $consulta->whereExists(function ($sub) {
                $sub->selectRaw('1')->from('promocion_productos as pp')
                    ->join('producto_variantes as pv', 'pv.id', '=', 'pp.producto_variante_id')
                    ->join('promociones as promo', 'promo.id', '=', 'pp.promocion_id')
                    ->whereColumn('pv.producto_id', 'p.id')->where('pv.activo', 1)
                    ->where('promo.activo', 1)->where('promo.fecha_inicio', '<=', now())
                    ->where('promo.fecha_fin', '>=', now());
            });
        }
        if (! empty($filtros['nuevos'])) {
            $consulta->whereNotNull('v.id')
                ->where('v.fecha_lanzamiento', '>=', now()->subDays(90)->toDateString());
        }
        $pagina = $consulta->select([
            'p.id', 'p.nombre', 'p.descripcion', 'p.imagen', 'p.videojuego_id',
            'v.portada', 'v.trailer', 'v.fecha_lanzamiento', 'v.es_preventa',
        ])->orderBy('p.nombre')->paginate($filtros['per_page'] ?? 12);
        $productos = $pagina->getCollection();
        $ids = $productos->pluck('id');
        $variantes = DB::table('producto_variantes as pv')
            ->leftJoin('plataformas as pl', 'pl.id', '=', 'pv.plataforma_id')
            ->whereIn('pv.producto_id', $ids)->where('pv.activo', 1)
            ->get([
                'pv.id', 'pv.producto_id', 'pv.sku', 'pv.nombre_variante',
                'pv.formato', 'pv.precio', 'pv.fecha_disponibilidad',
                'pl.id as plataforma_id', 'pl.nombre as plataforma',
            ]);
        $this->agregarDisponibilidad($variantes);
        $precios = $precios->paraVariantes($variantes);
        $variantesPorProducto = $variantes->groupBy('producto_id')->map(
            fn ($filas) => $filas->map(fn ($variante) => $this->formatearVariante(
                $variante,
                $precios[$variante->id] ?? [
                    'precio' => (float) $variante->precio,
                    'precio_original' => (float) $variante->precio,
                    'promocion' => null,
                    'vence' => null,
                ]
            ))->values()
        );
        $datos = $productos->map(function ($producto) use ($variantesPorProducto) {
            $opciones = $variantesPorProducto->get($producto->id, collect());
            $plataformas = $opciones->pluck('plataforma.nombre')->filter()->unique()->values();
            $formatos = $opciones->pluck('formato')->filter()->unique()->values();
            return [
                'id' => $producto->id,
                'videojuego_id' => $producto->videojuego_id,
                'nombre' => $producto->nombre,
                'descripcion' => $producto->descripcion,
                'imagen_url' => $this->imagenUrl($producto->portada ?: $producto->imagen),
                'trailer_embed_url' => $producto->videojuego_id ? $this->trailerEmbedUrl($producto->trailer) : null,
                'fecha_lanzamiento' => $producto->fecha_lanzamiento,
                'es_preventa' => (bool) $producto->es_preventa,
                'precio' => $opciones->min('precio'),
                'precio_original' => $opciones->min('precio_original'),
                'en_oferta' => $opciones->contains(fn ($opcion) => $opcion['promocion'] !== null),
                'agotado' => ! $opciones->contains('disponible', true),
                'plataformas' => $plataformas->join(' · '),
                'formatos' => $formatos->join(' · '),
                'variantes' => $opciones,
            ];
        })->values();
        return response()->json([
            'data' => $datos,
            'meta' => [
                'current_page' => $pagina->currentPage(),
                'last_page' => $pagina->lastPage(),
                'per_page' => $pagina->perPage(),
                'total' => $pagina->total(),
            ],
        ]);
    }
    public function show(int $productoId, PrecioPromocionalService $precios)
    {
        $producto = DB::table('productos as p')
            ->join('videojuegos as v', 'v.id', '=', 'p.videojuego_id')
            ->where('p.id', $productoId)->where('p.activo', 1)->where('v.activo', 1)
            ->first([
                'p.id', 'p.nombre', 'p.descripcion', 'p.imagen',
                'v.id as videojuego_id', 'v.portada', 'v.trailer',
                'v.fecha_lanzamiento', 'v.requisitos_tecnicos', 'v.es_preventa',
            ]);
        if (! $producto) {
            return response()->json(['message' => 'Videojuego no encontrado.'], 404);
        }
        $variantes = DB::table('producto_variantes as pv')
            ->leftJoin('plataformas as pl', 'pl.id', '=', 'pv.plataforma_id')
            ->where('pv.producto_id', $productoId)->where('pv.activo', 1)
            ->orderBy('pl.nombre')->orderBy('pv.precio')
            ->get([
                'pv.id', 'pv.sku', 'pv.nombre_variante', 'pv.formato',
                'pv.precio', 'pv.fecha_disponibilidad',
                'pl.id as plataforma_id', 'pl.nombre as plataforma',
            ]);
        if ($variantes->isEmpty()) {
            return response()->json(['message' => 'Videojuego no encontrado.'], 404);
        }
        $this->agregarDisponibilidad($variantes);
        $preciosPorVariante = $precios->paraVariantes($variantes);
        $opciones = $variantes->map(fn ($variante) => $this->formatearVariante(
            $variante,
            $preciosPorVariante[$variante->id]
        ))->values();
        return response()->json([
            'data' => [
                'id' => $producto->id,
                'videojuego_id' => $producto->videojuego_id,
                'nombre' => $producto->nombre,
                'descripcion' => $producto->descripcion,
                'imagen_url' => $this->imagenUrl($producto->portada ?: $producto->imagen),
                'trailer' => $producto->trailer,
                'fecha_lanzamiento' => $producto->fecha_lanzamiento,
                'requisitos_tecnicos' => $producto->requisitos_tecnicos,
                'es_preventa' => (bool) $producto->es_preventa,
                'variantes' => $opciones,
            ],
        ]);
    }
    private function formatearVariante(object $variante, array $precio): array
    {
        return [
            'id' => $variante->id,
            'sku' => $variante->sku,
            'nombre' => $variante->nombre_variante,
            'plataforma' => $variante->plataforma_id
                ? ['id' => $variante->plataforma_id, 'nombre' => $variante->plataforma]
                : null,
            'formato' => (int) $variante->formato === 2 ? 'Digital' : 'Físico',
            'precio' => $precio['precio'],
            'precio_original' => $precio['precio_original'],
            'promocion' => $precio['promocion'] ? [
                'nombre' => $precio['promocion'],
                'vence' => $precio['vence'],
            ] : null,
            'fecha_disponibilidad' => $variante->fecha_disponibilidad,
            'stock' => $variante->stock,
            'disponible' => $variante->disponible,
        ];
    }

    private function agregarDisponibilidad($variantes): void
    {
        $stocks = app(InventarioService::class)->stocksPorVariante($variantes->pluck('id'));
        $preventas = app(InventarioService::class)->preventas($variantes->pluck('id'));
        foreach ($variantes as $variante) {
            $variante->stock = (int) $stocks->get($variante->id, 0);
            $variante->disponible = $variante->stock > 0 || $preventas->has($variante->id);
        }
    }
    private function imagenUrl(?string $path): ?string
    {
        if (! $path) return null;
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) return $path;
        return asset(ltrim($path, '/'));
    }

    private function trailerEmbedUrl(?string $trailer): ?string
    {
        if (! $trailer || ! preg_match('~(?:youtube\.com/(?:watch\?v=|embed/)|youtu\.be/)([A-Za-z0-9_-]{11})~', $trailer, $matches)) {
            return null;
        }

        return 'https://www.youtube-nocookie.com/embed/' . $matches[1] . '?rel=0';
    }

}
