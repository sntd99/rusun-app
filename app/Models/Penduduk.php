<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Penduduk extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'nama',
        'nik',
        'jenis_kelamin',
        'penyewa_id',
        'hubungan',
    ];

    public function penyewa()
    {
        return $this->belongsTo(Penyewa::class);
    }
}
