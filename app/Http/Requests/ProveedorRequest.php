<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProveedorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required','string','max:150'],
            'rtn' => ['nullable','string','max:20', Rule::unique('proveedores', 'rtn')->ignore($this->route('proveedor'))],
            'contacto' => ['nullable','string','max:120'],
            'telefono' => ['nullable','string','max:20'],
            'correo' => ['nullable','email','max:150'],
            'direccion' => ['nullable','string','max:255'],
            'activo' => ['required','boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'El nombre del proveedor es obligatorio.',
            'nombre.max' => 'El nombre no puede superar los 150 caracteres.',

            'rtn.unique' => 'Este RTN ya está registrado.',
            'rtn.max' => 'El RTN no puede superar los 20 caracteres.',

            'contacto.max' => 'El contacto no puede superar los 120 caracteres.',

            'telefono.max' => 'El teléfono no puede superar los 20 caracteres.',

            'correo.email' => 'Introduce un correo electrónico válido.',
            'correo.max' => 'El correo no puede superar los 150 caracteres.',

            'direccion.max' => 'La dirección no puede superar los 255 caracteres.',

            'activo.required' => 'Debes seleccionar un estado.',
            'activo.boolean' => 'El estado seleccionado no es válido.',
        ];
    }
}
