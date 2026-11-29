<?php

namespace App\Http\Controllers;

use App\Models\Productos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductosController extends Controller
{
    public function index()
    {
        $resumenVariantes = DB::table('producto_variantes')
            ->where('activo', 1)
            ->select('producto_id', DB::raw('MIN(sku) as sku'), DB::raw('MIN(precio) as precio'))
            ->groupBy('producto_id');

        $productos = DB::table('productos as p')
            ->leftJoin('categorias as c', 'c.id', '=', 'p.categoria_id')
            ->leftJoinSub($resumenVariantes, 'resumen_variantes', 'resumen_variantes.producto_id', '=', 'p.id')
            ->whereNull('p.videojuego_id')
            ->select('p.*', 'c.nombre as categoria_nombre', 'resumen_variantes.sku', 'resumen_variantes.precio')
            ->orderByDesc('p.id')
            ->paginate(10);

        return view('admin.productos.index', compact('productos'));
    }

    public function create()
    {
        $categorias = DB::table('categorias')->where('activo', 1)->orderBy('nombre')->get();
        return view('admin.productos.create', compact('categorias'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'categoria_id' => 'required|exists:categorias,id',
            'nombre' => 'required|string|max:180',
            'descripcion' => 'nullable|string',
            'imagen' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'sku' => 'required|string|max:80|unique:producto_variantes,sku',
            'codigo_barras' => 'nullable|string|max:100',
            'precio' => 'required|numeric|min:0',
            'activo' => 'required|integer|in:0,1',
        ]);

        $imagen = $request->file('imagen');
        $producto = Productos::create([
            'categoria_id' => $datos['categoria_id'],
            'videojuego_id' => null,
            'nombre' => $datos['nombre'],
            'descripcion' => $datos['descripcion'] ?? null,
            'imagen' => $imagen ? 'storage/'.$imagen->storeAs('productos', Str::uuid().'.'.$imagen->extension(), 'public') : null,
            'activo' => $datos['activo'],
        ]);

        DB::table('producto_variantes')->insert([
            'producto_id' => $producto->id,
            'plataforma_id' => null,
            'edicion_id' => null,
            'sku' => $datos['sku'],
            'codigo_barras' => $datos['codigo_barras'] ?? null,
            'nombre_variante' => $producto->nombre,
            'formato' => 1,
            'precio' => $datos['precio'],
            'fecha_disponibilidad' => null,
            'activo' => $datos['activo'],
        ]);

        return redirect()->route('admin.productos.edit', $producto->id)->with('success', 'Producto ingresado correctamente.');
    }

    public function edit(Productos $producto)
    {
        $categorias = DB::table('categorias')->orderBy('nombre')->get();
        $variante = DB::table('producto_variantes')->where('producto_id', $producto->id)->orderBy('id')->first();

        return view('admin.productos.edit', compact('producto', 'categorias', 'variante'));
    }

    public function update(Request $request, Productos $producto)
    {
        $variante = DB::table('producto_variantes')->where('producto_id', $producto->id)->orderBy('id')->first();
        $datos = $request->validate([
            'categoria_id' => 'required|exists:categorias,id',
            'nombre' => 'required|string|max:180',
            'descripcion' => 'nullable|string',
            'imagen' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'sku' => 'required|string|max:80|unique:producto_variantes,sku,'.($variante->id ?? 'NULL'),
            'codigo_barras' => 'nullable|string|max:100',
            'precio' => 'required|numeric|min:0',
            'activo' => 'required|integer|in:0,1',
        ]);

        $imagen = $request->file('imagen');
        $producto->update([
            'categoria_id' => $datos['categoria_id'],
            'nombre' => $datos['nombre'],
            'descripcion' => $datos['descripcion'] ?? null,
            'imagen' => $imagen ? 'storage/'.$imagen->storeAs('productos', Str::uuid().'.'.$imagen->extension(), 'public') : $producto->imagen,
            'activo' => $datos['activo'],
        ]);

        if ($variante) {
            DB::table('producto_variantes')->where('id', $variante->id)->update([
                'sku' => $datos['sku'],
                'codigo_barras' => $datos['codigo_barras'] ?? null,
                'nombre_variante' => $producto->nombre,
                'precio' => $datos['precio'],
                'activo' => $datos['activo'],
            ]);
        } else {
            DB::table('producto_variantes')->insert([
                'producto_id' => $producto->id, 'sku' => $datos['sku'],
                'codigo_barras' => $datos['codigo_barras'] ?? null,
                'nombre_variante' => $producto->nombre, 'formato' => 1,
                'precio' => $datos['precio'], 'activo' => $datos['activo'],
            ]);
        }

        return redirect()->route('admin.productos.edit', $producto->id)->with('success', 'Producto actualizado correctamente.');
    }

    public function destroy(Productos $producto)
    {
        $producto->update(['activo' => 0]);
        DB::table('producto_variantes')->where('producto_id', $producto->id)->update(['activo' => 0]);

        return redirect()->route('admin.productos.index')->with('success', 'Producto desactivado correctamente.');
    }
}
