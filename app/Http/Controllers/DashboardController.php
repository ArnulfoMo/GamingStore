<?php

namespace App\Http\Controllers;

use App\Models\Inventario;
use App\Models\Pago;
use App\Models\User;
use App\Models\Venta;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $fechaActual = now('America/Tegucigalpa');
        $inicioMes = $fechaActual->copy()->startOfMonth()->utc();
        $finMes = $fechaActual->copy()->endOfMonth()->utc();

        $ingresosTotales = Pago::where('estado', Pago::APROBADO)
            ->whereHas('venta', fn ($venta) => $venta->whereNotIn('estado', [5, 6]))
            ->sum('monto');

        $ingresosMes = Pago::where('estado', Pago::APROBADO)
            ->whereBetween('fecha_pago', [$inicioMes, $finMes])
            ->whereHas('venta', fn ($venta) => $venta->whereNotIn('estado', [5, 6]))
            ->sum('monto');

        $ventasMes = Venta::whereBetween('fecha', [$inicioMes, $finMes])
            ->whereNotIn('estado', [5, 6])
            ->whereHas('pagos', fn ($pago) => $pago->where('estado', Pago::APROBADO))
            ->count();

        $usuariosRegistrados = User::count();
        $alertasInventario = Inventario::bajoMinimo()->count();
        $ultimasVentas = Venta::with('usuario')->orderByDesc('fecha')->orderByDesc('id')->limit(5)->get();

        //KPI´s faltantes
        $ventasConfirmadas = Venta::whereIn('estado', [2, 4])
            ->whereHas('pagos', fn ($pago) =>
                $pago->where('estado', Pago::APROBADO)
            );

        $ingresosTotalesConfirmados = (clone $ventasConfirmadas)->sum('total');

        $totalVentasConfirmadas = (clone $ventasConfirmadas)->count();

        $ticketPromedio = $totalVentasConfirmadas > 0
            ? $ingresosTotalesConfirmados / $totalVentasConfirmadas
            : 0;

        $ventasPorFormato = DB::table('ventas')
            ->join('detalle_ventas', 'ventas.id', '=', 'detalle_ventas.venta_id')
            ->join('producto_variantes', 'detalle_ventas.producto_variante_id', '=', 'producto_variantes.id')
            ->whereIn('ventas.estado', [2, 4])
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('pagos')
                    ->whereColumn('pagos.venta_id', 'ventas.id')
                    ->where('pagos.estado', Pago::APROBADO);
            })
            ->select(
                'ventas.id',
                DB::raw('MAX(producto_variantes.formato) as formato')
            )
            ->groupBy('ventas.id')
            ->get();

        $cantidadFisicas = $ventasPorFormato
            ->where('formato', 1)
            ->count();

        $cantidadDigitales = $ventasPorFormato
            ->where('formato', 2)
            ->count();

        $totalVentasPorFormato = $cantidadFisicas + $cantidadDigitales;

        $porcentajeFisicas = $totalVentasPorFormato > 0
            ? ($cantidadFisicas / $totalVentasPorFormato) * 100
            : 0;

        $porcentajeDigitales = $totalVentasPorFormato > 0
            ? ($cantidadDigitales / $totalVentasPorFormato) * 100
            : 0;

        // Ventas confirmadas agrupadas por videojuego
        $unidadesPorVideojuego = DB::table('detalle_ventas as dv')
            ->join('producto_variantes as pv', 'pv.id', '=', 'dv.producto_variante_id')
            ->join('productos as p', 'p.id', '=', 'pv.producto_id')
            ->join('videojuegos as vj', 'vj.id', '=', 'p.videojuego_id')
            ->join('ventas as v', 'v.id', '=', 'dv.venta_id')
            ->whereIn('v.estado', [2, 4])
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('pagos')
                    ->whereColumn('pagos.venta_id', 'v.id')
                    ->where('pagos.estado', Pago::APROBADO);
            })
            ->select(
                'vj.id as videojuego_id',
                DB::raw('SUM(dv.cantidad) as unidades_vendidas')
            )
            ->groupBy('vj.id');

        // Gráfico: ventas por plataforma
        $ventasPorPlataforma = DB::table('detalle_ventas as dv')
            ->join('producto_variantes as pv', 'pv.id', '=', 'dv.producto_variante_id')
            ->join('plataformas as pl', 'pl.id', '=', 'pv.plataforma_id')
            ->join('ventas as v', 'v.id', '=', 'dv.venta_id')
            ->whereIn('v.estado', [2, 4])
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('pagos')
                    ->whereColumn('pagos.venta_id', 'v.id')
                    ->where('pagos.estado', Pago::APROBADO);
            })
            ->select(
                'pl.nombre as plataforma',
                DB::raw('SUM(dv.cantidad) as unidades_vendidas')
            )
            ->groupBy('pl.id', 'pl.nombre')
            ->orderByDesc('unidades_vendidas')
            ->get();

        // Ranking: videojuegos más vendidos
        $videojuegosMasVendidos = DB::table('videojuegos as vj')
            ->joinSub(clone $unidadesPorVideojuego, 'ventas', function ($join) {
                $join->on('ventas.videojuego_id', '=', 'vj.id');
            })
            ->select(
                'vj.nombre',
                'ventas.unidades_vendidas'
            )
            ->orderByDesc('ventas.unidades_vendidas')
            ->limit(5)
            ->get();

        // Wishlist agrupada por videojuego
        $wishlistPorVideojuego = DB::table('lista_deseos as ld')
            ->join('producto_variantes as pv', 'pv.id', '=', 'ld.producto_variante_id')
            ->join('productos as p', 'p.id', '=', 'pv.producto_id')
            ->whereNotNull('p.videojuego_id')
            ->select(
                'p.videojuego_id',
                DB::raw('COUNT(DISTINCT ld.usuario_id) as usuarios_interesados')
            )
            ->groupBy('p.videojuego_id');

        // Sugerencias de compra y posibles promociones
        $sugerenciasCompra = DB::table('videojuegos as vj')
            ->joinSub(clone $wishlistPorVideojuego, 'wishlist', function ($join) {
                $join->on('wishlist.videojuego_id', '=', 'vj.id');
            })
            ->leftJoinSub(clone $unidadesPorVideojuego, 'ventas', function ($join) {
                $join->on('ventas.videojuego_id', '=', 'vj.id');
            })
            ->where('vj.activo', 1)
            ->select(
                'vj.nombre',
                'wishlist.usuarios_interesados',
                DB::raw('COALESCE(ventas.unidades_vendidas, 0) as unidades_vendidas')
            )
            ->orderByDesc('wishlist.usuarios_interesados')
            ->orderBy('unidades_vendidas')
            ->limit(5)
            ->get();

        // Promociones vigentes
        $promocionesActivas = DB::table('promociones as pr')
            ->leftJoin('promocion_productos as pp', 'pp.promocion_id', '=', 'pr.id')
            ->where('pr.activo', 1)
            ->where('pr.fecha_inicio', '<=', $fechaActual)
            ->where('pr.fecha_fin', '>=', $fechaActual)
            ->select(
                'pr.id',
                'pr.nombre',
                'pr.tipo_descuento',
                'pr.valor_descuento',
                'pr.fecha_fin',
                DB::raw('COUNT(pp.producto_variante_id) as productos_asociados')
            )
            ->groupBy(
                'pr.id',
                'pr.nombre',
                'pr.tipo_descuento',
                'pr.valor_descuento',
                'pr.fecha_fin'
            )
            ->orderBy('pr.fecha_fin')
            ->get();







        return view('admin.index', compact(
            'fechaActual', 'ingresosTotales', 'ingresosMes', 'ventasMes', 'usuariosRegistrados', 'alertasInventario', 'ultimasVentas',

            'ingresosTotalesConfirmados','ticketPromedio','cantidadFisicas',
            'cantidadDigitales','porcentajeFisicas','porcentajeDigitales',
            'ventasPorPlataforma','videojuegosMasVendidos','sugerenciasCompra',
            'promocionesActivas',
        ));
    }
}
