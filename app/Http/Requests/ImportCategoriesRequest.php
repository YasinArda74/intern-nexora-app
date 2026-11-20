<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ImportCategoriesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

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

    public function messages(): array
    {
        return [
            'file.required' => 'Lütfen içe aktarılacak bir Excel dosyası seçin.',
            'file.file' => 'Yüklenen dosya geçerli değil.',
            'file.mimes' => 'Dosya XLSX veya XLS formatında olmalıdır.',
            'file.extensions' => 'Dosya uzantısı XLSX veya XLS olmalıdır.',
            'file.max' => 'Dosya boyutu en fazla 10 MB olabilir.',
        ];
    }
}
