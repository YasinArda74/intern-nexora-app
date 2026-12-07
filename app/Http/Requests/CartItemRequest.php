<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CartItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // Adet 1 ile ürünün o anki stoğu arasında olmalı
        $stock = $this->route('cartItem')->product->stock;

        return [
            'quantity' => ['required', 'integer', 'min:1', 'max:'.$stock],
        ];
    }
}
