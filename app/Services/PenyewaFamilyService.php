<?php

namespace App\Services;

use App\Models\Penyewa;
use App\Models\Penduduk;

class PenyewaFamilyService
{
    /**
     * Sinkronkan jumlah_anggota_keluarga pada penyewa
     * = 1 (penyewa) + jumlah penduduk terkait
     */
    public function syncFamilyCount(int $penyewaId): void
    {
        $penyewa = Penyewa::query()->find($penyewaId);
        if (!$penyewa) return;

        // hitung penduduk yang terkait penyewa ini
        $pendudukCount = Penduduk::query()
            ->where('penyewa_id', $penyewaId)
            ->count();

        $penyewa->forceFill([
            'jumlah_anggota_keluarga' => 1 + $pendudukCount
        ])->save();
    }
}
