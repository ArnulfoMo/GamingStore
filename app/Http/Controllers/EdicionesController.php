<?php

namespace App\Http\Controllers;

use App\Models\Ediciones;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EdicionesController extends Controller
{
    public function index()
    {
        $conteoVariantes = DB::table('producto_variantes')
            ->select('edicion_id', DB::raw('COUNT(*) as variantes'))
            ->whereNotNull('edicion_id')
            ->groupBy('edicion_id');

        $ediciones = DB::table('ediciones as e')
            ->join('videojuegos as v', 'v.id', '=', 'e.videojuego_id')
            ->leftJoinSub($conteoVariantes, 'conteo_variantes', 'conteo_variantes.edicion_id', '=', 'e.id')
            ->select('e.*', 'v.nombre as videojuego', DB::raw('COALESCE(conteo_variantes.variantes, 0) as variantes'))
            ->orderBy('v.nombre')->orderBy('e.nombre')->paginate(15);

        return view('admin.ediciones.index', compact('ediciones'));
    }

    public function create()
    {
        $videojuegos = DB::table('videojuegos')->where('activo', 1)->orderBy('nombre')->get();
        return view('admin.ediciones.create', compact('videojuegos'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'videojuego_id' => 'required|exists:videojuegos,id',
            'nombre' => 'required|string|max:100',
            'descripcion' => 'nullable|string',
        ]);

        if (DB::table('ediciones')->where('videojuego_id', $datos['videojuego_id'])->where('nombre', $datos['nombre'])->exists()) {
            return back()->withInput()->withErrors(['nombre' => 'Ese videojuego ya tiene una edición con ese nombre.']);
        }

        $edicion = Ediciones::create($datos);

        return redirect()->route('admin.ediciones.edit', $edicion->id)->with('success', 'Edición creada correctamente.');
    }

    public function edit(Ediciones $edicion)
    {
        $videojuegos = DB::table('videojuegos')->orderBy('nombre')->get();
        return view('admin.ediciones.edit', compact('edicion', 'videojuegos'));
    }

    public function update(Request $request, Ediciones $edicion)
    {
        $datos = $request->validate([
            'videojuego_id' => 'required|exists:videojuegos,id',
            'nombre' => 'required|string|max:100',
            'descripcion' => 'nullable|string',
        ]);

        if (DB::table('ediciones')->where('videojuego_id', $datos['videojuego_id'])->where('nombre', $datos['nombre'])->where('id', '!=', $edicion->id)->exists()) {
            return back()->withInput()->withErrors(['nombre' => 'Ese videojuego ya tiene una edición con ese nombre.']);
        }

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
