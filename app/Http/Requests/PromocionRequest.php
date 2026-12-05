<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PromocionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $reglaValor = (int) $this->input('tipo_descuento') === 1
            ? ['required', 'numeric', 'min:0.01', 'max:100']
            : ['required', 'numeric', 'min:0.01'];

        return [
            'nombre' => ['required', 'string', 'max:150'],
            'descripcion' => ['nullable', 'string'],
            'tipo_descuento' => ['required', 'integer', 'in:1,2'],
            'valor_descuento' => $reglaValor,
            'fecha_inicio' => ['required', 'date'],
            'fecha_fin' => ['required', 'date', 'after:fecha_inicio'],
            'activo' => ['required', 'integer', 'in:0,1'],
            'variantes' => ['nullable', 'array'],
            'variantes.*' => ['integer', 'exists:producto_variantes,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'valor_descuento.max' => 'El porcentaje no puede superar 100%.',
        ];
    }
}
