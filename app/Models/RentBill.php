<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RentBill extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'invoice_no','trx_no','penyewa_id','unit_id','bulan','tahun','jumlah',
        'status','tanggal_bayar','metode_bayar','created_by'
    ];

    protected function casts(): array
    {
        return [
            'bulan' => 'integer',
            'tahun' => 'integer',
            'jumlah' => 'decimal:2',
            'tanggal_bayar' => 'date',
        ];
    }

    public function penyewa()
    {
        return $this->belongsTo(Penyewa::class);
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
