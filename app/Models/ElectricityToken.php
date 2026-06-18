<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ElectricityToken extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'trx_no','unit_id','jumlah_token','nominal','tanggal_input','created_by'
    ];

    protected function casts(): array
    {
        return [
            'jumlah_token' => 'decimal:2',
            'nominal' => 'decimal:2',
            'tanggal_input' => 'date',
        ];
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
