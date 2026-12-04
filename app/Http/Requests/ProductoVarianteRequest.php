<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductoVarianteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'producto_id' => ['required', 'exists:productos,id'],
            'plataforma_id' => ['nullable', 'exists:plataformas,id'],
            'edicion_id' => ['nullable', 'exists:ediciones,id'],
            'sku' => ['required', 'string', 'max:80', Rule::unique('producto_variantes', 'sku')->ignore($this->route('variante'))],
            'codigo_barras' => ['nullable', 'string', 'max:100'],
            'nombre_variante' => ['nullable', 'string', 'max:150'],
            'formato' => ['required', 'integer', 'in:1,2'],
            'precio' => ['required', 'numeric', 'min:0'],
            'fecha_disponibilidad' => ['nullable', 'date'],
            'activo' => ['required', 'integer', 'in:0,1'],
        ];
    }
}
