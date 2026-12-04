<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProveedorRequest;
use App\Models\Proveedor;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ProveedorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $buscar = trim((string) $request->query('buscar', ''));
        $proveedores = Proveedor::when($buscar !== '', function ($query) use ($buscar) {
            $like = '%'.addcslashes($buscar, '%_\\').'%';
            $query->where(function ($filtro) use ($buscar, $like) {
                $filtro->where('nombre', 'like', $like)->orWhere('rtn', 'like', $like)
                    ->orWhere('contacto', 'like', $like)->orWhere('correo', 'like', $like)
                    ->orWhere('telefono', 'like', $like);
                if (ctype_digit($buscar)) $filtro->orWhere('id', (int) $buscar);
            });
        })->orderBy('id', 'desc')->paginate(10)->withQueryString();

        return view('admin.proveedores.index', compact('proveedores'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $proveedor = new Proveedor();

        return view('admin.proveedores.create', compact('proveedor'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProveedorRequest $request)
    {
        Proveedor::create($request->validated());

        return redirect()
            ->route('admin.proveedores.index')
            ->with('success', 'Proveedor registrado correctamente.');
    }

    // Consultar un proveedor
    public function show(Proveedor $proveedor)
    {
        return view('admin.proveedores.show', compact('proveedor'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Proveedor $proveedor)
    {
        return view('admin.proveedores.edit', compact('proveedor'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProveedorRequest $request, Proveedor $proveedor)
    {
        $proveedor->update($request->validated());

        return redirect()
            ->route('admin.proveedores.index')
            ->with('success', 'Proveedor actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Proveedor $proveedor)
    {
        if ($proveedor->compras()->exists()) {
            throw ValidationException::withMessages([
                'proveedor' => 'No se puede eliminar este proveedor porque tiene compras registradas. Puedes desactivarlo en su lugar.',
            ]);
        }

        $proveedor->delete();

        return redirect()
            ->route('admin.proveedores.index')
            ->with('success', 'Proveedor eliminado correctamente.');
    }
}
