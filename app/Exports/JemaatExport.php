<?php

namespace App\Exports;

use App\Models\ListJemaat;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithColumnWidths;

class JemaatExport implements FromCollection, WithHeadings, WithMapping, WithColumnWidths
{
    public function collection()
    {
        return ListJemaat::select('no_induk_jemaat', 'nama', 'no_telepon', 'address', 'tanggal_lahir')->get();
    }

    public function headings(): array
    {
        return [
            'No Induk Jemaat',
            'Nama',
            'No Telepon',
            'Alamat',
            'Tanggal Lahir',
        ];
    }

    public function map($jemaat): array
    {
        return [
            $jemaat->no_induk_jemaat,
            $jemaat->nama,
            $jemaat->no_telepon,
            $jemaat->address,
            $jemaat->tanggal_lahir ? \Carbon\Carbon::parse($jemaat->tanggal_lahir)->format('d/m/Y') : '',
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 20, // No Induk Jemaat
            'B' => 30, // Nama
            'C' => 20, // No Telepon
            'D' => 50, // Alamat
            'E' => 15, // Tanggal Lahir
        ];
    }
}
