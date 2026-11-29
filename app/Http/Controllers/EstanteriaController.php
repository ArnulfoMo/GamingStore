<?php

namespace App\Http\Controllers;

use App\Models\Estanteria;
use App\Models\Sucursal;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EstanteriaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $estanterias = Estanteria::with('sucursal')->get();

        return view('admin.estanterias.index', compact('estanterias'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $sucursales = Sucursal::all();

        return view('admin.estanterias.create', compact('sucursales'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'sucursal_id' => 'required|exists:sucursales,id',
            'codigo' => [
                'required',
                'string',
                'max:40',
                Rule::unique('estanterias', 'codigo')
                    ->where('sucursal_id', $request->sucursal_id),
            ],
            'pasillo' => 'nullable|string|max:40',
            'estante' => 'required|string|max:40',
            'nivel' => 'nullable|string|max:40',
            'descripcion' => 'nullable|string|max:255',
        ]);

        Estanteria::create([
            'sucursal_id' => $request->sucursal_id,
            'codigo' => $request->codigo,
            'pasillo' => $request->pasillo,
            'estante' => $request->estante,
            'nivel' => $request->nivel,
            'descripcion' => $request->descripcion,
            'activo' => 1,
        ]);

        return redirect()->route('admin.estanterias.index')
            ->with('success', 'Estantería registrada correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Estanteria $estanteria)
    {
        $estanteria->load('sucursal');

        return view('admin.estanterias.show', compact('estanteria'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Estanteria $estanteria)
    {
        $sucursales = Sucursal::all();

        return view('admin.estanterias.edit', compact(
            'estanteria',
            'sucursales'
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Estanteria $estanteria)
    {
        $request->validate([
            'sucursal_id' => 'required|exists:sucursales,id',
            'codigo' => [
                'required',
                'string',
                'max:40',
                Rule::unique('estanterias', 'codigo')
                    ->where('sucursal_id', $request->sucursal_id)
                    ->ignore($estanteria->id),
            ],
            'pasillo' => 'nullable|string|max:40',
            'estante' => 'required|string|max:40',
            'nivel' => 'nullable|string|max:40',
            'descripcion' => 'nullable|string|max:255',
            'activo' => 'required|in:0,1',
        ]);

        $estanteria->update($request->only([
            'sucursal_id',
            'codigo',
            'pasillo',
            'estante',
            'nivel',
            'descripcion',
            'activo',
        ]));

        return redirect()->route('admin.estanterias.index')
            ->with('success', 'Estantería actualizada correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Estanteria $estanteria)
    {
        if ($estanteria->inventario()->exists()) {
            return redirect()->route('admin.estanterias.index')
                ->with('error', 'No se puede eliminar una estantería que tiene registros de inventario.');
        }

        $estanteria->delete();

        return redirect()->route('admin.estanterias.index')
            ->with('success', 'Estantería eliminada correctamente.');
    }
}
