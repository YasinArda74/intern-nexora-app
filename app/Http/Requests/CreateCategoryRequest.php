<?php

namespace App\Http\Requests;

use App\Models\Category;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class CreateCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $name = $this->input('name');
        $parentSlug = $this->input('parent_slug');

        if (is_string($name)) {
            $this->merge(['slug' => Str::slug($name) ?: 'category']);
        }

        $parent = is_string($parentSlug)
            ? Category::query()->where('slug', $parentSlug)->first()
            : null;

        $this->merge(['parent_id' => $parent?->getKey()]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', 'unique:categories,name'],
            'slug' => ['sometimes', 'required', 'string', 'max:255', 'unique:categories,slug'],
            'description' => ['nullable', 'string', 'max:255'],
            'parent_slug' => ['nullable', 'string', 'exists:categories,slug'],
            'parent_id' => ['nullable', 'integer', 'exists:categories,id'],
        ];
    }
}
