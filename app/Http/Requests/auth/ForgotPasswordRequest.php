<?php

namespace App\Http\Requests\auth;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Email;
use Override;

class ForgotPasswordRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return
            [
                'email' => ['required', 'email', Email::defaults()]
            ];
    }
    #[Override]
    public function messages()
    {
        return [
            'email.required' => 'Please enter your email address.',
            'email.email'    => 'Please provide a valid email address.',
        ];
    }
}
