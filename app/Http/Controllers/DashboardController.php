<?php

namespace App\Http\Controllers;

use App\Models\Penduduk;
use App\Models\Penyewa;
use App\Models\RentBill;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // ===== 1) YEAR FILTER =====
        $currentYear = (int) now()->year;
        $year = (int) $request->query('year', $currentYear);

        if ($year < 2000 || $year > 2100) {
            $year = $currentYear;
        }

        $yearOptions = [$currentYear - 2, $currentYear - 1, $currentYear, $currentYear + 1];

        // ===== 2) UNIT SUMMARY =====
        $totalUnit = Unit::query()->count();
        $unitTerisi = Unit::query()->where('status_unit', 'terisi')->count();
        $unitKosong = Unit::query()->where('status_unit', 'kosong')->count();
        $unitMaintenance = Unit::query()->where('status_unit', 'maintenance')->count();

        // ===== 3) BILLING SUMMARY =====
        $monthNow = (int) now()->month;
        $yearNow = (int) now()->year;

        $totalTagihanBulanIni = RentBill::query()
            ->where('bulan', $monthNow)
            ->where('tahun', $yearNow)
            ->whereNull('deleted_at')
            ->sum('jumlah');

        // ===== 4) PAYMENTS LINE CHART (12 bulan fixed) =====
        $paidByMonth = RentBill::query()
            ->select('bulan', DB::raw('SUM(jumlah) as total'))
            ->where('tahun', $year)
            ->where('status', 'lunas')
            ->whereNull('deleted_at')
            ->groupBy('bulan')
            ->pluck('total', 'bulan'); // [bulan => total]

        $payments = [];
        for ($m = 1; $m <= 12; $m++) {
            $payments[] = (float) ($paidByMonth[$m] ?? 0);
        }

        // ===== 5) UNIT TERISI PER TOWER (tower tetap muncul walau 0) =====
        $towers = Unit::query()
            ->select('tower')
            ->whereNotNull('tower')
            ->distinct()
            ->orderBy('tower')
            ->pluck('tower');

        $terisiPerTower = Unit::query()
            ->select('tower', DB::raw('COUNT(*) as terisi'))
            ->where('status_unit', 'terisi')
            ->groupBy('tower')
            ->pluck('terisi', 'tower'); // [tower => terisi]

        $byTower = $towers->map(function ($tw) use ($terisiPerTower) {
            return (object) [
                'tower'  => $tw,
                'terisi' => (int) ($terisiPerTower[$tw] ?? 0),
            ];
        });

        // ===== 6) PEOPLE STATS =====
        $totalPenyewa = Penyewa::query()->count();
        $penyewaAktif = Penyewa::query()->where('status', 'aktif')->count();

        $totalPenduduk = Penduduk::query()->count();

        $pendudukAktif = Penduduk::query()
            ->whereHas('penyewa', fn($q) => $q->where('status', 'aktif'))
            ->count();

        $totalPenghuni = $penyewaAktif + $pendudukAktif;

        // ✅ PENTING: karena view kamu ada di folder dashboard/index.blade.php
        return view('dashboard.index', compact(
            'year',
            'yearOptions',
            'totalUnit',
            'unitTerisi',
            'unitKosong',
            'unitMaintenance',
            'totalTagihanBulanIni',
            'payments',
            'byTower',
            'totalPenyewa',
            'penyewaAktif',
            'totalPenduduk',
            'pendudukAktif',
            'totalPenghuni'
        ));
    }
}
