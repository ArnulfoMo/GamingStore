<?php

namespace App\Http\Controllers;

use App\Services\InventarioService;
use App\Models\Compra;
use App\Models\DetalleCompra;
use App\Models\Proveedor;
use App\Models\Sucursal;
use App\Models\Empleado;
use App\Models\ProductoVarianteCompra;
use App\Models\Inventario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Support\AlcanceSucursal;
use App\Http\Requests\CompraRequest;

class CompraController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $alcance = AlcanceSucursal::de(auth()->user());
        $buscar = trim((string) $request->query('buscar', ''));

        $compras = Compra::with(['proveedor', 'sucursal', 'empleado'])
            ->when($alcance, fn ($q) => $q->where('sucursal_id', $alcance))
            ->when($buscar !== '', function ($query) use ($buscar) {
                $like = '%'.addcslashes($buscar, '%_\\').'%';
                $query->where(function ($filtro) use ($like) {
                    $filtro->whereHas('proveedor', fn ($p) => $p->where('nombre', 'like', $like))
                        ->orWhereHas('empleado', fn ($e) => $e->where('identidad', 'like', $like)
                            ->orWhere('primer_nombre', 'like', $like)->orWhere('primer_apellido', 'like', $like)
                            ->orWhereHas('user', fn ($u) => $u->where('name', 'like', $like)))
                        ->orWhereHas('sucursal', fn ($s) => $s->where('nombre', 'like', $like));
                });
            })
            ->orderBy('id', 'desc')
            ->paginate(10)->withQueryString();

        return view('admin.compras.index', compact('compras'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $proveedores = Proveedor::all();
        $sucursales = Sucursal::all();
        $empleados = Empleado::all();

        $variantes = ProductoVarianteCompra::with('producto')
            ->where('activo', 1)
            ->get();

        return view('admin.compras.create', compact(
            'proveedores',
            'sucursales',
            'empleados',
            'variantes'
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CompraRequest $request)
    {
        $datos = $request->validated();
        [$subtotal, $impuesto, $total] = $this->calcularTotales($datos);

        DB::transaction(function () use ($datos, $subtotal, $impuesto, $total) {
            $compra = Compra::create([
                'proveedor_id' => $datos['proveedor_id'],
                'sucursal_id' => $datos['sucursal_id'],
                'empleado_id' => $datos['empleado_id'] ?? null,
                'fecha' => $datos['fecha'],
                'subtotal' => $subtotal,
                'impuesto' => $impuesto,
                'total' => $total,
                'estado' => Compra::PENDIENTE,
                'observaciones' => $datos['observaciones'] ?? null,
            ]);

            foreach ($datos['detalles'] as $detalle) {
                DetalleCompra::create([
                    'compra_id' => $compra->id,
                    'producto_variante_id' => $detalle['producto_variante_id'],
                    'cantidad' => $detalle['cantidad'],
                    'costo_unitario' => $detalle['costo_unitario'],
                    'subtotal' => round($detalle['cantidad'] * $detalle['costo_unitario'], 2),
                ]);
            }
        });

        return redirect()->route('admin.compras.index')
            ->with('success', 'Compra registrada correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $compra = Compra::with([
            'proveedor',
            'sucursal',
            'empleado',
            'detalles.productoVariante.producto'
        ])->findOrFail($id);

        $alcance = AlcanceSucursal::de(auth()->user());
        abort_if($alcance !== null && (int) $compra->sucursal_id !== $alcance, 403);

        return view('admin.compras.show', compact('compra'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $compra = Compra::with('detalles.productoVariante.producto')
            ->findOrFail($id);

        if ($compra->estado != Compra::PENDIENTE) {
            return redirect()
                ->route('admin.compras.index')
                ->with('error', 'Solo se pueden editar compras pendientes.');
        }

        $proveedores = Proveedor::all();
        $sucursales = Sucursal::all();
        $empleados = Empleado::all();

        $variantes = ProductoVarianteCompra::with('producto')
            ->where('activo', 1)
            ->get();

        return view('admin.compras.edit', compact(
            'compra',
            'proveedores',
            'sucursales',
            'empleados',
            'variantes'
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CompraRequest $request, string $id)
    {
        $datos = $request->validated();
        [$subtotal, $impuesto, $total] = $this->calcularTotales($datos);

        try {
            DB::transaction(function () use ($id, $datos, $subtotal, $impuesto, $total) {
                $compra = Compra::lockForUpdate()->findOrFail($id);

                if ($compra->estado != Compra::PENDIENTE) {
                    throw new \DomainException('Solo se pueden editar compras pendientes.');
                }

                $compra->update([
                    'proveedor_id' => $datos['proveedor_id'],
                    'sucursal_id' => $datos['sucursal_id'],
                    'empleado_id' => $datos['empleado_id'] ?? null,
                    'fecha' => $datos['fecha'],
                    'subtotal' => $subtotal,
                    'impuesto' => $impuesto,
                    'total' => $total,
                    'observaciones' => $datos['observaciones'] ?? null,
                ]);

                $compra->detalles()->delete();

                foreach ($datos['detalles'] as $detalle) {
                    DetalleCompra::create([
                        'compra_id' => $compra->id,
                        'producto_variante_id' => $detalle['producto_variante_id'],
                        'cantidad' => $detalle['cantidad'],
                        'costo_unitario' => $detalle['costo_unitario'],
                        'subtotal' => round($detalle['cantidad'] * $detalle['costo_unitario'], 2),
                    ]);
                }
            });
        } catch (\DomainException $e) {
            return redirect()->route('admin.compras.index')->with('error', $e->getMessage());
        }

        return redirect()->route('admin.compras.index')
            ->with('success', 'Compra actualizada correctamente.');
    }

    public function confirmar(string $id)
    {
        $compra = Compra::findOrFail($id);

        if (! $compra->puedePasarA(Compra::CONFIRMADA)) {
            return redirect()
                ->route('admin.compras.index')
                ->with('error', 'Esta compra no puede ser confirmada.');
        }

        $compra->update([
            'estado' => Compra::CONFIRMADA
        ]);

        return redirect()
            ->route('admin.compras.index')
            ->with('success', 'Compra confirmada correctamente.');
    }

    public function recibir(string $id, InventarioService $inventario)
    {
        try {
            DB::transaction(function () use ($id, $inventario) {
                $compra = Compra::with('detalles.productoVariante')
                    ->lockForUpdate()
                    ->findOrFail($id);

                $alcance = AlcanceSucursal::de(auth()->user());
                abort_if($alcance !== null && (int) $compra->sucursal_id !== $alcance, 403);

                if (! $compra->puedePasarA(Compra::RECIBIDA)) {
                    throw new \DomainException('Esta compra no puede ser recibida.');
                }

                foreach ($compra->detalles as $detalle) {
                    if ((int) $detalle->productoVariante->formato === 1) {
                        $inventario->ingresar($compra->sucursal_id, $detalle->producto_variante_id, $detalle->cantidad);
                    } else {
                        app(\App\Services\ClaveDigitalService::class)
                            ->sincronizarInventario($detalle->producto_variante_id, $compra->sucursal_id);
                    }
                }

                $compra->update(['estado' => Compra::RECIBIDA]);
            });
        } catch (\DomainException $e) {
            return redirect()->route('admin.compras.index')->with('error', $e->getMessage());
        }

        return redirect()->route('admin.compras.index')
            ->with('success', 'Compra recibida y existencias actualizadas correctamente.');
    }

    public function devolver(string $id, InventarioService $inventario)
    {
        try {
            DB::transaction(function () use ($id, $inventario) {
                $compra = Compra::with('detalles.productoVariante')->lockForUpdate()->findOrFail($id);

                if (! $compra->puedePasarA(Compra::DEVUELTA)) {
                    throw new \DomainException('Esta compra no puede devolverse.');
                }

                foreach ($compra->detalles as $detalle) {
                    // Solo los físicos tienen stock; las claves digitales se invalidan en su pantalla.
                    if ((int) $detalle->productoVariante->formato === 1) {
                        $inventario->descontar($compra->sucursal_id, $detalle->producto_variante_id, $detalle->cantidad);
                    }
                }

                $compra->update(['estado' => Compra::DEVUELTA]);
            });
        } catch (\DomainException $e) {
            return redirect()->route('admin.compras.index')->with('error', $e->getMessage());
        }

        return redirect()->route('admin.compras.index')
            ->with('success', 'Compra devuelta y existencias ajustadas correctamente.');
    }

    public function cancelar(string $id)
    {
        $compra = Compra::findOrFail($id);

        if (! $compra->puedePasarA(Compra::CANCELADA)) {
            return redirect()
                ->route('admin.compras.index')
                ->with('error', 'Esta compra no puede ser cancelada.');
        }

        $compra->update([
            'estado' => Compra::CANCELADA
        ]);

        return redirect()
            ->route('admin.compras.index')
            ->with('success', 'Compra cancelada correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    private function calcularTotales(array $datos): array
    {
        $subtotal = 0;

        foreach ($datos['detalles'] as $detalle) {
            $subtotal += round($detalle['cantidad'] * $detalle['costo_unitario'], 2);
        }

        $subtotal = round($subtotal, 2);

        $impuesto = $datos['tasa_isv'] === 'manual'
            ? round((float) $datos['impuesto'], 2)
            : round($subtotal * (float) $datos['tasa_isv'], 2);

        return [$subtotal, $impuesto, round($subtotal + $impuesto, 2)];
    }
}