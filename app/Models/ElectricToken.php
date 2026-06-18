<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ElectricToken extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'unit_id',
        'tanggal_transaksi',
        'serial_no',
        'token_key',
        'kwh',
        'nominal',
        'nama_pembeli',
        'status',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'tanggal_transaksi' => 'date',
    ];

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
