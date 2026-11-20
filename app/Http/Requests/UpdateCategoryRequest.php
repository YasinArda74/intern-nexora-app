<?php

namespace App\Http\Requests;

use App\Models\Category;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UpdateCategoryRequest extends FormRequest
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
        $category = $this->route('category');

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('categories', 'name')->ignore($category),
            ],
            'slug' => [
                'sometimes',
                'required',
                'string',
                'max:255',
                Rule::unique('categories', 'slug')->ignore($category),
            ],
            'parent_slug' => [
                'nullable',
                'string',
                'exists:categories,slug',
                Rule::notIn([$category->slug]),
            ],
            'parent_id' => ['nullable', 'integer', 'exists:categories,id'],
            'description' => ['nullable', 'string', 'max:255'],
        ];
    }
}
