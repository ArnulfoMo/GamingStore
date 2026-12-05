<?php

namespace App\Http\Controllers;

use App\Models\Pago;
use App\Models\Venta;
use Illuminate\Support\Facades\DB;

class ReportesController extends Controller
{
    public function index()
    {
        $fechaActual = now('America/Tegucigalpa');
        $inicioMes = $fechaActual->copy()->startOfMonth()->utc();
        $finMes = $fechaActual->copy()->endOfMonth()->utc();

        $ventasDelMes = Venta::whereBetween('fecha', [$inicioMes, $finMes])
            ->whereNotIn('estado', [5, 6])
            ->whereHas('pagos', fn ($pago) => $pago->where('estado', Pago::APROBADO));

        $cantidadVentas = (clone $ventasDelMes)->count();
        $ingresosMes = Pago::where('estado', Pago::APROBADO)
            ->whereBetween('fecha_pago', [$inicioMes, $finMes])
            ->whereHas('venta', fn ($venta) => $venta->whereNotIn('estado', [5, 6]))
            ->sum('monto');

        $ingresosDiarios = Pago::where('estado', Pago::APROBADO)
            ->whereBetween('fecha_pago', [$inicioMes, $finMes])
            ->whereHas('venta', fn ($venta) => $venta->whereNotIn('estado', [5, 6]))
            ->selectRaw('DATE(fecha_pago) as dia, SUM(monto) as total')
            ->groupBy('dia')
            ->orderBy('dia')
            ->get();

        $juegosMasVendidos = DB::table('detalle_ventas as dv')
            ->join('producto_variantes as pv', 'pv.id', '=', 'dv.producto_variante_id')
            ->join('productos as p', 'p.id', '=', 'pv.producto_id')
            ->join('videojuegos as vj', 'vj.id', '=', 'p.videojuego_id')
            ->join('ventas as v', 'v.id', '=', 'dv.venta_id')
            ->whereBetween('v.fecha', [$inicioMes, $finMes])
            ->whereNotIn('v.estado', [5, 6])
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('pagos')
                    ->whereColumn('pagos.venta_id', 'v.id')
                    ->where('pagos.estado', Pago::APROBADO);
            })
            ->select('vj.nombre', DB::raw('SUM(dv.cantidad) as unidades_vendidas'))
            ->groupBy('vj.id', 'vj.nombre')
            ->orderByDesc('unidades_vendidas')
            ->limit(5)
            ->get();

        $ventasPorPlataforma = DB::table('detalle_ventas as dv')
            ->join('producto_variantes as pv', 'pv.id', '=', 'dv.producto_variante_id')
            ->join('plataformas as pl', 'pl.id', '=', 'pv.plataforma_id')
            ->join('ventas as v', 'v.id', '=', 'dv.venta_id')
            ->whereBetween('v.fecha', [$inicioMes, $finMes])
            ->whereNotIn('v.estado', [5, 6])
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('pagos')
                    ->whereColumn('pagos.venta_id', 'v.id')
                    ->where('pagos.estado', Pago::APROBADO);
            })
            ->select('pl.nombre as plataforma', DB::raw('SUM(dv.cantidad) as unidades_vendidas'))
            ->groupBy('pl.id', 'pl.nombre')
            ->orderByDesc('unidades_vendidas')
            ->get();

        $ventasPorFormato = DB::table('detalle_ventas as dv')
            ->join('producto_variantes as pv', 'pv.id', '=', 'dv.producto_variante_id')
            ->join('ventas as v', 'v.id', '=', 'dv.venta_id')
            ->whereBetween('v.fecha', [$inicioMes, $finMes])
            ->whereNotIn('v.estado', [5, 6])
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('pagos')
                    ->whereColumn('pagos.venta_id', 'v.id')
                    ->where('pagos.estado', Pago::APROBADO);
            })
            ->selectRaw("CASE WHEN pv.formato = 2 THEN 'Digital' ELSE 'Físico' END as formato, SUM(dv.cantidad) as unidades_vendidas")
            ->groupBy('pv.formato')
            ->get();

        return view('admin.reportes.index', compact(
            'fechaActual', 'cantidadVentas', 'ingresosMes', 'juegosMasVendidos',
            'ingresosDiarios', 'ventasPorPlataforma', 'ventasPorFormato'
        ));
    }
}
