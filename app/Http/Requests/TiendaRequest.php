<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TiendaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; 
    }

    public function rules(): array
    {
        return [
            'nombre_tienda' => ['required', 'string', 'max:150'],
            'RTN' => ['required', 'string', 'max:20', Rule::unique('tiendas', 'RTN')->ignore($this->route('tienda'))],
            'telefono' => ['nullable', 'string', 'max:20'],
            'correo' => ['nullable', 'email', 'max:254'],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre_tienda.required' => 'El nombre de la tienda es obligatorio.',
            'nombre_tienda.max' => 'El nombre no puede superar los 150 caracteres.',
            'RTN.required' => 'El RTN es obligatorio.',
            'RTN.unique' => 'Este RTN ya está registrado.',
            'RTN.max' => 'El RTN no puede superar los 20 caracteres.',
            'telefono.max' => 'El teléfono no puede superar los 20 caracteres.',
            'correo.email' => 'Introduce un correo electrónico válido.',
            'correo.max' => 'El correo no puede superar los 254 caracteres.',
        ];
    }
}