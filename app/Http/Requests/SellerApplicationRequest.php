<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class SellerApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'iban' => strtoupper(preg_replace('/\s+/', '', (string) $this->input('iban'))),
            'tax_number' => preg_replace('/\s+/', '', (string) $this->input('tax_number')),
        ]);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $sellerId = Auth::user()->ownedSeller()?->id;

        return [
            'name' => ['required', 'string', 'max:100', Rule::unique('sellers', 'name')->ignore($sellerId)],
            'description' => ['nullable', 'string', 'max:1000'],
            'email' => ['required', 'email', 'max:255', Rule::unique('sellers', 'email')->ignore($sellerId)],
            'phone' => ['required', 'string', 'max:20'],
            'company_name' => ['required', 'string', 'max:255'],
            'tax_number' => ['required', 'digits_between:10,11', Rule::unique('sellers', 'tax_number')->ignore($sellerId)],
            'tax_office' => ['required', 'string', 'max:100'],
            'iban' => ['required', 'regex:/^TR\d{24}$/'],
            'city' => ['required', 'string', 'max:100'],
            'district' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'iban.regex' => trans('The IBAN must start with TR and contain 24 digits.'),
        ];
    }
}
