<?php

namespace App\Support;

use App\Models\Empleado;
use App\Models\User;

class AlcanceSucursal
{
    /**
     * null = sin restricción (administrador).
     * int  = única sucursal que el operador puede ver y modificar.
     */
    public static function de(?User $usuario): ?int
    {
        abort_unless($usuario, 403);

        if ($usuario->isAdmin()) {
            return null;
        }

        $sucursalId = Empleado::where('user_id', $usuario->id)->value('sucursal_id');

        abort_if($sucursalId === null, 403, 'Tu usuario no está asociado a una sucursal.');

        return (int) $sucursalId;
    }
}