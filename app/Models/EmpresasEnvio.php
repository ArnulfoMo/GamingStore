<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmpresasEnvio extends Model
{
    protected $table = 'empresas_envio';

    protected $fillable = [
        'nombre',
        'telefono',
        'correo',
        'sitio_web',
        'activo'
    ];

    public function envios()
    {
        return $this->hasMany(Envios::class, 'empresa_envio_id');
    }
}