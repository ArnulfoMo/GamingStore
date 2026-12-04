<?php

namespace App\Http\Controllers;

use App\Models\Sucursal;
use App\Models\Tienda;
use App\Models\Direccion;
use Illuminate\Http\Request;

class SucursalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
         $buscar = trim((string) $request->query('buscar', ''));
         $like = '%'.addcslashes($buscar, '%_\\').'%';
         $sucursales = Sucursal::with(['tienda', 'direccion'])
            ->when($buscar !== '', function ($query) use ($buscar, $like) {
                $query->where('nombre', 'like', $like)
                    ->orWhereHas('tienda', fn ($t) => $t->where('nombre_tienda', 'like', $like))
                    ->orWhereHas('direccion', fn ($d) => $d->where('ciudad', 'like', $like)->orWhere('colonia', 'like', $like)->orWhere('calle', 'like', $like));
                if (ctype_digit($buscar)) $query->orWhere('id', (int) $buscar)->orWhere('tienda_id', (int) $buscar);
            })->orderBy('id', 'desc')->get();

        return view('admin.sucursales.index', compact('sucursales'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $tiendas = Tienda::all();
        $direcciones = Direccion::all();

        return view('admin.sucursales.create', compact('tiendas', 'direcciones'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'tienda_id' => 'required|exists:tiendas,id',
            'direccion_id' => 'required|exists:direcciones,id',
            'nombre' => 'required|string|max:120',
            'telefono' => 'nullable|string|max:20',
        ]);

        Sucursal::create([
            'tienda_id' => $request->tienda_id,
            'direccion_id' => $request->direccion_id,
            'nombre' => $request->nombre,
            'telefono' => $request->telefono,
            'activo' => 1,
        ]);

        return redirect()->route('admin.sucursales.index')
            ->with('success', 'Sucursal registrada correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $sucursal = Sucursal::with(['tienda', 'direccion'])->findOrFail($id);
            return view('admin.sucursales.show', compact('sucursal'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Sucursal $sucursal)
    {
        $tiendas = Tienda::all();
        $direcciones = Direccion::all();

        return view('admin.sucursales.edit', compact(
            'sucursal',
            'tiendas',
            'direcciones'
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Sucursal $sucursal)
    {
        $request->validate([
            'tienda_id' => 'required|exists:tiendas,id',
            'direccion_id' => 'required|exists:direcciones,id',
            'nombre' => 'required|string|max:120',
            'telefono' => 'nullable|string|max:20',
            'activo' => 'required|in:0,1',
        ]);

        $sucursal->update($request->only([
            'tienda_id',
            'direccion_id',
            'nombre',
            'telefono',
            'activo',
        ]));

        return redirect()->route('admin.sucursales.index')
            ->with('success', 'Sucursal actualizada correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Sucursal $sucursal)
    {
        if (
            $sucursal->estanterias()->exists() ||
            $sucursal->empleados()->exists() ||
            $sucursal->inventario()->exists() ||
            $sucursal->compras()->exists()
        ) {
            return redirect()->route('admin.sucursales.index')
                ->with('error', 'No se puede eliminar una sucursal que tiene registros relacionados.');
        }

        $sucursal->delete();

        return redirect()->route('admin.sucursales.index')
            ->with('success', 'Sucursal eliminada correctamente.');
    }
}
