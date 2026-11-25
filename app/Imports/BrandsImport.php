<?php

namespace App\Imports;

use App\Models\Brand;
use App\Rules\BrandName;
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
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', new BrandName],
            'description' => ['nullable', 'string', 'max:255'],
            'website' => ['nullable', 'url', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
