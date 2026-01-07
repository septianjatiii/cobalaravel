<?php

namespace App\Exports;

use App\Models\Harga;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class HargaExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Harga::with(['komoditas', 'pasar'])->get();
    }

    public function headings(): array
    {
        return ['Komoditas', 'Pasar', 'Tanggal', 'Harga'];
    }

    public function map($harga): array
    {
        return [
            $harga->komoditas->nama,
            $harga->pasar->nama,
            $harga->tanggal,
            $harga->harga
        ];
    }
}
