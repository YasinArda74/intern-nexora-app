<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AddressRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:50'],
            'city' => ['required', 'string', 'max:50'],
            'district' => ['required', 'string', 'max:50'],
            'address_line' => ['required', 'string', 'max:500'],
            'phone' => ['required', 'string', 'max:20'],
            'is_default' => ['required', 'boolean'],
        ];
    }
}
