<?php

namespace App\Http\Controllers;

use App\Models\Compra;
use App\Models\DetalleCompra;
use App\Models\Proveedor;
use App\Models\Sucursal;
use App\Models\Empleado;
use App\Models\ProductoVarianteCompra;
use App\Models\Inventario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class CompraController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $compras = Compra::with([
            'proveedor',
            'sucursal',
            'empleado'
        ])->orderBy('id', 'desc')->paginate(10);
        $alcance = AlcanceSucursal::de(auth()->user());
        $buscar = trim((string) $request->query('buscar', ''));

        $compras = Compra::with(['proveedor', 'sucursal', 'empleado'])
            ->when($alcance, fn ($q) => $q->where('sucursal_id', $alcance))
            ->when($buscar !== '', function ($query) use ($buscar) {
                $like = '%'.addcslashes($buscar, '%_\\').'%';
                $query->where(function ($filtro) use ($buscar, $like) {
                    $filtro->whereHas('proveedor', fn ($p) => $p->where('nombre', 'like', $like))
                        ->orWhereHas('empleado', fn ($e) => $e->where('identidad', 'like', $like)
                            ->orWhere('primer_nombre', 'like', $like)->orWhere('primer_apellido', 'like', $like)
                            ->orWhereHas('user', fn ($u) => $u->where('name', 'like', $like)))
                        ->orWhereHas('sucursal', fn ($s) => $s->where('nombre', 'like', $like));
                    if (ctype_digit($buscar)) $filtro->orWhere('id', (int) $buscar);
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
    public function store(Request $request)
{
    $datos = $request->validate([
        'proveedor_id' => 'required|exists:proveedores,id',
        'sucursal_id' => 'required|exists:sucursales,id',
        'empleado_id' => 'nullable|exists:empleados,id',
        'fecha' => 'required|date',
        'impuesto' => 'required|numeric|min:0',
        'observaciones' => 'nullable|string',

        'detalles' => 'required|array|min:1',
        'detalles.*.producto_variante_id' => [
            'required',
            'exists:producto_variantes,id',
            'distinct'
        ],
        'detalles.*.cantidad' => 'required|integer|min:1',
        'detalles.*.costo_unitario' => 'required|numeric|min:0.01',
    ]);

    DB::transaction(function () use ($datos) {

        $subtotalGeneral = 0;

        foreach ($datos['detalles'] as $detalle) {
            $subtotalGeneral +=
                $detalle['cantidad'] * $detalle['costo_unitario'];
        }

        $subtotalGeneral = round($subtotalGeneral, 2);
        $impuesto = round($datos['impuesto'], 2);
        $total = round($subtotalGeneral + $impuesto, 2);

        $compra = Compra::create([
            'proveedor_id' => $datos['proveedor_id'],
            'sucursal_id' => $datos['sucursal_id'],
            'empleado_id' => $datos['empleado_id'] ?? null,
            'fecha' => $datos['fecha'],
            'subtotal' => $subtotalGeneral,
            'impuesto' => $impuesto,
            'total' => $total,
            'estado' => Compra::PENDIENTE,
            'observaciones' => $datos['observaciones'] ?? null,
        ]);

        foreach ($datos['detalles'] as $detalle) {

            $subtotalDetalle = round(
                $detalle['cantidad'] * $detalle['costo_unitario'],
                2
            );

            DetalleCompra::create([
                'compra_id' => $compra->id,
                'producto_variante_id' => $detalle['producto_variante_id'],
                'cantidad' => $detalle['cantidad'],
                'costo_unitario' => $detalle['costo_unitario'],
                'subtotal' => $subtotalDetalle,
            ]);
        }
    });

    return redirect()
        ->route('admin.compras.index')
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
    
public function update(Request $request, string $id)
{
    $compra = Compra::findOrFail($id);

    if ($compra->estado != Compra::PENDIENTE) {
        return redirect()
            ->route('admin.compras.index')
            ->with('error', 'Solo se pueden editar compras pendientes.');
    }

    $datos = $request->validate([
        'proveedor_id' => 'required|exists:proveedores,id',
        'sucursal_id' => 'required|exists:sucursales,id',
        'empleado_id' => 'nullable|exists:empleados,id',
        'fecha' => 'required|date',
        'impuesto' => 'required|numeric|min:0',
        'observaciones' => 'nullable|string',

        'detalles' => 'required|array|min:1',
        'detalles.*.producto_variante_id' => [
            'required',
            'exists:producto_variantes,id',
            'distinct'
        ],
        'detalles.*.cantidad' => 'required|integer|min:1',
        'detalles.*.costo_unitario' => 'required|numeric|min:0.01',
    ]);

    DB::transaction(function () use ($compra, $datos) {

        $subtotalGeneral = 0;

        foreach ($datos['detalles'] as $detalle) {
            $subtotalGeneral +=
                $detalle['cantidad'] * $detalle['costo_unitario'];
        }

        $subtotalGeneral = round($subtotalGeneral, 2);
        $impuesto = round($datos['impuesto'], 2);
        $total = round($subtotalGeneral + $impuesto, 2);

        $compra->update([
            'proveedor_id' => $datos['proveedor_id'],
            'sucursal_id' => $datos['sucursal_id'],
            'empleado_id' => $datos['empleado_id'] ?? null,
            'fecha' => $datos['fecha'],
            'subtotal' => $subtotalGeneral,
            'impuesto' => $impuesto,
            'total' => $total,
            'observaciones' => $datos['observaciones'] ?? null,
        ]);

        $compra->detalles()->delete();

        foreach ($datos['detalles'] as $detalle) {

            $subtotalDetalle = round(
                $detalle['cantidad'] * $detalle['costo_unitario'],
                2
            );

            DetalleCompra::create([
                'compra_id' => $compra->id,
                'producto_variante_id' => $detalle['producto_variante_id'],
                'cantidad' => $detalle['cantidad'],
                'costo_unitario' => $detalle['costo_unitario'],
                'subtotal' => $subtotalDetalle,
            ]);
        }
    });

    return redirect()
        ->route('admin.compras.index')
        ->with('success', 'Compra actualizada correctamente.');
}
    
    public function confirmar(string $id)
{
    $compra = Compra::findOrFail($id);

    if (!$compra->puedePasarA(Compra::CONFIRMADA)) {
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
     
     public function recibir(string $id)
{
    $compra = Compra::with('detalles')->findOrFail($id);

    if (!$compra->puedePasarA(Compra::RECIBIDA)) {
        return redirect()
            ->route('admin.compras.index')
            ->with('error', 'Esta compra no puede ser recibida.');
    }

    DB::transaction(function () use ($compra) {

        foreach ($compra->detalles as $detalle) {

            $inventario = Inventario::firstOrCreate(
                [
                    'sucursal_id' => $compra->sucursal_id,
                    'producto_variante_id' => $detalle->producto_variante_id,
                ],
                [
                    'stock' => 0,
                    'stock_minimo' => 0,
                    'estanteria_id' => null,
                ]
            );

            $inventario->increment('stock', $detalle->cantidad);
        }

        $compra->update([
            'estado' => Compra::RECIBIDA
        ]);
    });

    return redirect()
        ->route('admin.compras.index')
        ->with('success', 'Compra recibida y existencias actualizadas correctamente.');
}
    
    public function cancelar(string $id)
{
    $compra = Compra::findOrFail($id);

    if (!$compra->puedePasarA(Compra::CANCELADA)) {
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
}
