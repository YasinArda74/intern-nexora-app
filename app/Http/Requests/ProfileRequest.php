<?php

namespace App\Http\Requests;

use App\Enums\GenderEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Changing the username or email (the sign-in details) requires the current password.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $user = $this->user();

        $isChangingSignInDetails = $this->input('username') !== $user->username
            || $this->input('email') !== $user->email;

        return [
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', Rule::unique('users')->ignore($user)],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user)],
            'gender' => ['required', Rule::enum(GenderEnum::class)],
            'current_password' => [Rule::requiredIf($isChangingSignInDetails), 'nullable', 'string', 'current_password'],
        ];
    }
}
