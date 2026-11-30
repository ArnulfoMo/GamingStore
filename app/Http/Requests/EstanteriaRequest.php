<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EstanteriaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $estanteria = $this->route('estanteria');

        $reglas = [
            'sucursal_id' => ['required', 'exists:sucursales,id'],
            // El código solo debe ser único dentro de la misma sucursal
            'codigo' => [
                'required', 'string', 'max:40',
                Rule::unique('estanterias', 'codigo')
                    ->where('sucursal_id', $this->input('sucursal_id'))
                    ->ignore($estanteria),
            ],
            'pasillo' => ['nullable', 'string', 'max:40'],
            'estante' => ['required', 'string', 'max:40'],
            'nivel' => ['nullable', 'string', 'max:40'],
            'descripcion' => ['nullable', 'string', 'max:255'],
        ];

        if ($estanteria) {
            $reglas['activo'] = ['required', 'in:0,1'];
        }

        return $reglas;
    }

    public function messages(): array
    {
        return [
            'sucursal_id.required' => 'Selecciona la sucursal de la estantería.',
            'sucursal_id.exists' => 'La sucursal seleccionada no existe.',
            'codigo.required' => 'El código de la estantería es obligatorio.',
            'codigo.unique' => 'Ya existe una estantería con ese código en esta sucursal.',
            'codigo.max' => 'El código no puede superar los 40 caracteres.',
            'pasillo.max' => 'El pasillo no puede superar los 40 caracteres.',
            'estante.required' => 'El estante es obligatorio.',
            'estante.max' => 'El estante no puede superar los 40 caracteres.',
            'nivel.max' => 'El nivel no puede superar los 40 caracteres.',
            'descripcion.max' => 'La descripción no puede superar los 255 caracteres.',
            'activo.required' => 'Debes seleccionar un estado.',
            'activo.in' => 'El estado seleccionado no es válido.',
        ];
    }
}