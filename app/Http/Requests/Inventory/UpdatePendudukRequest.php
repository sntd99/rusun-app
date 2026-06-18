<?php

namespace App\Http\Requests\Inventory;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePendudukRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->hasAnyRole(['admin','super_admin']);
    }

    public function rules(): array
    {
        $id = $this->route('penduduk')->id;

        return [
            'nama' => ['required','string','max:150'],
            'nik' => ['required','string','max:30', Rule::unique('penduduks','nik')->ignore($id)],
            'jenis_kelamin' => ['required','in:L,P'],
            'penyewa_id' => ['required','exists:penyewas,id'],
            'hubungan' => ['required','string','max:50'],
        ];
    }
}
