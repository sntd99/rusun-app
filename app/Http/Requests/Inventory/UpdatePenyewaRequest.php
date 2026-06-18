<?php

namespace App\Http\Requests\Inventory;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePenyewaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->hasAnyRole(['admin','super_admin']);
    }

    public function rules(): array
    {
        $id = $this->route('penyewa')->id;

        return [
            'nama' => ['required','string','max:150'],
            'nik' => ['required','string','max:30', Rule::unique('penyewas','nik')->ignore($id)],
            'no_hp' => ['nullable','string','max:30'],
            'alamat_asal' => ['nullable','string'],
            'unit_id' => ['required','exists:units,id'],
            'tanggal_masuk' => ['required','date'],
            'status' => ['required','in:aktif,nonaktif'],
            'jumlah_anggota_keluarga' => ['required','integer','min:1','max:20'],
        ];
    }
}
