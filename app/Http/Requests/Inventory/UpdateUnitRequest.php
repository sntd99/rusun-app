<?php

namespace App\Http\Requests\Inventory;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUnitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->hasAnyRole(['admin','super_admin']);
    }

    public function rules(): array
    {
        $id = $this->route('unit')->id;

        return [
            'kode_unit' => ['required','string','max:50', Rule::unique('units','kode_unit')->ignore($id)],
            'tower' => ['required','string','max:30'],
            'lantai' => ['required','integer','min:0','max:200'],
            'nomor_unit' => ['required','string','max:30'],
            'no_kwh' => ['required','string','max:50', Rule::unique('units','no_kwh')->ignore($id)],
            'harga_sewa' => ['required','numeric','min:0'],
            'kondisi' => ['required','in:baik,rusak'],
            'status_unit' => ['required','in:kosong,terisi,maintenance'],
        ];
    }
}
