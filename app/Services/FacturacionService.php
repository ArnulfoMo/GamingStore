<?php

namespace App\Services;

use App\Models\Facturas;
use App\Models\Venta;
use App\Models\RangosFacturacion;
use Illuminate\Support\Facades\DB;
use DomainException;

class FacturacionService
{
    public function generar(Venta $venta): Facturas
    {
        return DB::transaction(function () use ($venta) {

            $venta = Venta::with([
                'usuario',
                'sucursal.tienda',
            ])->lockForUpdate()->findOrFail($venta->id);

            if ((int) $venta->estado !== 2) {
                throw new DomainException(
                    'Solo se pueden facturar ventas pagadas.'
                );
            }
            $existente = Facturas::where('venta_id', $venta->id)
                ->first();

            if ($existente) {
                return $existente;
            }

            $tiendaId = $venta->sucursal?->tienda_id;

            if (!$tiendaId) {
                throw new DomainException(
                    'No se pudo determinar la tienda de la venta.'
                );
            }

            $rango = RangosFacturacion::where('tienda_id', $tiendaId)
                ->where('activo', 1)
                ->lockForUpdate()
                ->first();

            if (!$rango) {
                throw new DomainException(
                    'No existe un rango de facturación activo para esta tienda.'
                );
            }

            if (
                $rango->fecha_limite &&
                now()->startOfDay()->gt($rango->fecha_limite)
            ) {
                throw new DomainException(
                    'El rango de facturación está vencido.'
                );
            }

            $inicial = (int) $rango->rango_inicial;
            $final = (int) $rango->rango_final;

            $ultimo = $rango->ultimo_correlativo
                ? (int) $rango->ultimo_correlativo
                : $inicial - 1;

            $siguiente = $ultimo + 1;

            if ($siguiente < $inicial || $siguiente > $final) {
                throw new DomainException(
                    'El rango de facturación ya no tiene correlativos disponibles.'
                );
            }

            $numeroFactura = $this->formatearNumero(
                $siguiente,
                $rango->rango_inicial
            );

            $cliente = $venta->usuario;

            if (!$cliente) {
                throw new DomainException(
                    'No se encontró el cliente de la venta.'
                );
            }

            $rtnCliente = $cliente->RTN ?? null;

            $rtnEmisor = $venta->sucursal->tienda->RTN ?? null;

            if (!$rtnEmisor) {
                throw new DomainException(
                    'La tienda no tiene configurado su RTN.'
                );
            }
            
            if (!in_array((int) $venta->estado, [2, 3, 4], true)) {
                throw new DomainException(
                    'La venta no tiene un estado válido para facturación.'
                );
            }

            $pagoAprobado = $venta->pagos()
                ->where('estado', \App\Models\Pago::APROBADO)
                ->exists();

            if (!$pagoAprobado) {
                throw new DomainException(
                    'La venta todavía no tiene un pago aprobado.'
                );
            }

            $factura = Facturas::create([
                'venta_id' => $venta->id,
                'rango_facturacion_id' => $rango->id,
                'numero_factura' => $numeroFactura,
                'CAI' => $rango->cai,
                'RTN_emisor' => $rtnEmisor,
                'nombre_cliente' => $cliente->name,
                'RTN_cliente' => $rtnCliente,
                'subtotal' => $venta->subtotal,
                'descuento' => $venta->descuento,
                'tasa_isv' => $venta->tasa_isv,
                'ISV' => $venta->ISV,
                'total' => $venta->total,
                'fecha_emision' => now(),
                'estado' => 1,
            ]);

            $rango->update([
                'ultimo_correlativo' => $siguiente,
            ]);

            return $factura;
        });
    }

    private function formatearNumero(
        int $correlativo,
        string $rangoInicial
    ): string {
        return str_pad(
            (string) $correlativo,
            strlen($rangoInicial),
            '0',
            STR_PAD_LEFT
        );
    }
}
