<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EmpleadoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $empleado = $this->route('empleado');

        return [
            'user_id' => ['required', 'exists:users,id', Rule::unique('empleados', 'user_id')->ignore($empleado)],
            'sucursal_id' => ['required', 'exists:sucursales,id'],
            'identidad' => ['required', 'string', 'max:14', Rule::unique('empleados', 'identidad')->ignore($empleado)],
            'primer_nombre' => ['required', 'string', 'max:60'],
            'segundo_nombre' => ['nullable', 'string', 'max:60'],
            'primer_apellido' => ['required', 'string', 'max:60'],
            'segund_apellido' => ['nullable', 'string', 'max:60'],
            'cargo' => ['required', 'string', 'max:80'],
            'salario' => ['required', 'numeric', 'min:0', 'max:9999999999'],
        ];
    }

    public function attributes(): array
    {
        return [
            'user_id' => 'usuario',
            'sucursal_id' => 'sucursal',
            'identidad' => 'identidad',
            'primer_nombre' => 'primer nombre',
            'segundo_nombre' => 'segundo nombre',
            'primer_apellido' => 'primer apellido',
            'segund_apellido' => 'segundo apellido',
        ];
    }

    public function messages(): array
    {
        return [
            'user_id.required' => 'Selecciona el usuario del empleado.',
            'user_id.exists' => 'El usuario seleccionado no existe.',
            'user_id.unique' => 'Este usuario ya está registrado como empleado.',
            'sucursal_id.required' => 'Selecciona la sucursal del empleado.',
            'sucursal_id.exists' => 'La sucursal seleccionada no existe.',
            'identidad.required' => 'La identidad es obligatoria.',
            'identidad.unique' => 'Esta identidad ya está registrada.',
            'identidad.max' => 'La identidad no puede superar los 14 caracteres.',
            'primer_nombre.required' => 'El primer nombre es obligatorio.',
            'primer_apellido.required' => 'El primer apellido es obligatorio.',
            '*.max' => 'El campo :attribute es demasiado largo.',
            'cargo.required' => 'El cargo es obligatorio.',
            'salario.required' => 'El salario es obligatorio.',
            'salario.numeric' => 'El salario debe ser un número.',
            'salario.min' => 'El salario no puede ser negativo.',
            'salario.max' => 'El salario es demasiado alto.',
        ];
    }
}