<?php

namespace App\Http\Requests\auth;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CheckoutRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'shipping'              => ['required', 'array'],
            'shipping.fullname'     => ['required', 'string', 'max:255'],
            'shipping.phone'        => ['required', 'string', 'max:20'],
            'shipping.email'        => ['required', 'email', 'max:255'],
            'shipping.address_line' => ['required', 'string', 'max:255'],
            'shipping.city'         => ['required', 'string', 'max:100'],
            'shipping.state'        => ['required', 'string', 'max:100'],
            'shipping.postal_code'  => ['required', 'string', 'max:20'],

            'delivery_method' => ['required', Rule::in(['standard', 'express'])],
            'payment_method'  => ['required', Rule::in(['card', 'khqr'])],


            'card'          => ['required_if:payment_method,card', 'nullable', 'array'],
            'card.number'   => ['required_if:payment_method,card', 'nullable', 'string'],
            'card.expires'  => ['required_if:payment_method,card', 'nullable', 'string'],
            'card.cvv'      => ['required_if:payment_method,card', 'nullable', 'string'],
            'card.name'     => ['required_if:payment_method,card', 'nullable', 'string', 'max:255'],
        ];
    }
}
