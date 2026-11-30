<?php

namespace App\Http\Controllers;

use App\Models\Empleado;
use App\Models\User;
use App\Models\Sucursal;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Requests\EmpleadoRequest;

class EmpleadoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $empleados = Empleado::with(['user', 'sucursal'])
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('admin.empleados.index', compact('empleados'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
{
    $usuariosOcupados = Empleado::pluck('user_id');

    $usuarios = User::whereNotIn('id', $usuariosOcupados)->get();

    $sucursales = Sucursal::all();

    return view('admin.empleados.create', compact(
        'usuarios',
        'sucursales'
    ));
}

    /**
     * Store a newly created resource in storage.
     */
    public function store(EmpleadoRequest $request)
    {
    Empleado::create($request->validated());

    return redirect()->route('admin.empleados.index')
        ->with('success', 'Empleado registrado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Empleado $empleado)
    {
    $empleado->load(['user', 'sucursal']);

    return view('admin.empleados.show', compact('empleado'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Empleado $empleado)
    {
    $usuariosOcupados = Empleado::where('id', '!=', $empleado->id)
        ->pluck('user_id');

    $usuarios = User::whereNotIn('id', $usuariosOcupados)->get();

    $sucursales = Sucursal::all();

    return view('admin.empleados.edit', compact(
        'empleado',
        'usuarios',
        'sucursales'
    ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(EmpleadoRequest $request, Empleado $empleado)
    {
    $empleado->update($request->validated());

    return redirect()->route('admin.empleados.index')
        ->with('success', 'Empleado actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Empleado $empleado)
    {
        if ($empleado->compras()->exists()) {
            return back()->with(
                'error',
                'No se puede eliminar el empleado porque tiene compras registradas.'
            );
        }

        $empleado->delete();

        return redirect()
            ->route('admin.empleados.index')
            ->with('success', 'Empleado eliminado correctamente.');
    }
}
