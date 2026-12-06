<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ProductoVarianteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $videojuegoId = DB::table('productos')
            ->where('id', $this->input('producto_id'))
            ->value('videojuego_id');

        $skuRules = [$this->isMethod('POST') ? 'nullable' : 'required', 'string', 'max:80', Rule::unique('producto_variantes', 'sku')->ignore($this->route('variante'))];

        return [
            'producto_id' => ['required', 'exists:productos,id'],
            'plataforma_id' => ['nullable', 'exists:plataformas,id'],
            'edicion_id' => [
                'nullable',
                'integer',
                Rule::exists('ediciones', 'id')->where('videojuego_id', $videojuegoId),
            ],
            'sku' => $skuRules,
            'codigo_barras' => ['nullable', 'string', 'max:100'],
            'nombre_variante' => ['nullable', 'string', 'max:150'],
            'formato' => ['required', 'integer', 'in:1,2'],
            'precio' => ['required', 'numeric', 'min:0'],
            'fecha_disponibilidad' => ['nullable', 'date'],
            'activo' => ['required', 'integer', 'in:0,1'],
        ];
    }
}
