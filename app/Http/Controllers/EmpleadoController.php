<?php

namespace App\Http\Controllers;

use App\Http\Requests\EmpleadoRequest;
use App\Models\Empleado;
use App\Models\Role;
use App\Models\Sucursal;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class EmpleadoController extends Controller
{
    public function index(Request $request)
    {
        $buscar = trim((string) $request->query('buscar', ''));
        $empleados = Empleado::with(['user', 'sucursal'])
            ->when($buscar !== '', function ($query) use ($buscar) {
                $like = '%'.addcslashes($buscar, '%_\\').'%';
                $query->where(function ($filtro) use ($like) {
                    $filtro->where('identidad', 'like', $like)->orWhere('cargo', 'like', $like)
                        ->orWhere('primer_nombre', 'like', $like)->orWhere('primer_apellido', 'like', $like)
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', $like)->orWhere('email', 'like', $like))
                        ->orWhereHas('sucursal', fn ($s) => $s->where('nombre', 'like', $like));
                });
            })
            ->orderBy('id', 'desc')
            ->paginate(10)->withQueryString();

        // El modal recarga solo la tabla (sin layout)
        if ($request->ajax()) {
            return view('admin.empleados.partials.tabla', compact('empleados'));
        }

        return view('admin.empleados.index', compact('empleados'));
    }

    public function create()
    {
        $empleado = new Empleado;

        $usuarios = User::where('activo', 1)
            ->whereNotIn('id', Empleado::select('user_id'))
            ->orderBy('name')
            ->get();

        $sucursales = Sucursal::where('activo', 1)->orderBy('nombre')->get();

        return view('admin.empleados.create', compact('empleado', 'usuarios', 'sucursales'));
    }

    public function store(EmpleadoRequest $request)
    {
        $datos = $request->validated();

        DB::transaction(function () use ($datos) {
            Empleado::create($datos);
            $this->asignarRolOperador((int) $datos['user_id']);
        });

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Empleado registrado correctamente.'], 201);
        }

        return redirect()->route('admin.empleados.index')
            ->with('success', 'Empleado registrado correctamente.');
    }

    public function show(Empleado $empleado)
    {
        $empleado->load(['user.roles', 'sucursal']);

        return view('admin.empleados.show', compact('empleado'));
    }

    public function edit(Empleado $empleado)
    {
        // Usuarios activos libres, más el usuario actual de este empleado
        $usuarios = User::where(fn ($q) => $q->where('activo', 1)->orWhere('id', $empleado->user_id))
            ->whereNotIn('id', Empleado::where('id', '!=', $empleado->id)->select('user_id'))
            ->orderBy('name')
            ->get();

        $sucursales = Sucursal::where('activo', 1)
            ->orWhere('id', $empleado->sucursal_id)
            ->orderBy('nombre')
            ->get();

        return view('admin.empleados.edit', compact('empleado', 'usuarios', 'sucursales'));
    }

    public function update(EmpleadoRequest $request, Empleado $empleado)
    {
        $datos = $request->validated();

        DB::transaction(function () use ($empleado, $datos) {
            $usuarioAnterior = (int) $empleado->user_id;

            $empleado->update($datos);

            if ($usuarioAnterior !== (int) $datos['user_id']) {
                $this->revertirRol($usuarioAnterior);
            }

            $this->asignarRolOperador((int) $datos['user_id']);
        });

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Empleado actualizado correctamente.']);
        }

        return redirect()->route('admin.empleados.index')
            ->with('success', 'Empleado actualizado correctamente.');
    }

    public function destroy(Request $request, Empleado $empleado)
    {
        if ($empleado->compras()->exists()) {
            throw ValidationException::withMessages([
                'empleado' => 'No se puede eliminar el empleado porque tiene compras registradas.',
            ]);
        }

        if (DB::table('ventas')->where('empleado_id', $empleado->id)->exists()) {
            throw ValidationException::withMessages([
                'empleado' => 'No se puede eliminar el empleado porque tiene ventas registradas.',
            ]);
        }

        DB::transaction(function () use ($empleado) {
            $usuarioId = (int) $empleado->user_id;

            $empleado->delete();

            $this->revertirRol($usuarioId);
        });

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Empleado eliminado correctamente.']);
        }

        return redirect()->route('admin.empleados.index')
            ->with('success', 'Empleado eliminado correctamente.');
    }

    /** El usuario del empleado pasa a Operador. Los administradores conservan su rol. */
    private function asignarRolOperador(int $usuarioId): void
    {
        $usuario = User::findOrFail($usuarioId);

        if ($usuario->roles()->where('nombre', 'administrador')->exists()) {
            return;
        }

        $operador = Role::where('nombre', 'operador')->firstOrFail();

        $usuario->roles()->sync([$operador->id]);
    }

    /** Si el usuario ya no es empleado y era Operador, vuelve a Cliente. */
    private function revertirRol(int $usuarioId): void
    {
        if (Empleado::where('user_id', $usuarioId)->exists()) {
            return;
        }

        $usuario = User::find($usuarioId);

        if (! $usuario || $usuario->roles()->where('nombre', 'administrador')->exists()) {
            return;
        }

        $cliente = Role::where('nombre', 'cliente')->first();

        if ($cliente && $usuario->roles()->where('nombre', 'operador')->exists()) {
            $usuario->roles()->sync([$cliente->id]);
        }
    }
}