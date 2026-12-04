<?php

namespace App\Http\Controllers;

use App\Http\Requests\EdicionRequest;
use App\Models\Ediciones;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EdicionesController extends Controller
{
    public function index(Request $request)
    {
        $buscar = trim((string) $request->query('buscar', ''));
        $conteoVariantes = DB::table('producto_variantes')
            ->select('edicion_id', DB::raw('COUNT(*) as variantes'))
            ->whereNotNull('edicion_id')
            ->groupBy('edicion_id');

        $ediciones = DB::table('ediciones as e')
            ->join('videojuegos as v', 'v.id', '=', 'e.videojuego_id')
            ->leftJoinSub($conteoVariantes, 'conteo_variantes', 'conteo_variantes.edicion_id', '=', 'e.id')
            ->select('e.*', 'v.nombre as videojuego', DB::raw('COALESCE(conteo_variantes.variantes, 0) as variantes'))
            ->when($buscar !== '', function ($query) use ($buscar) {
                $like = '%'.addcslashes($buscar, '%_\\').'%';
                $query->where(function ($filtro) use ($buscar, $like) {
                    $filtro->where('e.nombre', 'like', $like)->orWhere('v.nombre', 'like', $like);
                    if (ctype_digit($buscar)) $filtro->orWhere('e.id', (int) $buscar)->orWhere('e.videojuego_id', (int) $buscar);
                });
            })
            ->orderBy('v.nombre')->orderBy('e.nombre')->paginate(15)->withQueryString();

        return view('admin.ediciones.index', compact('ediciones'));
    }

    public function create()
    {
        $videojuegos = DB::table('videojuegos')->where('activo', 1)->orderBy('nombre')->get();
        return view('admin.ediciones.create', compact('videojuegos'));
    }

    public function store(EdicionRequest $request)
    {
        $datos = $request->validated();

        $edicion = Ediciones::create($datos);

        return redirect()->route('admin.ediciones.edit', $edicion->id)->with('success', 'Edición creada correctamente.');
    }

    public function edit(Ediciones $edicion)
    {
        $videojuegos = DB::table('videojuegos')->orderBy('nombre')->get();
        return view('admin.ediciones.edit', compact('edicion', 'videojuegos'));
    }

    public function update(EdicionRequest $request, Ediciones $edicion)
    {
        $datos = $request->validated();

        $edicion->update($datos);
        return redirect()->route('admin.ediciones.edit', $edicion->id)->with('success', 'Edición actualizada correctamente.');
    }

    public function destroy(Ediciones $edicion)
    {
        if (DB::table('producto_variantes')->where('edicion_id', $edicion->id)->exists()) {
            return back()->with('error', 'Desactiva o cambia las variantes vinculadas antes de eliminar esta edición.');
        }

        $edicion->delete();
        return redirect()->route('admin.ediciones.index')->with('success', 'Edición eliminada correctamente.');
    }
}
