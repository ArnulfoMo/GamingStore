<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EdicionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'videojuego_id' => ['required', 'exists:videojuegos,id'],
            'nombre' => [
                'required',
                'string',
                'max:100',
                Rule::unique('ediciones', 'nombre')
                    ->where(fn ($query) => $query->where('videojuego_id', $this->input('videojuego_id')))
                    ->ignore($this->route('edicion')),
            ],
            'descripcion' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.unique' => 'Ese videojuego ya tiene una edición con ese nombre.',
        ];
    }
}
