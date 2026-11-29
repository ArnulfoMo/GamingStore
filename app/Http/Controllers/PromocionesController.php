<?php

namespace App\Http\Controllers;

use App\Models\Promociones;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PromocionesController extends Controller
{
    public function index()
    {
        $promociones = Promociones::withCount('variantes')->orderByDesc('id')->paginate(15);
        return view('admin.promociones.index', compact('promociones'));
    }

    public function create()
    {
        $variantes = $this->variantesDisponibles();
        return view('admin.promociones.create', compact('variantes'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:150',
            'descripcion' => 'nullable|string',
            'tipo_descuento' => 'required|integer|in:1,2',
            'valor_descuento' => 'required|numeric|min:0.01',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after:fecha_inicio',
            'activo' => 'required|integer|in:0,1',
            'variantes' => 'nullable|array',
            'variantes.*' => 'integer|exists:producto_variantes,id',
        ]);

        if ((int) $datos['tipo_descuento'] === 1 && (float) $datos['valor_descuento'] > 100) {
            return back()->withInput()->withErrors(['valor_descuento' => 'El porcentaje no puede superar 100%.']);
        }

        $promocion = Promociones::create(collect($datos)->except('variantes')->all());
        $promocion->variantes()->sync($datos['variantes'] ?? []);
        return redirect()->route('admin.promociones.edit', $promocion->id)->with('success', 'Promoción creada correctamente.');
    }

    public function edit(Promociones $promocion)
    {
        $variantes = $this->variantesDisponibles();
        $seleccionadas = DB::table('promocion_productos')->where('promocion_id', $promocion->id)->pluck('producto_variante_id')->all();
        return view('admin.promociones.edit', compact('promocion', 'variantes', 'seleccionadas'));
    }

    public function update(Request $request, Promociones $promocion)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:150',
            'descripcion' => 'nullable|string',
            'tipo_descuento' => 'required|integer|in:1,2',
            'valor_descuento' => 'required|numeric|min:0.01',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after:fecha_inicio',
            'activo' => 'required|integer|in:0,1',
            'variantes' => 'nullable|array',
            'variantes.*' => 'integer|exists:producto_variantes,id',
        ]);

        if ((int) $datos['tipo_descuento'] === 1 && (float) $datos['valor_descuento'] > 100) {
            return back()->withInput()->withErrors(['valor_descuento' => 'El porcentaje no puede superar 100%.']);
        }

        $promocion->update(collect($datos)->except('variantes')->all());
        $promocion->variantes()->sync($datos['variantes'] ?? []);
        return redirect()->route('admin.promociones.edit', $promocion->id)->with('success', 'Promoción actualizada correctamente.');
    }

    public function destroy(Promociones $promocion)
    {
        $promocion->update(['activo' => 0]);
        return redirect()->route('admin.promociones.index')->with('success', 'Promoción desactivada correctamente.');
    }

    private function variantesDisponibles()
    {
        return DB::table('producto_variantes as pv')
            ->join('productos as p', 'p.id', '=', 'pv.producto_id')
            ->where('pv.activo', 1)
            ->orderBy('p.nombre')->get(['pv.id', 'pv.sku', 'p.nombre as producto', 'pv.nombre_variante']);
    }
}
