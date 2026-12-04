<?php

namespace App\Http\Controllers;

use App\Models\Inventario;
use App\Models\Pago;
use App\Models\User;
use App\Models\Venta;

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

        return view('admin.index', compact(
            'fechaActual', 'ingresosTotales', 'ingresosMes', 'ventasMes', 'usuariosRegistrados', 'alertasInventario', 'ultimasVentas',
        ));
    }
}
