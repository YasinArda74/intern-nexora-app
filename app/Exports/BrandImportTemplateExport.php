<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class BrandImportTemplateExport implements FromArray, WithHeadings
{
    /**
     * @return array<int, array<int, string|int>>
     */
    public function array(): array
    {
        return [
            ['Sony', 'Elektronik ve ses sistemleri', 'https://www.sony.com', 1],
            ['Arçelik', 'Beyaz eşya ve ev aletleri', 'https://www.arcelik.com.tr', 1],
            ['Mavi', '', '', 0],
        ];
    }

    /**
     * @return array<int, string>
     */
    public function headings(): array
    {
        return ['name', 'description', 'website', 'is_active'];
    }
}
