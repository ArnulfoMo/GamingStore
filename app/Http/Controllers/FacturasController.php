<?php

namespace App\Http\Controllers;

use App\Models\Facturas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FacturasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $consulta = Facturas::query();

        if ($request->filled('buscar')) {
            $buscar = $request->buscar;

            $consulta->where(function ($q) use ($buscar) {
                $q->where('numero_factura', 'like', "%{$buscar}%")
                ->orWhere('CAI', 'like', "%{$buscar}%")
                ->orWhere('nombre_cliente', 'like', "%{$buscar}%")
                ->orWhere('RTN_cliente', 'like', "%{$buscar}%");
            });
        }

        if ($request->filled('estado')) {
            $consulta->where('estado', $request->estado);
        }

        if ($request->filled('desde')) {
            $consulta->whereDate('fecha_emision', '>=', $request->desde);
        }

        if ($request->filled('hasta')) {
            $consulta->whereDate('fecha_emision', '<=', $request->hasta);
        }

        $facturas = $consulta
            ->orderByDesc('fecha_emision')
            ->paginate(10)
            ->withQueryString();

        $totalFacturas = Facturas::count();

        $facturasEmitidas = Facturas::where('estado', 1)->count();

        $facturasAnuladas = Facturas::where('estado', 0)->count();

        $montoFacturado = Facturas::where('estado', 1)->sum('total');

        return view('admin.facturas.index', compact(
            'facturas',
            'totalFacturas',
            'facturasEmitidas',
            'facturasAnuladas',
            'montoFacturado'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Facturas $factura)
    {
        $factura->load(['venta.detalles','venta.sucursal.direccion','rangoFacturacion']);
        return view('admin.facturas.show', compact('factura'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(facturas $facturas)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, facturas $facturas)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(facturas $facturas)
    {
        //
    }

    /**
     * facturas clientes
     * @return \Illuminate\Contracts\View\View
     */
    public function clienteFacturas()
    {
        $usuarioId = auth()->id();

        $empleadoIds = DB::table('empleados')
            ->where('user_id', $usuarioId)
            ->select('id');

        $facturas = Facturas::with('venta')
            ->whereHas('venta', function ($query) use ($usuarioId, $empleadoIds) {
                $query->where('usuario_id', $usuarioId)
                    ->orWhereIn('empleado_id', $empleadoIds);
            })
            ->orderByDesc('fecha_emision')
            ->paginate(10);

        return view('cliente.facturas.index', compact('facturas'));
    }

    public function verClienteFactura($id)
    {
        $usuarioId = auth()->id();

        $empleadoIds = DB::table('empleados')
            ->where('user_id', $usuarioId)
            ->select('id');

        $factura = Facturas::with([
            'venta.detalles',
            'venta.sucursal.direccion',
            'rangoFacturacion'
        ])
        ->whereHas('venta', function ($query) use ($usuarioId, $empleadoIds) {
            $query->where('usuario_id', $usuarioId)
                ->orWhereIn('empleado_id', $empleadoIds);
        })
        ->findOrFail($id);

        return view('cliente.facturas.show', compact('factura'));
    }

}
