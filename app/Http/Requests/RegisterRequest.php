<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150', 'regex:/\A\p{L}[\p{L}\p{M} .\x{27}\x{2019}-]*\z/u'],
            'gamertag' => ['required', 'string', 'max:50', 'regex:/\A[\p{L}\p{N}][\p{L}\p{M}\p{N} ._-]*\z/u', 'unique:users,gamertag'],
            'email' => ['required', 'email', 'max:254', 'unique:users,email'],
            'password' => [
                'bail', 'required', 'string', 'min:15', 'max:72', 'confirmed',
                function ($attribute, $value, $fail) {
                    if (strlen($value) > 72) {
                        $fail('La contraseña es demasiado larga. Reduce su longitud.');
                    }
                    if (str_contains($value, "\0")) {
                        $fail('La contraseña contiene un carácter no permitido.');
                    }
                },
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Escribe tu nombre completo.',
            'name.string' => 'El nombre debe ser texto.',
            'name.max' => 'El nombre no puede superar los 150 caracteres.',
            'name.regex' => 'El nombre solo puede contener letras, espacios, puntos, apóstrofos y guiones.',
            'gamertag.required' => 'Escribe tu gamertag.',
            'gamertag.string' => 'El gamertag debe ser texto.',
            'gamertag.max' => 'El gamertag no puede superar los 50 caracteres.',
            'gamertag.regex' => 'El gamertag debe comenzar con una letra o número y solo puede contener letras, números, espacios, puntos y guiones.',
            'gamertag.unique' => 'Este gamertag ya está en uso.',
            'email.required' => 'Escribe tu correo electrónico.',
            'email.email' => 'Introduce un correo electrónico válido.',
            'email.max' => 'El correo no puede superar los 254 caracteres.',
            'email.unique' => 'Este correo electrónico ya está registrado.',
            'password.required' => 'Escribe una contraseña.',
            'password.string' => 'La contraseña debe ser texto.',
            'password.min' => 'La contraseña debe tener al menos 15 caracteres.',
            'password.max' => 'La contraseña no puede superar los 72 caracteres.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
        ];
    }
}
