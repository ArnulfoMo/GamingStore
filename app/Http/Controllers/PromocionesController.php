<?php

namespace App\Http\Controllers;

use App\Http\Requests\PromocionRequest;
use App\Models\Promociones;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PromocionesController extends Controller
{
    public function index(Request $request)
    {
        $buscar = trim((string) $request->query('buscar', ''));
        $promociones = Promociones::withCount('variantes')
            ->when($buscar !== '', function ($query) use ($buscar) {
                $like = '%'.addcslashes($buscar, '%_\\').'%';
                $query->where(function ($filtro) use ($like) {
                    $filtro->where('nombre', 'like', $like)
                        ->orWhereHas('variantes', function ($variante) use ($like) {
                            $variante->where('sku', 'like', $like)
                                ->orWhereHas('productos', fn ($producto) => $producto->where('nombre', 'like', $like));
                        });
                });
            })
            ->orderByDesc('id')->paginate(15)->withQueryString();
        return view('admin.promociones.index', compact('promociones'));
    }

    public function create()
    {
        $variantes = $this->variantesDisponibles();
        return view('admin.promociones.create', compact('variantes'));
    }

    public function store(PromocionRequest $request)
    {
        $datos = $request->validated();

        $promocion = Promociones::create(collect($datos)->except('variantes')->all());
        $promocion->variantes()->sync($datos['variantes'] ?? []);
        return redirect()->route('admin.promociones.edit', ['promocion' => $promocion->id])->with('success', 'Promoción creada correctamente.');
    }

    public function edit(Promociones $promocion)
    {
        $variantes = $this->variantesDisponibles();
        $seleccionadas = DB::table('promocion_productos')->where('promocion_id', $promocion->id)->pluck('producto_variante_id')->all();
        return view('admin.promociones.edit', compact('promocion', 'variantes', 'seleccionadas'));
    }

    public function update(PromocionRequest $request, Promociones $promocion)
    {
        $datos = $request->validated();

        $promocion->update(collect($datos)->except('variantes')->all());
        $promocion->variantes()->sync($datos['variantes'] ?? []);
        return redirect()->route('admin.promociones.edit', ['promocion' => $promocion->id])->with('success', 'Promoción actualizada correctamente.');
    }

    public function destroy(Promociones $promocion)
    {
        $promocion->update(['activo' => 0]);
        return redirect()->route('admin.promociones.index')->with('success', 'Promoción desactivada correctamente.');
    }

    public function toggleStatus(Promociones $promocion)
    {
        $promocion->update(['activo' => $promocion->activo ? 0 : 1]);

        return redirect()->route('admin.promociones.index')->with(
            'success',
            $promocion->activo ? 'Promoción activada correctamente.' : 'Promoción desactivada correctamente.'
        );
    }

    private function variantesDisponibles()
    {
        return DB::table('producto_variantes as pv')
            ->join('productos as p', 'p.id', '=', 'pv.producto_id')
            ->where('pv.activo', 1)
            ->orderBy('p.nombre')->get(['pv.id', 'pv.sku', 'pv.precio', 'p.nombre as producto', 'pv.nombre_variante']);
    }
}
