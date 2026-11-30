<?php

namespace App\Http\Controllers;

use App\Models\Sucursal;
use App\Models\Tienda;
use App\Models\Direccion;
use Illuminate\Http\Request;
use App\Http\Requests\SucursalRequest;

class SucursalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $sucursales = Sucursal::with(['tienda', 'direccion'])->get();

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
    public function store(SucursalRequest $request)
    {
    Sucursal::create($request->validated() + ['activo' => 1]);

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
    public function update(SucursalRequest $request, Sucursal $sucursal)
    {
    $sucursal->update($request->validated());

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
