<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class OrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // Sadece kullanıcının kendi adreslerinden biri seçilebilir
        return [
            'address_id' => ['required', 'integer', Rule::exists('addresses', 'id')->where('user_id', Auth::id())],
        ];
    }
}
