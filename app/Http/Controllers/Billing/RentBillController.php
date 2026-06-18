<?php

namespace App\Http\Controllers\Billing;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Penyewa;
use App\Models\RentBill;
use App\Services\NumberGeneratorService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class RentBillController extends Controller
{
    public function __construct(private NumberGeneratorService $numberGen)
    {}

    public function index(Request $request)
    {
        $bulan = $request->get('bulan');
        $tahun = $request->get('tahun');
        $status = $request->get('status');

        $bills = RentBill::with(['penyewa','unit'])
            ->when($bulan, fn($q) => $q->where('bulan', (int)$bulan))
            ->when($tahun, fn($q) => $q->where('tahun', (int)$tahun))
            ->when($status, fn($q) => $q->where('status', $status))
            ->orderByDesc('tahun')
            ->orderByDesc('bulan')
            ->get();

        return view('billing.rent-bills.index', compact('bills','bulan','tahun','status'));
    }

    public function create()
    {
        $penyewas = Penyewa::with('unit')
            ->where('status','aktif')
            ->orderBy('nama')
            ->get();

        return view('billing.rent-bills.create', compact('penyewas'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'penyewa_id' => ['required','exists:penyewas,id'],
            'bulan' => ['required','integer','min:1','max:12'],
            'tahun' => ['required','integer','min:2000','max:2100'],
            'jumlah' => ['required','numeric','min:0'],
        ]);

        $penyewa = Penyewa::with('unit')->findOrFail($data['penyewa_id']);

        // buat tagihan
        $bill = RentBill::create([
            'invoice_no' => $this->numberGen->nextInvoiceNumber(),
            'trx_no' => $this->numberGen->nextTransactionNumber(),
            'penyewa_id' => $penyewa->id,
            'unit_id' => $penyewa->unit_id,
            'bulan' => $data['bulan'],
            'tahun' => $data['tahun'],
            'jumlah' => $data['jumlah'],
            'status' => 'belum',
            'created_by' => auth()->id(),
        ]);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'create',
            'subject_type' => RentBill::class,
            'subject_id' => $bill->id,
            'description' => "Create Rent Bill {$bill->invoice_no}",
            'properties' => $bill->toArray(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('rent-bills.index')->with('success', 'Tagihan sewa berhasil dibuat.');
    }

    public function edit(RentBill $rent_bill)
    {
        return view('billing.rent-bills.edit', ['bill' => $rent_bill]);
    }

    public function update(Request $request, RentBill $rent_bill)
    {
        $data = $request->validate([
            'jumlah' => ['required','numeric','min:0'],
            'status' => ['required','in:lunas,belum'],
            'tanggal_bayar' => ['nullable','date'],
            'metode_bayar' => ['nullable','string','max:50'],
        ]);

        $before = $rent_bill->toArray();

        // aturan sederhana:
        // - kalau status lunas tapi tanggal_bayar kosong → isi otomatis hari ini
        if ($data['status'] === 'lunas' && empty($data['tanggal_bayar'])) {
            $data['tanggal_bayar'] = now()->toDateString();
        }
        // - kalau status belum → kosongkan tanggal/metode
        if ($data['status'] === 'belum') {
            $data['tanggal_bayar'] = null;
            $data['metode_bayar'] = null;
        }

        $rent_bill->update($data);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'update',
            'subject_type' => RentBill::class,
            'subject_id' => $rent_bill->id,
            'description' => "Update Rent Bill {$rent_bill->invoice_no}",
            'properties' => ['before' => $before, 'after' => $rent_bill->fresh()->toArray()],
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('rent-bills.index')->with('success', 'Tagihan sewa berhasil diupdate.');
    }

    public function destroy(Request $request, RentBill $rent_bill)
    {
        $rent_bill->delete();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'delete',
            'subject_type' => RentBill::class,
            'subject_id' => $rent_bill->id,
            'description' => "Delete Rent Bill {$rent_bill->invoice_no}",
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('rent-bills.index')->with('success', 'Tagihan dihapus (soft delete).');
    }

    public function invoicePdf(\App\Models\RentBill $rent_bill)
{
    // load relasi supaya template invoice bisa akses data
    $rent_bill->load(['penyewa.unit']);

    // Kalau kamu punya field invoice_number, pakai itu.
    // Kalau belum ada, fallback generate dari id + bulan/tahun.
    $invoiceNumber = $rent_bill->invoice_number
        ?? ('INV-' . $rent_bill->tahun . str_pad($rent_bill->bulan, 2, '0', STR_PAD_LEFT) . '-' . str_pad($rent_bill->id, 6, '0', STR_PAD_LEFT));

    $pdf = Pdf::loadView('billing.rent-bills.invoice', [
        'bill' => $rent_bill,
        'invoiceNumber' => $invoiceNumber,
    ])->setPaper('A4', 'portrait');

    return $pdf->download($invoiceNumber . '.pdf');
}
}
