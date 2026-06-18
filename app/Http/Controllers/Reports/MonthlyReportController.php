<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use App\Models\RentBill;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class MonthlyReportController extends Controller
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

        return view('reports.monthly.index', compact('months'));
    }

    public function generatePdf(Request $request)
    {
        $validated = $request->validate([
            'bulan' => ['required', 'integer', 'between:1,12'],
            'tahun' => ['required', 'integer', 'min:2000', 'max:2100'],
        ]);

        $bulan = (int) $validated['bulan'];
        $tahun = (int) $validated['tahun'];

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

        $bills = RentBill::with(['penyewa.unit'])
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->orderBy('status')
            ->orderBy('id')
            ->get();

        $totalTagihan = (float) $bills->sum('jumlah');
        $totalLunas   = (float) $bills->where('status', 'lunas')->sum('jumlah');
        $totalBelum   = (float) $bills->where('status', 'belum')->sum('jumlah');

        $pdf = Pdf::loadView('reports.monthly.pdf', compact(
            'bills',
            'bulan',
            'tahun',
            'namaBulan',
            'totalTagihan',
            'totalLunas',
            'totalBelum'
        ))->setPaper('A4', 'portrait');

        return $pdf->stream("laporan-bulanan-{$bulan}-{$tahun}.pdf");
    }
}
