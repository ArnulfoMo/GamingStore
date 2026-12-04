<?php

namespace App\Http\Controllers;

use App\Http\Requests\CargarClavesRequest;
use App\Models\ClaveDigital;
use App\Models\ProductoVarianteCompra;
use App\Models\Sucursal;
use App\Services\ClaveDigitalService;
use DomainException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Support\AlcanceSucursal;

class ClaveDigitalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $alcance = AlcanceSucursal::de($request->user());
        $sucursalId = $alcance ?? $request->integer('sucursal_id');
        $varianteId = $request->integer('variante_id');
        $buscar = trim((string) $request->query('buscar', ''));
        $estado = $request->query('estado');
        $filtraEstado = in_array($estado, ['1', '2', '3'], true);

        // Resumen por variante y sucursal
        $resumen = ClaveDigital::query()->when($alcance, fn ($q) => $q->where('sucursal_id', $alcance))
            ->selectRaw(
                'producto_variante_id, sucursal_id, '
                .'SUM(estado = '.ClaveDigital::DISPONIBLE.') as disponibles, '
                .'SUM(estado = '.ClaveDigital::VENDIDA.') as vendidas, '
                .'SUM(estado = '.ClaveDigital::INVALIDADA.') as invalidadas'
            )
            ->groupBy('producto_variante_id', 'sucursal_id')
            ->with(['productoVariante.producto', 'sucursal'])
            ->get();

        // Listado: NUNCA se seleccionan codigo_encriptado ni codigo_hash
        $claves = ClaveDigital::query()
            ->select(['id', 'producto_variante_id', 'sucursal_id', 'venta_detalle_id', 'estado', 'fecha_venta', 'revelada_at', 'created_at'])
            ->with(['productoVariante.producto', 'sucursal'])
            ->when($sucursalId, fn ($q) => $q->where('sucursal_id', $sucursalId))
            ->when($varianteId, fn ($q) => $q->where('producto_variante_id', $varianteId))
            ->when($filtraEstado, fn ($q) => $q->where('estado', (int) $estado))
            ->when($buscar !== '', function ($query) use ($buscar) {
                $like = '%'.addcslashes($buscar, '%_\\').'%';
                $query->where(function ($filtro) use ($buscar, $like) {
                    $filtro->whereHas('productoVariante', function ($variante) use ($buscar, $like) {
                        $variante->where('sku', 'like', $like)
                            ->orWhereHas('producto', fn ($producto) => $producto->where('nombre', 'like', $like));
                        if (ctype_digit($buscar)) $variante->orWhere('id', (int) $buscar)->orWhere('producto_id', (int) $buscar);
                    });
                    if (ctype_digit($buscar)) $filtro->orWhere('id', (int) $buscar);
                });
            })
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $variantes = ProductoVarianteCompra::with('producto')
            ->where('formato', 2)
            ->where('activo', 1)
            ->get()
            ->sortBy(fn ($v) => $v->producto->nombre ?? '')
            ->values();

        $sucursales = Sucursal::where('activo', 1)->when($alcance, fn ($q) => $q->whereKey($alcance))->orderBy('nombre')->get();

        return view('admin.claves-digitales.index', compact(
            'resumen', 'claves', 'variantes', 'sucursales', 'sucursalId', 'varianteId', 'estado', 'buscar'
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
    public function store(CargarClavesRequest $request, ClaveDigitalService $servicio)
    {
        $texto = (string) $request->input('codigos', '');

        if ($request->hasFile('archivo')) {
            $texto .= "\n".$request->file('archivo')->get();
        }

        try {
            $r = $servicio->cargarLote(
                (int) $request->input('producto_variante_id'),
                (int) $request->input('sucursal_id'),
                $texto
            );
        } catch (DomainException $e) {
            // Las claves no se devuelven al formulario ni quedan en la sesión.
            return back()->withInput($request->except(['codigos', 'archivo']))->with('error', $e->getMessage());
        }

        $mensaje = "Lote procesado: {$r['insertados']} claves cargadas";
        if ($r['ya_existentes'] > 0) {
            $mensaje .= ", {$r['ya_existentes']} ya existían";
        }
        if ($r['repetidos_en_lote'] > 0) {
            $mensaje .= ", {$r['repetidos_en_lote']} repetidas dentro del lote";
        }
        if ($r['invalidos'] > 0) {
            $mensaje .= ", {$r['invalidos']} con formato inválido";
        }

        return redirect()->route('admin.claves-digitales.index')->with('success', $mensaje.'.');
    }

    /** Alterna una clave entre Disponible e Invalidada. Una clave vendida no se toca. */
    public function estado(ClaveDigital $clave)
    {
        $resultado = DB::transaction(function () use ($clave) {
            $actual = ClaveDigital::lockForUpdate()->findOrFail($clave->id);

            if ($actual->venta_detalle_id !== null || (int) $actual->estado === ClaveDigital::VENDIDA) {
                return ['error', 'No se puede cambiar una clave que ya fue vendida.'];
            }

            if ((int) $actual->estado === ClaveDigital::DISPONIBLE) {
                $actual->update(['estado' => ClaveDigital::INVALIDADA]);

                return ['success', 'Clave invalidada: ya no se venderá.'];
            }

            $actual->update(['estado' => ClaveDigital::DISPONIBLE]);

            return ['success', 'Clave habilitada nuevamente para la venta.'];
        });

        return back()->with($resultado[0], $resultado[1]);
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
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
