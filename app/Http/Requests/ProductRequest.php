<?php

namespace App\Http\Requests;

use App\Enums\SellerStatusEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'gt:0', 'decimal:0,2', 'max:99999999.99'],
            'stock' => ['required', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
            'brand_id' => ['nullable', 'integer', Rule::exists('brands', 'id')],
            'seller_id' => $this->routeIs('my-store.*')
                ? [
                    Rule::excludeIf($this->routeIs('my-store.products.update')),
                    'required',
                    'integer',
                    Rule::in($this->user()->sellers()->where('status', SellerStatusEnum::APPROVED->value)->pluck('sellers.id')),
                ]
                : [
                    'nullable',
                    'integer',
                    Rule::exists('sellers', 'id')->where('status', SellerStatusEnum::APPROVED->value),
                ],
            'categories' => ['required', 'array', 'min:1'],
            'categories.*' => ['integer', 'distinct', Rule::exists('categories', 'id')],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['integer', 'distinct', Rule::exists('tags', 'id')],
            'cover' => [
                Rule::requiredIf(fn (): bool => ! $this->route('product')?->hasMedia('cover')),
                'nullable',
                'image',
                'mimes:jpeg,png,webp',
                'max:2048',
            ],
            'gallery' => ['nullable', 'array'],
            'gallery.*' => ['image', 'mimes:jpeg,png,webp', 'max:2048'],
        ];
    }
}
