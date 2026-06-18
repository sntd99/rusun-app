<?php

namespace App\Services;

use App\Models\Penyewa;
use App\Models\Unit;
use Illuminate\Validation\ValidationException;

class UnitOccupancyService
{
    /**
     * Rules:
     * - Penyewa aktif tidak boleh masuk ke unit maintenance
     * - Penyewa aktif tidak boleh masuk ke unit yang sudah punya penyewa aktif lain
     * - Penyewa aktif idealnya hanya masuk ke unit status_unit = kosong
     */
    public function ensureCanAssignActiveTenant(int $unitId, string $tenantStatus, ?int $exceptPenyewaId = null): void
    {
        if ($tenantStatus !== 'aktif') {
            return; // kalau nonaktif, biarkan
        }

        $unit = Unit::query()->whereKey($unitId)->first();
        if (!$unit) {
            throw ValidationException::withMessages([
                'unit_id' => 'Unit tidak ditemukan.',
            ]);
        }

        if ($unit->status_unit === 'maintenance') {
            throw ValidationException::withMessages([
                'unit_id' => 'Unit sedang maintenance. Tidak bisa menambahkan penyewa aktif.',
            ]);
        }

        // Cek ada penyewa aktif lain di unit yang sama
        $hasActiveTenant = Penyewa::query()
            ->where('unit_id', $unitId)
            ->where('status', 'aktif')
            ->when($exceptPenyewaId, fn($q) => $q->where('id', '!=', $exceptPenyewaId))
            ->exists();

        if ($hasActiveTenant) {
            throw ValidationException::withMessages([
                'unit_id' => 'Unit sudah terisi (sudah ada penyewa aktif).',
            ]);
        }

        // (Opsional ketat) kalau status_unit sudah "terisi", tolak juga
        if ($unit->status_unit === 'terisi') {
            throw ValidationException::withMessages([
                'unit_id' => 'Unit sudah berstatus TERISI.',
            ]);
        }
    }

    /**
     * Sync status unit berdasarkan kondisi:
     * - Jika ada penyewa aktif => terisi
     * - Jika tidak ada penyewa aktif => kosong
     * - Jika unit maintenance => tetap maintenance (jangan ditimpa)
     */
    public function syncUnitStatus(int $unitId): void
    {
        $unit = Unit::query()->whereKey($unitId)->first();
        if (!$unit) return;

        if ($unit->status_unit === 'maintenance') {
            return; // jangan ganggu
        }

        $hasActiveTenant = Penyewa::query()
            ->where('unit_id', $unitId)
            ->where('status', 'aktif')
            ->exists();

        $unit->status_unit = $hasActiveTenant ? 'terisi' : 'kosong';
        $unit->save();
    }
}
