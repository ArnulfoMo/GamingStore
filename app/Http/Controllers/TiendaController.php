<?php

namespace App\Http\Controllers;

use App\Models\Tienda;
use Illuminate\Http\Request;
use App\Http\Requests\TiendaRequest;

class TiendaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $buscar = trim((string) $request->query('buscar', ''));
        $like = '%'.addcslashes($buscar, '%_\\').'%';
        $tiendas = Tienda::when($buscar !== '', function ($query) use ($buscar, $like) {
            $query->where(function ($filtro) use ($buscar, $like) {
                $filtro->where('nombre_tienda', 'like', $like)->orWhere('RTN', 'like', $like)
                    ->orWhere('telefono', 'like', $like)->orWhere('correo', 'like', $like);
                if (ctype_digit($buscar)) $filtro->orWhere('id', (int) $buscar);
            });
        })
            ->orderBy('id', 'desc')->get();

        return view('admin.tiendas.index', compact('tiendas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.tiendas.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(TiendaRequest $request)
    {
    Tienda::create($request->validated());

    return redirect()->route('admin.tiendas.index')
        ->with('success', 'Tienda registrada correctamente.');
    }

   /**
     * Show the form for editing the specified resource.
     */
    public function edit(Tienda $tienda)
    {
        return view('admin.tiendas.edit', compact('tienda'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(TiendaRequest $request, Tienda $tienda)
    {
    $tienda->update($request->validated());

    return redirect()->route('admin.tiendas.index')
        ->with('success', 'Tienda actualizada correctamente.');
    }

   /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tienda $tienda)
    {
        if ($tienda->sucursales()->exists()) {
            return redirect()->route('admin.tiendas.index')
                ->with('error', 'No se puede eliminar una tienda que tiene sucursales.');
        }

        $tienda->delete();

        return redirect()->route('admin.tiendas.index')
            ->with('success', 'Tienda eliminada correctamente.');
    }
}
