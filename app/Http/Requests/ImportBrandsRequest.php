<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ImportBrandsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'file' => [
                'required',
                'file',
                'mimes:xlsx,xls',
                'extensions:xlsx,xls',
                'max:10240',
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'file.required' => trans('Please select an Excel file to import.'),
            'file.file' => trans('The uploaded file is not valid.'),
            'file.mimes' => trans('The file must be in XLSX or XLS format.'),
            'file.extensions' => trans('The file extension must be XLSX or XLS.'),
            'file.max' => trans('The file size may not exceed 10 MB.'),
        ];
    }
}
