<?php

namespace App\Http\Controllers;

use App\Http\Requests\SucursalRequest;
use App\Models\Direccion;
use App\Models\Sucursal;
use App\Models\Tienda;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SucursalController extends Controller
{
    private const CAMPOS_DIRECCION = ['departamento', 'ciudad', 'colonia', 'calle', 'referencia'];

    public function index(Request $request)
    {
        $sucursales = Sucursal::with(['tienda', 'direccion'])
            ->orderBy('id', 'desc')
            ->paginate(10);

        // El modal recarga solo la tabla (sin layout)
        if ($request->ajax()) {
            return view('admin.sucursales.partials.tabla', compact('sucursales'));
        }

        return view('admin.sucursales.index', compact('sucursales'));
    }

    public function create()
    {
        $sucursal = new Sucursal;
        $tiendas = Tienda::orderBy('nombre_tienda')->get();

        return view('admin.sucursales.create', compact('sucursal', 'tiendas'));
    }

    public function store(SucursalRequest $request)
    {
        $datos = $request->validated();

        DB::transaction(function () use ($datos) {
            $direccion = Direccion::create(Arr::only($datos, self::CAMPOS_DIRECCION));

            Sucursal::create([
                'tienda_id' => $datos['tienda_id'],
                'direccion_id' => $direccion->id,
                'nombre' => $datos['nombre'],
                'telefono' => $datos['telefono'] ?? null,
                'activo' => 1,
            ]);
        });

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Sucursal registrada correctamente.'], 201);
        }

        return redirect()->route('admin.sucursales.index')
            ->with('success', 'Sucursal registrada correctamente.');
    }

    public function show(Sucursal $sucursal)
    {
        $sucursal->load(['tienda', 'direccion']);

        return view('admin.sucursales.show', compact('sucursal'));
    }

    public function edit(Sucursal $sucursal)
    {
        $sucursal->load('direccion');
        $tiendas = Tienda::orderBy('nombre_tienda')->get();

        return view('admin.sucursales.edit', compact('sucursal', 'tiendas'));
    }

    public function update(SucursalRequest $request, Sucursal $sucursal)
    {
        $datos = $request->validated();
        $camposDireccion = Arr::only($datos, self::CAMPOS_DIRECCION);

        DB::transaction(function () use ($sucursal, $datos, $camposDireccion) {
            $direccion = $sucursal->direccion;

            // Si la dirección la comparte un cliente u otra sucursal, no se modifica:
            // se crea una nueva solo para esta sucursal.
            if ($direccion && ! $this->direccionCompartida($direccion->id, $sucursal->id)) {
                $direccion->update($camposDireccion);
            } else {
                $direccion = Direccion::create($camposDireccion);
            }

            $sucursal->update([
                'tienda_id' => $datos['tienda_id'],
                'direccion_id' => $direccion->id,
                'nombre' => $datos['nombre'],
                'telefono' => $datos['telefono'] ?? null,
                'activo' => $datos['activo'],
            ]);
        });

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Sucursal actualizada correctamente.']);
        }

        return redirect()->route('admin.sucursales.index')
            ->with('success', 'Sucursal actualizada correctamente.');
    }

    public function destroy(Request $request, Sucursal $sucursal)
    {
        $enUso = $sucursal->estanterias()->exists()
            || $sucursal->empleados()->exists()
            || $sucursal->inventario()->exists()
            || $sucursal->compras()->exists()
            || DB::table('ventas')->where('sucursal_id', $sucursal->id)->exists()
            || DB::table('claves_digitales')->where('sucursal_id', $sucursal->id)->exists();

        if ($enUso) {
            throw ValidationException::withMessages([
                'sucursal' => 'No se puede eliminar una sucursal que tiene registros relacionados. Puedes desactivarla en su lugar.',
            ]);
        }

        DB::transaction(function () use ($sucursal) {
            $direccionId = $sucursal->direccion_id;

            $sucursal->delete();

            // Se borra la dirección solo si ya nadie la usa
            if ($direccionId && ! $this->direccionCompartida($direccionId, null)) {
                Direccion::whereKey($direccionId)->delete();
            }
        });

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Sucursal eliminada correctamente.']);
        }

        return redirect()->route('admin.sucursales.index')
            ->with('success', 'Sucursal eliminada correctamente.');
    }

    /** ¿Otra sucursal (distinta de $exceptoSucursalId) o un cliente usa esta dirección? */
    private function direccionCompartida(int $direccionId, ?int $exceptoSucursalId): bool
    {
        $otraSucursal = Sucursal::where('direccion_id', $direccionId)
            ->when($exceptoSucursalId, fn ($q) => $q->where('id', '!=', $exceptoSucursalId))
            ->exists();

        return $otraSucursal
            || DB::table('usuario_direcciones')->where('direccion_id', $direccionId)->exists();
    }
}