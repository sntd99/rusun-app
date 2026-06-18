<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Unit extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'kode_unit','tower','lantai','nomor_unit','no_kwh','harga_sewa','kondisi','status_unit'
    ];

    protected function casts(): array
    {
        return [
            'harga_sewa' => 'decimal:2',
            'lantai' => 'integer',
        ];
    }

    public function penyewas()
    {
        return $this->hasMany(Penyewa::class);
    }

    public function penyewaAktif()
    {
        return $this->hasOne(Penyewa::class)->where('status', 'aktif');
    }

    public function tokens()
    {
        return $this->hasMany(ElectricityToken::class);
    }

    public function rentBills()
    {
        return $this->hasMany(RentBill::class);
    }
}
