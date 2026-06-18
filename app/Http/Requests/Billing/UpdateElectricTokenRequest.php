<?php

namespace App\Http\Requests\Billing;

use Illuminate\Foundation\Http\FormRequest;

class UpdateElectricTokenRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->hasAnyRole(['admin','super_admin']);
    }

    public function rules(): array
    {
        return [
            'unit_id' => ['required','exists:units,id'],
            'tanggal_transaksi' => ['required','date'],

            'serial_no' => ['nullable','string','max:50'],
            'token_key' => ['nullable','string','max:100'],

            'kwh' => ['nullable','integer','min:0'],
            'nominal' => ['required','integer','min:0'],

            'nama_pembeli' => ['nullable','string','max:150'],

            'status' => ['required','in:valid,invalid,reject'],
        ];
    }
}
