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

        if (is_string($name)) {
            $this->merge(['slug' => Str::slug($name) ?: 'category']);
        }

        $this->merge($this->parentSelection());
    }

    /**
     * @return array{parent_slugs: array<int, mixed>, parent_ids: array<int, int>}
     */
    protected function parentSelection(): array
    {
        $parentSlugs = $this->input('parent_slugs', []);

        if (! is_array($parentSlugs)) {
            $parentSlugs = [];
        }

        $parentSlugs = array_values($parentSlugs);
        $slugList = array_values(array_filter($parentSlugs, fn (mixed $slug): bool => is_string($slug) && $slug !== ''));

        $parentIds = $slugList === []
            ? []
            : Category::query()->whereIn('slug', $slugList)->pluck('id')->map(fn (mixed $id): int => (int) $id)->all();

        return [
            'parent_slugs' => $parentSlugs,
            'parent_ids' => $parentIds,
        ];
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', 'unique:categories,name'],
            'slug' => ['sometimes', 'required', 'string', 'max:255', 'unique:categories,slug'],
            'description' => ['nullable', 'string', 'max:255'],
            'parent_slugs' => ['nullable', 'array'],
            'parent_slugs.*' => ['string', 'distinct', 'exists:categories,slug'],
            'parent_ids' => ['array'],
            'parent_ids.*' => ['integer', 'exists:categories,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'parent_slugs.*.exists' => 'Seçilen üst kategori bulunamadı.',
            'parent_slugs.*.distinct' => 'Aynı üst kategori birden fazla seçilemez.',
        ];
    }
}
