<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Support\AlcanceSucursal;

class ActualizarInventarioRequest extends FormRequest
{
    public function authorize(): bool
    {
    
    $alcance = AlcanceSucursal::de($this->user());

    return $alcance === null || $alcance === (int) $this->route('inventario')->sucursal_id;
    }

    public function rules(): array
    {
        $inventario = $this->route('inventario');

        return [
            'stock_minimo' => ['required', 'integer', 'min:0', 'max:100000'],
            // La estantería debe existir, estar activa y ser de la MISMA sucursal
            'estanteria_id' => [
                'nullable',
                Rule::exists('estanterias', 'id')
                    ->where('sucursal_id', $inventario->sucursal_id)
                    ->where('activo', 1),
            ],
        ];
    }

    public function attributes(): array
    {
        return [
            'stock_minimo' => 'stock mínimo',
            'estanteria_id' => 'estantería',
        ];
    }
}