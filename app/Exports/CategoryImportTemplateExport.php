<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class CategoryImportTemplateExport implements FromArray, WithHeadings
{
    public function array(): array
    {
        return [
            ['Ev ve Yaşam', 'Ev ve yaşam ürünleri'],
            ['Aydınlatma', 'Aydınlatma ürünleri'],
        ];
    }

    public function headings(): array
    {
        return ['name', 'description'];
    }
}
