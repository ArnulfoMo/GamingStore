<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CompraRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'proveedor_id' => ['required', 'exists:proveedores,id'],
            'sucursal_id' => ['required', 'exists:sucursales,id'],
            'empleado_id' => [
                'nullable',
                Rule::exists('empleados', 'id')->where('sucursal_id', $this->input('sucursal_id')),
            ],
            'fecha' => ['required', 'date'],
            'impuesto' => ['required', 'numeric', 'min:0', 'max:9999999999'],
            'tasa_isv' => ['required', 'in:0.15,0,manual'], 
            'observaciones' => ['nullable', 'string', 'max:2000'],

            'detalles' => ['required', 'array', 'min:1', 'max:100'],
            'detalles.*.producto_variante_id' => ['required', 'exists:producto_variantes,id', 'distinct'],
            'detalles.*.cantidad' => ['required', 'integer', 'min:1', 'max:100000'],
            'detalles.*.costo_unitario' => ['required', 'numeric', 'min:0.01', 'max:9999999999'],
        ];
    }

    public function attributes(): array
    {
        return [
            'proveedor_id' => 'proveedor',
            'sucursal_id' => 'sucursal',
            'empleado_id' => 'empleado',
            'detalles.*.producto_variante_id' => 'producto',
            'detalles.*.cantidad' => 'cantidad',
            'detalles.*.costo_unitario' => 'costo unitario',
        ];
    }

    public function messages(): array
    {
        return [
            'proveedor_id.required' => 'Selecciona un proveedor.',
            'proveedor_id.exists' => 'El proveedor seleccionado no existe.',
            'sucursal_id.required' => 'Selecciona la sucursal que recibirá la compra.',
            'sucursal_id.exists' => 'La sucursal seleccionada no existe.',
            'empleado_id.exists' => 'El empleado seleccionado no pertenece a esa sucursal.',
            'fecha.required' => 'La fecha de la compra es obligatoria.',
            'fecha.date' => 'La fecha no es válida.',
            'impuesto.required' => 'El impuesto es obligatorio (puede ser 0).',
            'impuesto.numeric' => 'El impuesto debe ser un número.',
            'impuesto.min' => 'El impuesto no puede ser negativo.',
            'detalles.required' => 'Agrega al menos un producto a la compra.',
            'detalles.min' => 'Agrega al menos un producto a la compra.',
            'tasa_isv.required' => 'Selecciona el tipo de ISV.',
            'tasa_isv.in' => 'El tipo de ISV seleccionado no es válido.',
            'detalles.*.producto_variante_id.required' => 'Selecciona el producto de cada renglón.',
            'detalles.*.producto_variante_id.exists' => 'Uno de los productos seleccionados no existe.',
            'detalles.*.producto_variante_id.distinct' => 'No repitas el mismo producto en la compra: suma la cantidad en un solo renglón.',
            'detalles.*.cantidad.required' => 'Indica la cantidad de cada producto.',
            'detalles.*.cantidad.integer' => 'La cantidad debe ser un número entero.',
            'detalles.*.cantidad.min' => 'La cantidad mínima es 1.',
            'detalles.*.costo_unitario.required' => 'Indica el costo unitario de cada producto.',
            'detalles.*.costo_unitario.numeric' => 'El costo unitario debe ser un número.',
            'detalles.*.costo_unitario.min' => 'El costo unitario debe ser mayor que 0.',
            ];
    }
}