<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductoVarianteRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductosVariantesController extends Controller
{
    public function index(Request $request)
    {
        $buscar = trim((string) $request->query('buscar', ''));
        $variantes = DB::table('producto_variantes as pv')
            ->join('productos as p', 'p.id', '=', 'pv.producto_id')
            ->leftJoin('plataformas as pl', 'pl.id', '=', 'pv.plataforma_id')
            ->leftJoin('ediciones as e', 'e.id', '=', 'pv.edicion_id')
            ->select('pv.*', 'p.nombre as producto', 'pl.nombre as plataforma', 'e.nombre as edicion')
            ->when($buscar !== '', function ($query) use ($buscar) {
                $like = '%'.addcslashes($buscar, '%_\\').'%';
                $query->where(function ($filtro) use ($like) {
                    $filtro->where('p.nombre', 'like', $like)
                        ->orWhere('pv.sku', 'like', $like)
                        ->orWhere('pl.nombre', 'like', $like)
                        ->orWhere('e.nombre', 'like', $like);
                });
            })
            ->orderByDesc('pv.id')->paginate(15)->withQueryString();

        return view('admin.variantes.index', compact('variantes'));
    }

    public function create(Request $request)
    {
        $productoSeleccionado = $request->integer('producto_id');
        $productos = DB::table('productos')->where('activo', 1)
            ->when($productoSeleccionado, fn ($query) => $query->orWhere('id', $productoSeleccionado))
            ->orderBy('nombre')->get();
        $plataformas = DB::table('plataformas')->where('activo', 1)->orderBy('nombre')->get();
        $ediciones = DB::table('ediciones as e')->join('videojuegos as v', 'v.id', '=', 'e.videojuego_id')->orderBy('v.nombre')->orderBy('e.nombre')->get(['e.id', 'e.nombre', 'e.videojuego_id', 'v.nombre as videojuego']);
        return view('admin.variantes.create', compact('productos', 'plataformas', 'ediciones', 'productoSeleccionado'));
    }

    public function store(ProductoVarianteRequest $request)
    {
        $datos = $request->validated();
        $datos['sku'] = trim((string) ($datos['sku'] ?? ''));

        if ($datos['sku'] === '') {
            $producto = DB::table('productos as p')
                ->leftJoin('videojuegos as v', 'v.id', '=', 'p.videojuego_id')
                ->where('p.id', $datos['producto_id'])
                ->first(['p.nombre', 'v.nombre as videojuego']);
            $plataforma = !empty($datos['plataforma_id'])
                ? DB::table('plataformas')->where('id', $datos['plataforma_id'])->value('nombre')
                : 'GENERAL';
            $edicion = !empty($datos['edicion_id'])
                ? DB::table('ediciones')->where('id', $datos['edicion_id'])->value('nombre')
                : null;

            $partes = [
                'GS',
                Str::upper(Str::slug($producto->videojuego ?: $producto->nombre)),
                Str::upper(Str::slug($plataforma)),
            ];
            if ($edicion) {
                $partes[] = Str::upper(Str::slug($edicion));
            }
            $partes[] = $datos['formato'] == 1 ? 'FISICO' : 'DIGITAL';

            $base = substr(implode('-', array_filter($partes)), 0, 72);
            $datos['sku'] = $base;
            $sufijo = 2;
            while (DB::table('producto_variantes')->where('sku', $datos['sku'])->exists()) {
                $datos['sku'] = substr($base, 0, 79 - strlen((string) $sufijo)).'-'.$sufijo++;
            }
        }

        $id = DB::table('producto_variantes')->insertGetId($datos);
        return redirect()->route('admin.variantes.edit', $id)->with('success', 'Variante creada correctamente.');
    }

    public function edit(int $variante)
    {
        $variante = DB::table('producto_variantes')->where('id', $variante)->firstOrFail();
        $productos = DB::table('productos')->orderBy('nombre')->get();
        $plataformas = DB::table('plataformas')->orderBy('nombre')->get();
        $ediciones = DB::table('ediciones as e')->join('videojuegos as v', 'v.id', '=', 'e.videojuego_id')->orderBy('v.nombre')->orderBy('e.nombre')->get(['e.id', 'e.nombre', 'e.videojuego_id', 'v.nombre as videojuego']);
        return view('admin.variantes.edit', compact('variante', 'productos', 'plataformas', 'ediciones'));
    }

    public function update(ProductoVarianteRequest $request, int $variante)
    {
        $datos = $request->validated();

        DB::table('producto_variantes')->where('id', $variante)->update($datos);
        return redirect()->route('admin.variantes.edit', $variante)->with('success', 'Variante actualizada correctamente.');
    }

    public function destroy(int $variante)
    {
        DB::table('producto_variantes')->where('id', $variante)->update(['activo' => 0]);

        return redirect()->route('admin.variantes.index')->with('success', 'Variante desactivada correctamente.');
    }

    public function toggleStatus(int $variante)
    {
        $registro = DB::table('producto_variantes')->where('id', $variante)->firstOrFail();
        $activo = $registro->activo ? 0 : 1;

        DB::table('producto_variantes')->where('id', $variante)->update(['activo' => $activo]);

        return redirect()->route('admin.variantes.index')->with(
            'success',
            $activo ? 'Variante activada correctamente.' : 'Variante desactivada correctamente.'
        );
    }
}
