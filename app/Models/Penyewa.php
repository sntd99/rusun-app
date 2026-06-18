<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Penyewa extends Model
{
    use SoftDeletes;

    protected $fillable = [
  'nama','nik','no_hp','alamat_asal','unit_id','tanggal_masuk','status','jumlah_anggota_keluarga',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_masuk' => 'date',
        ];
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function penduduks()
    {
        return $this->hasMany(Penduduk::class);
    }

    public function rentBills()
{
    return $this->hasMany(\App\Models\RentBill::class, 'penyewa_id');
}

public function getStatusKeuanganAttribute(): string
{
    // tertunggak kalau ada minimal 1 tagihan "belum"
    $hasUnpaid = $this->rentBills()
        ->where('status', 'belum')
        ->exists();

    return $hasUnpaid ? 'TERTUNGGAK' : 'LUNAS';
}
}
