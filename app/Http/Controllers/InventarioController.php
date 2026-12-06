<?php

namespace App\Http\Controllers;

use App\Http\Requests\ActualizarInventarioRequest;
use App\Models\Compra;
use App\Models\DetalleCompra;
use App\Models\Estanteria;
use App\Models\Inventario;
use App\Models\Sucursal;
use App\Services\InventarioService;
use Illuminate\Http\Request;
use App\Support\AlcanceSucursal;

class InventarioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Toda variante activa debe tener su fila (stock 0 si no hay nada),
        // así la ficha del cliente siempre muestra "Agotado" o "En stock".
        app(InventarioService::class)->completarVariantesSinInventario();

        $buscar = trim((string) $request->query('q'));
        $alcance = AlcanceSucursal::de($request->user());
        $sucursalId = $alcance ?? $request->integer('sucursal_id');   
        $soloAlertas = $request->boolean('alertas');
        $like = '%'.addcslashes($buscar, '%_\\').'%';

        $inventario = Inventario::with(['sucursal.tienda', 'estanteria', 'productoVariante.producto'])
            ->when($buscar !== '', function ($q) use ($like) {
                $q->whereHas('productoVariante', function ($v) use ($like) {
                    $v->where('sku', 'like', $like)
                        ->orWhere('codigo_barras', 'like', $like)
                        ->orWhere('nombre_variante', 'like', $like)
                        ->orWhereHas('producto', fn ($p) => $p->where('nombre', 'like', $like));
                });
            })
            ->when($sucursalId, fn ($q) => $q->where('sucursal_id', $sucursalId))
            ->when($soloAlertas, fn ($q) => $q->bajoMinimo())
            ->orderBy('sucursal_id')
            ->orderBy('id')
            ->paginate(15)
            ->withQueryString();

        $totalAlertas = Inventario::bajoMinimo()->when($alcance, fn ($q) => $q->where('sucursal_id', $alcance))->count();

        $sucursales = Sucursal::when($alcance, fn ($q) => $q->whereKey($alcance))->orderBy('nombre')->get();

        // Estanterías activas agrupadas por sucursal, para el selector de cada fila
        $estanterias = Estanteria::where('activo', 1)->orderBy('codigo')->get()->groupBy('sucursal_id');

        // Últimas entradas por compras recibidas (solo productos físicos)
        $entradas = DetalleCompra::with(['productoVariante.producto', 'compra.sucursal'])
            ->whereHas('compra', fn ($q) => $q->where('estado', Compra::RECIBIDA)->when($alcance, fn ($c) => $c->where('sucursal_id', $alcance)))
            ->whereHas('productoVariante', fn ($q) => $q->where('formato', 1))
            ->orderByDesc('id')
            ->limit(8)
            ->get();

        return view('admin.inventario.index', compact(
            'inventario', 'totalAlertas', 'sucursales', 'estanterias', 'entradas',
            'buscar', 'sucursalId', 'soloAlertas'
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
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ActualizarInventarioRequest $request, Inventario $inventario)
    {
        // El stock NO se edita aquí: solo cambia por compras recibidas y ventas.
        $inventario->update($request->validated());

        return back()->with('success', 'Inventario actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}