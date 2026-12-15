<?php

namespace App\Http\Requests\auth;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Email;
use Illuminate\Validation\Rules\Password;
use Override;

class RegisterRequest extends FormRequest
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
            'firstname' => ['required', 'min:3', 'max:254'],
            'lastname' => ['required', 'min:3', 'max:254'],
            'email' => ['required', 'email', 'unique:users,email', Email::default()],
            'password' => ['required', 'string', 'min:8', 'max:254', 'confirmed', Password::default()],
        ];
    }
    public function messages(): array
    {
        return [
            // Firstname
            'firstname.required' => 'First name is required.',
            'firstname.min' => 'First name must be at least 3 characters.',
            'firstname.max' => 'First name must not exceed 254 characters.',

            // Lastname
            'lastname.required' => 'Last name is required.',
            'lastname.min' => 'Last name must be at least 3 characters.',
            'lastname.max' => 'Last name must not exceed 254 characters.',

            // Email
            'email.required' => 'Email address is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email address is already registered.',

            // Password
            'password.required' => 'Password is required.',
            'password.string' => 'Password must be a valid text string.',
            'password.min' => 'Password must be at least 8 characters.',
            'password.max' => 'Password must not exceed 254 characters.',
            'password.confirmed' => 'Password confirmation does not match.',
        ];
    }
}
