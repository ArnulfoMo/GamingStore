<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProveedorRequest;
use App\Models\Proveedor;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ProveedorController extends Controller
{
    public function index(Request $request)
    {
        $proveedores = Proveedor::orderBy('id', 'desc')->paginate(10);

        // El modal recarga solo la tabla (sin layout)
        if ($request->ajax()) {
            return view('admin.proveedores.partials.tabla', compact('proveedores'));
        }

        return view('admin.proveedores.index', compact('proveedores'));
    }

    public function create()
    {
        $proveedor = new Proveedor();

        return view('admin.proveedores.create', compact('proveedor'));
    }

    public function store(ProveedorRequest $request)
    {
        Proveedor::create($request->validated());

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Proveedor registrado correctamente.'], 201);
        }

        return redirect()
            ->route('admin.proveedores.index')
            ->with('success', 'Proveedor registrado correctamente.');
    }

    public function show(Proveedor $proveedor)
    {
        return view('admin.proveedores.show', compact('proveedor'));
    }

    public function edit(Proveedor $proveedor)
    {
        return view('admin.proveedores.edit', compact('proveedor'));
    }

    public function update(ProveedorRequest $request, Proveedor $proveedor)
    {
        $proveedor->update($request->validated());

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Proveedor actualizado correctamente.']);
        }

        return redirect()
            ->route('admin.proveedores.index')
            ->with('success', 'Proveedor actualizado correctamente.');
    }

    public function destroy(Request $request, Proveedor $proveedor)
    {
        if ($proveedor->compras()->exists()) {
            throw ValidationException::withMessages([
                'proveedor' => 'No se puede eliminar este proveedor porque tiene compras registradas. Puedes desactivarlo en su lugar.',
            ]);
        }

        $proveedor->delete();

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Proveedor eliminado correctamente.']);
        }

        return redirect()
            ->route('admin.proveedores.index')
            ->with('success', 'Proveedor eliminado correctamente.');
    }
}