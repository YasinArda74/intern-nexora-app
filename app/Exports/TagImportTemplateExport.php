<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class TagImportTemplateExport implements FromArray, WithHeadings
{
    public function array(): array
    {
        return [
            ['Elektronik'],
            ['Ev ve Yaşam'],
            ['Aydınlatma'],
        ];
    }

    public function headings(): array
    {
        return ['name'];
    }
}
