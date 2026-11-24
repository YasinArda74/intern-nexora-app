<?php

namespace App\Imports;

use App\Models\Tag;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class TagsImport implements ToModel, WithHeadingRow, WithValidation
{
    public function model(array $row): Tag
    {
        $name = (string) $row['name'];

        return new Tag([
            'name' => [
                'en' => $name,
                'tr' => $name,
            ],
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:100',
                'regex:/[\pL\pN]/u',
                Rule::unique('tags', 'name->en'),
                Rule::unique('tags', 'name->tr'),
            ],
        ];
    }

    public function customValidationMessages(): array
    {
        return [
            'name.regex' => trans('The label name must contain at least one letter or number.'),
            'name.unique' => trans('This tag name is already in use.'),
        ];
    }
}
