<?php

namespace App\Http\Requests\Inventory;

use Illuminate\Foundation\Http\FormRequest;

class StoreUnitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->hasAnyRole(['admin','super_admin']);
    }

    public function rules(): array
    {
        return [
            'kode_unit' => ['required','string','max:50','unique:units,kode_unit'],
            'tower' => ['required','string','max:30'],
            'lantai' => ['required','integer','min:0','max:200'],
            'nomor_unit' => ['required','string','max:30'],
            'no_kwh' => ['required','string','max:50','unique:units,no_kwh'],
            'harga_sewa' => ['required','numeric','min:0'],
            'kondisi' => ['required','in:baik,rusak'],
            'status_unit' => ['required','in:kosong,terisi,maintenance'],
        ];
    }
}
