<?php

namespace App\Http\Requests;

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
            'fullname'        => ['required', 'string', 'max:255'],
            'phone'           => ['required', 'string', 'max:20'],
            'email'           => ['required', 'email', 'max:255'],
            'address_line'    => ['required', 'string', 'max:255'],
            'city'            => ['required', 'string', 'max:100'],
            'state'           => ['required', 'string', 'max:100'],
            'postal_code'     => ['required', 'string', 'max:20'],

            'delivery_method' => ['required', Rule::in(['standard', 'express'])],
            'payment_method'  => ['required', Rule::in(['card', 'khqr'])],

            'card_number'     => ['required_if:payment_method,card', 'nullable', 'string'],
            'expires_date'    => ['required_if:payment_method,card', 'nullable', 'string'],
            'cvv'             => ['required_if:payment_method,card', 'nullable', 'string'],
            'name_card'       => ['required_if:payment_method,card', 'nullable', 'string', 'max:255'],
        ];
    }
}
