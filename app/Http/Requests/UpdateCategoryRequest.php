<?php

namespace App\Http\Requests;

use App\Models\Category;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateCategoryRequest extends FormRequest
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

        $parentSlugs = $this->input('parent_slugs', []);

        if (! is_array($parentSlugs)) {
            $parentSlugs = [];
        }

        $parentSlugs = array_values($parentSlugs);
        $slugList = array_values(array_filter($parentSlugs, fn (mixed $slug): bool => is_string($slug) && $slug !== ''));

        $parentIds = $slugList === []
            ? []
            : Category::query()->whereIn('slug', $slugList)->pluck('id')->map(fn (mixed $id): int => (int) $id)->all();

        $this->merge([
            'parent_slugs' => $parentSlugs,
            'parent_ids' => $parentIds,
        ]);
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
            'description' => ['nullable', 'string', 'max:255'],
            'parent_slugs' => ['nullable', 'array'],
            'parent_slugs.*' => [
                'string',
                'distinct',
                'exists:categories,slug',
                Rule::notIn([$category->slug]),
            ],
            'parent_ids' => ['array'],
            'parent_ids.*' => ['integer', 'exists:categories,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'parent_slugs.*.exists' => 'Seçilen üst kategori bulunamadı.',
            'parent_slugs.*.distinct' => 'Aynı üst kategori birden fazla seçilemez.',
            'parent_slugs.*.not_in' => 'Bir kategori kendisinin altına eklenemez.',
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->hasAny(['parent_slugs', 'parent_slugs.*', 'parent_ids', 'parent_ids.*'])) {
                    return;
                }

                $parentIds = array_values(array_filter(
                    (array) $this->input('parent_ids', []),
                    fn (mixed $parentId): bool => is_numeric($parentId),
                ));

                if ($parentIds === []) {
                    return;
                }

                $category = $this->route('category');

                if (! $category instanceof Category) {
                    return;
                }

                $parents = Category::query()->whereIn('id', $parentIds)->get();

                foreach ($parents as $parent) {
                    if ($category->isAncestorOf($parent)) {
                        $validator->errors()->add(
                            'parent_slugs',
                            'Bir kategori, kendi alt kategorisinin altına taşınamaz.',
                        );

                        return;
                    }
                }
            },
        ];
    }
}
