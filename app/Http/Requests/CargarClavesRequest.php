<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CargarClavesRequest extends FormRequest
{
    public function authorize(): bool
    {
        
        return true;
    }

    public function rules(): array
    {
        return [
            'producto_variante_id' => [
                'required',
                Rule::exists('producto_variantes', 'id')->where('formato', 2)->where('activo', 1),
            ],
            'sucursal_id' => [
                'required',
                Rule::exists('sucursales', 'id')->where('activo', 1),
            ],
            'codigos' => ['nullable', 'string', 'max:200000', 'required_without:archivo'],
            'archivo' => ['nullable', 'file', 'mimes:txt,csv', 'max:1024'],
        ];
    }

    public function attributes(): array
    {
        return [
            'producto_variante_id' => 'variante',
            'sucursal_id' => 'sucursal',
            'codigos' => 'claves',
            'archivo' => 'archivo',
        ];
    }

    public function messages(): array
    {
        return [
            'codigos.required_without' => 'Escribe las claves o sube un archivo.',
            'producto_variante_id.exists' => 'Selecciona una variante digital activa.',
        ];
    }
}