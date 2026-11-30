<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SucursalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $reglas = [
            'tienda_id' => ['required', 'exists:tiendas,id'],
            'direccion_id' => ['required', 'exists:direcciones,id'],
            'nombre' => ['required', 'string', 'max:120'],
            'telefono' => ['nullable', 'string', 'max:20'],
        ];

        // El estado solo se elige al editar; al crear, la sucursal nace activa.
        if ($this->route('sucursal')) {
            $reglas['activo'] = ['required', 'in:0,1'];
        }

        return $reglas;
    }

    public function messages(): array
    {
        return [
            'tienda_id.required' => 'Selecciona la tienda a la que pertenece la sucursal.',
            'tienda_id.exists' => 'La tienda seleccionada no existe.',
            'direccion_id.required' => 'Selecciona la dirección de la sucursal.',
            'direccion_id.exists' => 'La dirección seleccionada no existe.',
            'nombre.required' => 'El nombre de la sucursal es obligatorio.',
            'nombre.max' => 'El nombre no puede superar los 120 caracteres.',
            'telefono.max' => 'El teléfono no puede superar los 20 caracteres.',
            'activo.required' => 'Debes seleccionar un estado.',
            'activo.in' => 'El estado seleccionado no es válido.',
        ];
    }
}