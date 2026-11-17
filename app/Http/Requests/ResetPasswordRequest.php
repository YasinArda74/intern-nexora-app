<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ResetPasswordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'token.required' => __('validation.custom.token.required', [], 'tr'),
            'email.required' => __('validation.custom.email.required', [], 'tr'),
            'email.email' => __('validation.custom.email.email', [], 'tr'),
            'password.required' => __('validation.custom.password.required', [], 'tr'),
            'password.string' => __('validation.custom.password.string', [], 'tr'),
            'password.min' => __('validation.custom.password.min', [], 'tr'),
            'password.confirmed' => __('validation.custom.password.confirmed', [], 'tr'),
        ];
    }
}
