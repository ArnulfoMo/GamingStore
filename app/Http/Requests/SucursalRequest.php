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
            'nombre' => ['required', 'string', 'max:120'],
            'telefono' => ['nullable', 'string', 'max:20'],

            // Dirección de la sucursal
            'departamento' => ['required', 'string', 'max:100'],
            'ciudad' => ['required', 'string', 'max:100'],
            'colonia' => ['nullable', 'string', 'max:120'],
            'calle' => ['nullable', 'string', 'max:255'],
            'referencia' => ['nullable', 'string', 'max:255'],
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
            'nombre.required' => 'El nombre de la sucursal es obligatorio.',
            'nombre.max' => 'El nombre no puede superar los 120 caracteres.',
            'telefono.max' => 'El teléfono no puede superar los 20 caracteres.',
            'departamento.required' => 'Selecciona el departamento.',
            'departamento.max' => 'El departamento no puede superar los 100 caracteres.',
            'ciudad.required' => 'La ciudad es obligatoria.',
            'ciudad.max' => 'La ciudad no puede superar los 100 caracteres.',
            'colonia.max' => 'La colonia no puede superar los 120 caracteres.',
            'calle.max' => 'La calle no puede superar los 255 caracteres.',
            'referencia.max' => 'La referencia no puede superar los 255 caracteres.',
            'activo.required' => 'Debes seleccionar un estado.',
            'activo.in' => 'El estado seleccionado no es válido.',
        ];
    }
}