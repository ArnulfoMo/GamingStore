<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class ProductoDetalleController extends Controller
{
    public function show(int $productoId)
    {
        $producto = DB::table('productos as p')
            ->leftJoin('categorias as c', 'c.id', '=', 'p.categoria_id')
            ->where('p.id', $productoId)
            ->where('p.activo', 1)
            ->first([
                'p.id',
                'p.nombre',
                'p.descripcion',
                'p.imagen',
                'c.nombre as categoria',
            ]);

        abort_if(! $producto, 404);

        $variantes = DB::table('producto_variantes')
            ->where('producto_id', $productoId)
            ->where('activo', 1)
            ->orderBy('id')
            ->get(['id', 'sku', 'codigo_barras', 'nombre_variante', 'formato', 'precio']);

        abort_if($variantes->isEmpty(), 404);
        $variante = $variantes->first();

        $imagen = $producto->imagen;
        $imagenUrl = $imagen
            ? (str_starts_with($imagen, 'http://') || str_starts_with($imagen, 'https://')
                ? $imagen
                : asset(ltrim($imagen, '/')))
            : null;

        return view('cliente.productos.show', compact('producto', 'variante', 'variantes', 'imagenUrl'));
    }
}
