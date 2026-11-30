<?php

namespace App\Http\Controllers;

use App\Models\Estanteria;
use App\Models\Sucursal;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Requests\EstanteriaRequest;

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
    public function store(EstanteriaRequest $request)
    {
    Estanteria::create($request->validated() + ['activo' => 1]);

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
    public function update(EstanteriaRequest $request, Estanteria $estanteria)
    {
    $estanteria->update($request->validated());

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
