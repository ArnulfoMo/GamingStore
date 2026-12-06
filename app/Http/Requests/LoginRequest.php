<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'email', 'max:254'],
            'password' => [
                'bail', 'required', 'string', 'max:72',
                function ($attribute, $value, $fail) {
                    if (strlen($value) > 72 || str_contains($value, "\0")) {
                        $fail('La contraseña no es válida.');
                    }
                },
            ],
            'remember' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.required' => 'Escribe tu correo electrónico.',
            'email.email' => 'Introduce un correo electrónico válido.',
            'email.max' => 'El correo no puede superar los 254 caracteres.',
            'password.required' => 'Escribe tu contraseña.',
            'password.string' => 'La contraseña debe ser texto.',
            'password.max' => 'La contraseña no es válida.',
            'remember.boolean' => 'La opción de recordar sesión no es válida.',
        ];
    }
}
