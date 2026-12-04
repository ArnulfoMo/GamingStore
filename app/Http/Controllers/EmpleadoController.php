<?php

namespace App\Http\Controllers;

use App\Models\Empleado;
use App\Models\User;
use App\Models\Sucursal;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EmpleadoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $buscar = trim((string) $request->query('buscar', ''));
        $empleados = Empleado::with(['user', 'sucursal'])
            ->when($buscar !== '', function ($query) use ($buscar) {
                $like = '%'.addcslashes($buscar, '%_\\').'%';
                $query->where(function ($filtro) use ($buscar, $like) {
                    $filtro->where('identidad', 'like', $like)->orWhere('cargo', 'like', $like)
                        ->orWhere('primer_nombre', 'like', $like)->orWhere('primer_apellido', 'like', $like)
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', $like)->orWhere('email', 'like', $like))
                        ->orWhereHas('sucursal', fn ($s) => $s->where('nombre', 'like', $like));
                    if (ctype_digit($buscar)) $filtro->orWhere('id', (int) $buscar);
                });
            })
            ->orderBy('id', 'desc')
            ->paginate(10)->withQueryString();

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
    public function store(Request $request)
    {
        $datos = $request->validate([
            'user_id' => [
                'required',
                'exists:users,id',
                'unique:empleados,user_id'
            ],
            'sucursal_id' => 'required|exists:sucursales,id',
            'identidad' => 'required|string|max:14|unique:empleados,identidad',
            'primer_nombre' => 'required|string|max:60',
            'segundo_nombre' => 'nullable|string|max:60',
            'primer_apellido' => 'required|string|max:60',
            'segund_apellido' => 'nullable|string|max:60',
            'cargo' => 'required|string|max:80',
            'salario' => 'required|numeric|min:0'
        ]);

        Empleado::create($datos);

        return redirect()
            ->route('admin.empleados.index')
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
    public function update(Request $request, Empleado $empleado)
    {
        $datos = $request->validate([
            'user_id' => [
                'required',
                'exists:users,id',
                Rule::unique('empleados', 'user_id')->ignore($empleado->id)
            ],
            'sucursal_id' => 'required|exists:sucursales,id',
            'identidad' => [
                'required',
                'string',
                'max:14',
                Rule::unique('empleados', 'identidad')->ignore($empleado->id)
            ],
            'primer_nombre' => 'required|string|max:60',
            'segundo_nombre' => 'nullable|string|max:60',
            'primer_apellido' => 'required|string|max:60',
            'segund_apellido' => 'nullable|string|max:60',
            'cargo' => 'required|string|max:80',
            'salario' => 'required|numeric|min:0'
        ]);

        $empleado->update($datos);

        return redirect()
            ->route('admin.empleados.index')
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
