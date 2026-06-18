<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use App\Models\ElectricToken;
use App\Models\Unit;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ElectricTokenReportController extends Controller
{
    public function index()
    {
        $months = [
            1  => 'Januari',
            2  => 'Februari',
            3  => 'Maret',
            4  => 'April',
            5  => 'Mei',
            6  => 'Juni',
            7  => 'Juli',
            8  => 'Agustus',
            9  => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];

        $towers = Unit::query()
            ->select('tower')
            ->whereNotNull('tower')
            ->distinct()
            ->orderBy('tower')
            ->pluck('tower');

        return view('reports.electric-tokens.index', compact('months', 'towers'));
    }

    public function generatePdf(Request $request)
    {
        $validated = $request->validate([
            'bulan' => ['required', 'integer', 'between:1,12'],
            'tahun' => ['required', 'integer', 'min:2000', 'max:2100'],
            'tower' => ['nullable', 'string', 'max:50'],
        ]);

        $bulan = (int) $validated['bulan'];
        $tahun = (int) $validated['tahun'];
        $tower = $validated['tower'] ?? null;

        $months = [
            1  => 'Januari',
            2  => 'Februari',
            3  => 'Maret',
            4  => 'April',
            5  => 'Mei',
            6  => 'Juni',
            7  => 'Juli',
            8  => 'Agustus',
            9  => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];

        $namaBulan = $months[$bulan] ?? '-';

        $tokens = ElectricToken::with(['unit', 'createdBy'])
            ->whereMonth('tanggal_transaksi', $bulan)
            ->whereYear('tanggal_transaksi', $tahun)
            ->when($tower, fn($q) => $q->whereHas('unit', fn($u) => $u->where('tower', $tower)))
            ->orderBy('tanggal_transaksi')
            ->orderBy('id')
            ->get();

        $totalTransaksi = $tokens->count();
        $totalNominal   = (float) $tokens->sum('nominal');
        $totalKwh       = (float) $tokens->sum('kwh');

        $totalValid   = $tokens->where('status', 'valid')->count();
        $totalInvalid = $tokens->where('status', 'invalid')->count();
        $totalReject  = $tokens->where('status', 'reject')->count();

        $pdf = Pdf::loadView('reports.electric-tokens.pdf', compact(
            'tokens',
            'bulan',
            'tahun',
            'tower',
            'namaBulan',
            'totalTransaksi',
            'totalNominal',
            'totalKwh',
            'totalValid',
            'totalInvalid',
            'totalReject'
        ))->setPaper('A4', 'landscape');

        $fileName = 'laporan-token-listrik-' . $bulan . '-' . $tahun;
        if ($tower) {
            $fileName .= '-tower-' . $tower;
        }

        return $pdf->stream($fileName . '.pdf');
    }
}
