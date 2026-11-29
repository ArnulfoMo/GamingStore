<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductosVariantesController extends Controller
{
    public function index()
    {
        $variantes = DB::table('producto_variantes as pv')
            ->join('productos as p', 'p.id', '=', 'pv.producto_id')
            ->leftJoin('plataformas as pl', 'pl.id', '=', 'pv.plataforma_id')
            ->leftJoin('ediciones as e', 'e.id', '=', 'pv.edicion_id')
            ->select('pv.*', 'p.nombre as producto', 'pl.nombre as plataforma', 'e.nombre as edicion')
            ->orderByDesc('pv.id')->paginate(15);

        return view('admin.variantes.index', compact('variantes'));
    }

    public function create()
    {
        $productos = DB::table('productos')->where('activo', 1)->orderBy('nombre')->get();
        $plataformas = DB::table('plataformas')->where('activo', 1)->orderBy('nombre')->get();
        $ediciones = DB::table('ediciones as e')->join('videojuegos as v', 'v.id', '=', 'e.videojuego_id')->orderBy('v.nombre')->orderBy('e.nombre')->get(['e.id', 'e.nombre', 'v.nombre as videojuego']);
        return view('admin.variantes.create', compact('productos', 'plataformas', 'ediciones'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'producto_id' => 'required|exists:productos,id',
            'plataforma_id' => 'nullable|exists:plataformas,id',
            'edicion_id' => 'nullable|exists:ediciones,id',
            'sku' => 'required|string|max:80|unique:producto_variantes,sku',
            'codigo_barras' => 'nullable|string|max:100',
            'nombre_variante' => 'nullable|string|max:150',
            'formato' => 'required|integer|in:1,2',
            'precio' => 'required|numeric|min:0',
            'fecha_disponibilidad' => 'nullable|date',
            'activo' => 'required|integer|in:0,1',
        ]);

        $id = DB::table('producto_variantes')->insertGetId($datos);
        return redirect()->route('admin.variantes.edit', $id)->with('success', 'Variante creada correctamente.');
    }

    public function edit(int $variante)
    {
        $variante = DB::table('producto_variantes')->where('id', $variante)->firstOrFail();
        $productos = DB::table('productos')->orderBy('nombre')->get();
        $plataformas = DB::table('plataformas')->orderBy('nombre')->get();
        $ediciones = DB::table('ediciones as e')->join('videojuegos as v', 'v.id', '=', 'e.videojuego_id')->orderBy('v.nombre')->orderBy('e.nombre')->get(['e.id', 'e.nombre', 'v.nombre as videojuego']);
        return view('admin.variantes.edit', compact('variante', 'productos', 'plataformas', 'ediciones'));
    }

    public function update(Request $request, int $variante)
    {
        $datos = $request->validate([
            'producto_id' => 'required|exists:productos,id',
            'plataforma_id' => 'nullable|exists:plataformas,id',
            'edicion_id' => 'nullable|exists:ediciones,id',
            'sku' => 'required|string|max:80|unique:producto_variantes,sku,'.$variante,
            'codigo_barras' => 'nullable|string|max:100',
            'nombre_variante' => 'nullable|string|max:150',
            'formato' => 'required|integer|in:1,2',
            'precio' => 'required|numeric|min:0',
            'fecha_disponibilidad' => 'nullable|date',
            'activo' => 'required|integer|in:0,1',
        ]);

        DB::table('producto_variantes')->where('id', $variante)->update($datos);
        return redirect()->route('admin.variantes.edit', $variante)->with('success', 'Variante actualizada correctamente.');
    }

    public function destroy(int $variante)
    {
        $vinculada = DB::table('inventario')->where('producto_variante_id', $variante)->exists()
            || DB::table('promocion_productos')->where('producto_variante_id', $variante)->exists()
            || DB::table('detalle_ventas')->where('producto_variante_id', $variante)->exists()
            || DB::table('detalle_compras')->where('producto_variante_id', $variante)->exists();

        if ($vinculada) {
            DB::table('producto_variantes')->where('id', $variante)->update(['activo' => 0]);
            return redirect()->route('admin.variantes.index')->with('success', 'La variante tenía registros relacionados y fue desactivada.');
        }

        DB::table('producto_variantes')->where('id', $variante)->delete();
        return redirect()->route('admin.variantes.index')->with('success', 'Variante eliminada correctamente.');
    }
}
