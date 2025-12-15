<?php

namespace App\Imports;

use App\Models\Buku;
use Maatwebsite\Excel\Concerns\ToModel;

class ImportBook implements ToModel
{
    public function model(array $row)
    {
        return new Buku([
            'judul'        => $row[0],
            'category_id'  => $row[1],
            'penulis_id'   => $row[2],
            'penerbit_id'  => $row[3],
            'sampul'       => $row[4] ?? null,
        ]);
    }
}
