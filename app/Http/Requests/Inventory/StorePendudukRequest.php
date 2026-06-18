<?php

namespace App\Http\Requests\Inventory;

use Illuminate\Foundation\Http\FormRequest;

class StorePendudukRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->hasAnyRole(['admin','super_admin']);
    }

    public function rules(): array
    {
        return [
            'nama' => ['required','string','max:150'],
            'nik' => ['required','string','max:30','unique:penduduks,nik'],
            'jenis_kelamin' => ['required','in:L,P'],
            'penyewa_id' => ['required','exists:penyewas,id'],
            'hubungan' => ['required','string','max:50'],
        ];
    }
}
