<?php

namespace App\Exports;

use App\Models\Buku;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ExportBook implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Buku::select('id', 'judul', 'category_id', 'penulis_id', 'penerbit_id')->get();
    }

    public function headings(): array
    {
        return [
            'ID Buku',
            'Judul',
            'Category ID',
            'Penulis ID',
            'Penerbit ID',
        ];
    }
}
