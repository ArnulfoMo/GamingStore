<?php

namespace App\Http\Controllers;

use App\Models\Pago;
use App\Models\Venta;
use App\Services\ClaveDigitalService;
use App\Services\InventarioService;
use DomainException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\Services\FacturacionService;

class VentaController extends Controller
{
    public function index(Request $request)
    {
        $query = Venta::with(['usuario', 'pagos', 'sucursal'])->orderByDesc('id');

        if ($request->filled('buscar')) {
            $buscar = trim((string) $request->input('buscar'));
            $query->where(function ($q) use ($buscar) {
                $q->where('numero_orden', 'like', "%{$buscar}%")
                    ->orWhere('id', $buscar)
                    ->orWhereHas('usuario', function ($u) use ($buscar) {
                        $u->where('name', 'like', "%{$buscar}%")
                            ->orWhere('email', 'like', "%{$buscar}%");
                    });
            });
        }

        if ($request->filled('estado')) {
            $query->where('estado', $request->input('estado'));
        }

        $ventas = $query->paginate(15)->withQueryString();

        return view('admin.ventas.index', compact('ventas'));
    }

    public function show(Venta $venta)
    {
        $venta->load(['usuario', 'pagos', 'detalles', 'sucursal', 'direccion']);

        return view('admin.ventas.show', compact('venta'));
    }

    public function updateEstado(Request $request, Venta $venta, InventarioService $inventario, ClaveDigitalService $claves, FacturacionService $facturacion)
    {
        $nuevo = (int) $request->validate([
            'estado' => ['required', Rule::in(array_keys(Venta::ESTADOS))],
        ])['estado'];

        try {
            DB::transaction(function () use ($venta, $nuevo, $inventario, $claves, $facturacion) {
                $venta = Venta::whereKey($venta->id)->lockForUpdate()->firstOrFail();

                if (! in_array($nuevo, $venta->transicionesPermitidas(), true)) {
                    throw new DomainException('No se puede cambiar de "'.$venta->etiquetaEstado().'" a "'.Venta::ESTADOS[$nuevo].'".');
                }

                if ($nuevo === 2) {
                    $venta->pagos()->where('estado', Pago::PENDIENTE)
                        ->update(['estado' => Pago::APROBADO, 'fecha_pago' => now()]);
                }

                if (in_array($nuevo, [5, 6], true)) {
                    $this->devolverExistencias($venta, $inventario, $claves);
                    $venta->pagos()->where('estado', Pago::PENDIENTE)->update(['estado' => Pago::CANCELADO]);
                    $venta->pagos()->where('estado', Pago::APROBADO)->update(['estado' => Pago::REEMBOLSADO]);
                }

                $venta->update(['estado' => $nuevo]);
                
                if ($nuevo === 2) {
                    try {
                        $facturacion->generar($venta);
                    } catch (DomainException $e) {
                        return back()->withErrors([
                            'factura' => $e->getMessage()
                        ]);
                    }
                }
            });
        } catch (DomainException $e) {
            return back()->withErrors(['estado' => $e->getMessage()]);
        }

        return back()->with('status', 'Estado de la venta actualizado correctamente.');


    }

    private function devolverExistencias(Venta $venta, InventarioService $inventario, ClaveDigitalService $claves): void
    {
        $detalles = $venta->detalles()->with('variante')->get();

        $preventas = DB::table('producto_variantes as pv')
            ->join('productos as p', 'p.id', '=', 'pv.producto_id')
            ->join('videojuegos as v', 'v.id', '=', 'p.videojuego_id')
            ->whereIn('pv.id', $detalles->pluck('producto_variante_id'))
            ->where('v.es_preventa', 1)
            ->where(fn ($q) => $q->whereNull('v.fecha_lanzamiento')->orWhere('v.fecha_lanzamiento', '>', $venta->fecha->toDateString()))
            ->pluck('pv.id')
            ->map(fn ($id) => (int) $id)
            ->all();

        foreach ($detalles as $d) {
            if ((int) $d->variante->formato === 2) {
                $claves->liberar($d->id);
            } elseif (! in_array((int) $d->producto_variante_id, $preventas, true)) {
                $inventario->ingresar((int) $venta->sucursal_id, (int) $d->producto_variante_id, (int) $d->cantidad);
            }
        }
    }
}