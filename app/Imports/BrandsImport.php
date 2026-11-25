<?php

namespace App\Imports;

use App\Models\Brand;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class BrandsImport implements ToModel, WithHeadingRow, WithValidation
{
    /**
     * @param  array{name: string, description?: ?string, website?: ?string, is_active?: mixed}  $row
     */
    public function model(array $row): Brand
    {
        return new Brand([
            'name' => $row['name'],
            'description' => $row['description'] ?? null,
            'website' => $row['website'] ?? null,
            'is_active' => ($row['is_active'] ?? null) === null || $row['is_active'] === '' ? true : (bool) $row['is_active'],
        ]);
    }

    /**
     * Adds the generated slug to each row so duplicate brand names ("Sony" / "sony") fail validation
     * instead of hitting the unique index on the slug column.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public function prepareForValidation(array $data, int $index): array
    {
        $data['slug'] = Str::slug((string) ($data['name'] ?? ''));

        return $data;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', 'regex:/[\pL\pN]/u'],
            'slug' => ['required', Rule::unique('brands', 'slug')],
            'description' => ['nullable', 'string', 'max:255'],
            'website' => ['nullable', 'url', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function customValidationMessages(): array
    {
        return [
            'name.regex' => trans('The brand name must contain at least one letter or number.'),
            'slug.unique' => trans('This brand name is already in use.'),
        ];
    }
}
