<?php

namespace App\Http\Controllers;

use App\Http\Requests\RoleRequest;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $buscar = trim((string) $request->query('buscar', ''));
        $roles = Role::withCount('users')->when($buscar !== '', function ($query) use ($buscar) {
            $like = '%'.addcslashes($buscar, '%_\\').'%';
            $query->where(function ($filtro) use ($buscar, $like) {
                $filtro->where('nombre', 'like', $like)->orWhere('descripcion', 'like', $like);
                if (ctype_digit($buscar)) {
                    $filtro->orWhere('id', (int) $buscar);
                }
            });
        })->orderBy('nombre')->paginate(10)->withQueryString();

        if ($request->ajax()) {
            return view('admin.roles.partials.tabla', compact('roles'));
        }

        return view('admin.roles.index', compact('roles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $role = new Role;

        return view('admin.roles.create', compact('role'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(RoleRequest $request)
    {
        Role::create($request->validated());

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Rol registrado correctamente.'], 201);
        }

        return redirect()->route('admin.roles.index')->with('success', 'Rol registrado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Role $role)
    {
        $role->loadCount('users');

        return view('admin.roles.show', compact('role'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Role $role)
    {
        return view('admin.roles.edit', compact('role'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(RoleRequest $request, Role $role)
    {
        $datos = $request->validated();

        if ($role->esBase() && $datos['nombre'] !== $role->nombre) {
            throw ValidationException::withMessages([
                'nombre' => 'El nombre de este rol es necesario para los permisos del sistema y no se puede cambiar.',
            ]);
        }

        $role->update($datos);

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Rol actualizado correctamente.']);
        }

        return redirect()->route('admin.roles.index')->with('success', 'Rol actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Role $role)
    {
        if ($role->esBase()) {
            throw ValidationException::withMessages([
                'role' => 'Los roles administrador, operador y cliente son necesarios para el sistema y no se pueden eliminar.',
            ]);
        }

        if ($role->users()->exists()) {
            throw ValidationException::withMessages([
                'role' => 'No se puede eliminar un rol que está asignado a usuarios.',
            ]);
        }

        $role->delete();

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Rol eliminado correctamente.']);
        }

        return redirect()->route('admin.roles.index')->with('success', 'Rol eliminado correctamente.');
    }
}
