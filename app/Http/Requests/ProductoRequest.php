<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ProductoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $producto = $this->route('producto');
        $varianteId = $producto
            ? DB::table('producto_variantes')->where('producto_id', $producto->id)->value('id')
            : null;

        return [
            'categoria_id' => ['required', 'exists:categorias,id'],
            'nombre' => ['required', 'string', 'max:180'],
            'descripcion' => ['nullable', 'string'],
            'imagen' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'sku' => ['required', 'string', 'max:80', Rule::unique('producto_variantes', 'sku')->ignore($varianteId)],
            'codigo_barras' => ['nullable', 'string', 'max:100'],
            'precio' => ['required', 'numeric', 'min:0'],
            'activo' => ['required', 'integer', 'in:0,1'],
        ];
    }
}
