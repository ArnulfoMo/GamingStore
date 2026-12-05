<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VideojuegoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:180', Rule::unique('videojuegos', 'nombre')->ignore($this->route('videojuego'))],
            'descripcion' => ['nullable', 'string'],
            'portada_archivo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'imagenes_archivo.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'trailer' => ['nullable', 'string', 'max:255'],
            'requisitos_tecnicos' => ['nullable', 'string'],
            'fecha_lanzamiento' => ['nullable', 'date'],
            'es_preventa' => ['required', 'integer', 'in:0,1'],
            'clasificacion_esrb_id' => ['required', 'exists:clasificaciones_esrb,id'],
            'activo' => ['required', 'integer', 'in:0,1'],
            'plataformas' => ['nullable', 'array'],
            'plataformas.*' => ['integer', 'exists:plataformas,id'],
            'generos' => ['nullable', 'array'],
            'generos.*' => ['integer', 'exists:generos,id'],
            'desarrolladores' => ['nullable', 'array'],
            'desarrolladores.*' => ['integer', 'exists:desarrolladores,id'],
        ];
    }
}
