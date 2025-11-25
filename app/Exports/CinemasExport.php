<?php

namespace App\Exports;

use App\Models\Cinema;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use carbon\carbon;

class CinemasExport implements FromCollection, WithHeadings, WithMapping
{
    private $key =0;
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Cinema::all();
    }
    // buat nampilin header di excel
    public function headings(): array
    {
        return ['no', 'name', 'location',];
    }
   // mapping buat nampilin data sesuai keinginan
    public function map($cinema): array
    {
        return [
            ++$this->key,
            $cinema->name,
            $cinema->location,
        ];
    }
}