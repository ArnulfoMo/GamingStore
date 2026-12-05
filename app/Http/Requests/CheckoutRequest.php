<?php

namespace App\Http\Requests;

use App\Models\MetodoPago;
use App\Services\CheckoutService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('tarjeta_numero')) {
            $this->merge(['tarjeta_numero' => preg_replace('/\D/', '', (string) $this->input('tarjeta_numero'))]);
        }
    }

    /** Tipo de simulación del método elegido: tarjeta, transferencia, paypal o contra_entrega. */
    public function tipoMetodo(): ?string
    {
        $metodo = MetodoPago::habilitados()->find($this->integer('metodo_pago_id'));

        return $metodo ? CheckoutService::tipoMetodo($metodo) : null;
    }

    public function rules(): array
    {
        $reglas = [
            'tipo_entrega' => ['required', Rule::in([1, 2, 3])],
            'sucursal_id' => ['required', Rule::exists('sucursales', 'id')->where('activo', 1)],
            'direccion_id' => [
                Rule::requiredIf((int) $this->input('tipo_entrega') === 1),
                'nullable',
                Rule::exists('usuario_direcciones', 'direccion_id')->where('usuario_id', $this->user()->id),
            ],
            'metodo_pago_id' => ['required', Rule::exists('metodos_pago', 'id')->where('estado', 1)],
        ];

        switch ($this->tipoMetodo()) {
            case 'tarjeta':
                $reglas['tarjeta_titular'] = ['required', 'string', 'max:100'];
                $reglas['tarjeta_numero'] = ['required', 'regex:/^\d{16}$/'];
                $reglas['tarjeta_vence'] = ['required', 'regex:/^(0[1-9]|1[0-2])\/\d{2}$/'];
                $reglas['tarjeta_cvv'] = ['required', 'regex:/^\d{3,4}$/'];
                break;
            case 'transferencia':
                $reglas['transferencia_referencia'] = ['required', 'string', 'min:6', 'max:40'];
                break;
            case 'paypal':
                $reglas['paypal_email'] = ['required', 'email', 'max:150'];
                break;
        }

        return $reglas;
    }

    /** La tarjeta no puede estar vencida. */
    public function after(): array
    {
        return [function (Validator $validator) {
            $vence = $this->input('tarjeta_vence');

            if ($this->tipoMetodo() === 'tarjeta' && is_string($vence)
                && preg_match('/^(0[1-9]|1[0-2])\/(\d{2})$/', $vence, $m)) {
                $fin = Carbon::createFromDate(2000 + (int) $m[2], (int) $m[1], 1)->endOfMonth();

                if ($fin->isPast()) {
                    $validator->errors()->add('tarjeta_vence', 'La tarjeta está vencida.');
                }
            }
        }];
    }

    public function messages(): array
    {
        return [
            'required' => 'Completa el campo :attribute.',
            'regex' => 'El formato de :attribute no es válido.',
            'exists' => 'La opción elegida en :attribute no es válida.',
            'in' => 'La opción elegida en :attribute no es válida.',
            'email' => 'Escribe un correo válido en :attribute.',
            'min' => 'El campo :attribute es demasiado corto.',
            'max' => 'El campo :attribute es demasiado largo.',
        ];
    }

    public function attributes(): array
    {
        return [
            'tipo_entrega' => 'tipo de entrega',
            'sucursal_id' => 'sucursal',
            'direccion_id' => 'dirección de entrega',
            'metodo_pago_id' => 'método de pago',
            'tarjeta_titular' => 'titular de la tarjeta',
            'tarjeta_numero' => 'número de tarjeta',
            'tarjeta_vence' => 'fecha de vencimiento',
            'tarjeta_cvv' => 'código de seguridad',
            'transferencia_referencia' => 'referencia de la transferencia',
            'paypal_email' => 'correo de PayPal',
        ];
    }
}