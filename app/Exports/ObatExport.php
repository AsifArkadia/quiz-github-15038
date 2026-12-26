<?php

namespace App\Exports;

use App\Models\Obat;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ObatExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Obat::orderBy('nama_obat')->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Obat',
            'Kemasan',
            'Stok',
            'Harga',
        ];
    }

    public function map($obat): array
    {
        static $no = 0;

        return [
            ++$no,
            $obat->nama_obat,
            $obat->kemasan ?? '-',
            $obat->stok ?? 0,
            $obat->harga,
        ];
    }
}
