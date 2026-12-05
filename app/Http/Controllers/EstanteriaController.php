<?php

namespace App\Http\Controllers;

use App\Http\Requests\EstanteriaRequest;
use App\Models\Estanteria;
use App\Models\Sucursal;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class EstanteriaController extends Controller
{
    public function index(Request $request)
    {
        $estanterias = Estanteria::with('sucursal')
            ->orderBy('id', 'desc')
            ->paginate(10);

        // El modal recarga solo la tabla (sin layout)
        if ($request->ajax()) {
            return view('admin.estanterias.partials.tabla', compact('estanterias'));
        }

        return view('admin.estanterias.index', compact('estanterias'));
    }

    public function create()
    {
        $estanteria = new Estanteria;
        $sucursales = Sucursal::where('activo', 1)->orderBy('nombre')->get();

        return view('admin.estanterias.create', compact('estanteria', 'sucursales'));
    }

    public function store(EstanteriaRequest $request)
    {
        Estanteria::create($request->validated() + ['activo' => 1]);

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Estantería registrada correctamente.'], 201);
        }

        return redirect()->route('admin.estanterias.index')
            ->with('success', 'Estantería registrada correctamente.');
    }

    public function show(Estanteria $estanteria)
    {
        $estanteria->load('sucursal');

        return view('admin.estanterias.show', compact('estanteria'));
    }

    public function edit(Estanteria $estanteria)
    {
        // Incluye la sucursal actual aunque esté inactiva
        $sucursales = Sucursal::where('activo', 1)
            ->orWhere('id', $estanteria->sucursal_id)
            ->orderBy('nombre')
            ->get();

        return view('admin.estanterias.edit', compact('estanteria', 'sucursales'));
    }

    public function update(EstanteriaRequest $request, Estanteria $estanteria)
    {
        $estanteria->update($request->validated());

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Estantería actualizada correctamente.']);
        }

        return redirect()->route('admin.estanterias.index')
            ->with('success', 'Estantería actualizada correctamente.');
    }

    public function destroy(Request $request, Estanteria $estanteria)
    {
        if ($estanteria->inventario()->exists()) {
            throw ValidationException::withMessages([
                'estanteria' => 'No se puede eliminar una estantería que tiene registros de inventario.',
            ]);
        }

        $estanteria->delete();

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Estantería eliminada correctamente.']);
        }

        return redirect()->route('admin.estanterias.index')
            ->with('success', 'Estantería eliminada correctamente.');
    }
}
