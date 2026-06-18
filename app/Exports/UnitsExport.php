<?php

namespace App\Exports;

use App\Models\Unit;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class UnitsExport implements FromCollection, WithHeadings
{
    public function __construct(private ?string $tower = null) {}

    public function collection()
    {
        $q = Unit::query()->select([
            'kode_unit','tower','lantai','nomor_unit','no_kwh','harga_sewa','kondisi','status_unit'
        ]);

        if ($this->tower) {
            $q->where('tower', $this->tower);
        }

        return $q->orderBy('tower')->orderBy('lantai')->orderBy('nomor_unit')->get();
    }

    public function headings(): array
    {
        return ['kode_unit','tower','lantai','nomor_unit','no_kwh','harga_sewa','kondisi','status_unit'];
    }
}
