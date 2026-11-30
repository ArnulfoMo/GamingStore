<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ActualizarInventarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        
        return true;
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