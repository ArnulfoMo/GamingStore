<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ListaDeseo extends Model
{
    protected $table = 'lista_deseos';

    const UPDATED_AT =null;

    protected $fillable = [
        'usuario_id', 
        'producto_variante_id'
    ];

    public function usuario()  
    { 
        return $this->belongsTo(User::class, 'usuario_id'); 
    }

    public function variante() 
    { 
        return $this->belongsTo(Producto_variantes::class, 'producto_variante_id'); 
    }

}
