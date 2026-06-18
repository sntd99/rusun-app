<?php

namespace App\Http\Controllers\Inventory;

use App\Http\Controllers\Controller;
use App\Http\Requests\Inventory\StorePenyewaRequest;
use App\Http\Requests\Inventory\UpdatePenyewaRequest;
use App\Models\ActivityLog;
use App\Models\Penyewa;
use App\Models\Unit;
use App\Services\UnitOccupancyService;
use Illuminate\Http\Request;

class PenyewaController extends Controller
{
    public function __construct(private UnitOccupancyService $occupancy)
    {}

    public function index(Request $request)
    {
        // ======================
        // FILTERS
        // ======================
        $tower    = $request->get('tower');      // contoh: A
        $status   = $request->get('status');     // aktif / nonaktif
        $keuangan = $request->get('keuangan');   // lunas / tertunggak

        // ======================
        // QUERY
        // ======================
        $query = Penyewa::query()
            ->with(['unit'])
            ->withCount([
                // hitung jumlah tagihan belum lunas
                'rentBills as unpaid_bills_count' => fn($q) => $q->where('status', 'belum'),
            ])
            ->when($status, fn($q) => $q->where('status', $status))
            ->when($tower, fn($q) => $q->whereHas('unit', fn($u) => $u->where('tower', $tower)));

        // filter keuangan enterprise (dinamis dari billing)
        if ($keuangan === 'tertunggak') {
            $query->having('unpaid_bills_count', '>', 0);
        } elseif ($keuangan === 'lunas') {
            $query->having('unpaid_bills_count', '=', 0);
        }

        $penyewas = $query
            ->orderByDesc('tanggal_masuk')
            ->get();

        // list tower untuk dropdown filter
        $towers = Unit::query()
            ->select('tower')
            ->whereNotNull('tower')
            ->distinct()
            ->orderBy('tower')
            ->pluck('tower');

        return view('inventory.penyewas.index', compact(
            'penyewas',
            'towers',
            'tower',
            'status',
            'keuangan'
        ));
    }

    public function create()
    {
        $units = Unit::query()
            ->orderBy('tower')->orderBy('lantai')->orderBy('nomor_unit')
            ->get();

        return view('inventory.penyewas.create', compact('units'));
    }

    public function store(StorePenyewaRequest $request)
    {
        $data = $request->validated();

        // aturan: tidak boleh assign penyewa aktif ke unit maintenance
        $this->occupancy->ensureCanAssignActiveTenant((int)$data['unit_id'], $data['status']);

        $penyewa = Penyewa::create($data);

        // update status unit otomatis
        $this->occupancy->syncUnitStatus((int)$data['unit_id']);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'create',
            'subject_type' => Penyewa::class,
            'subject_id' => $penyewa->id,
            'description' => 'Create Penyewa '.$penyewa->nama,
            'properties' => $penyewa->toArray(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('penyewas.index')->with('success', 'Penyewa berhasil ditambahkan.');
    }

    public function show(Penyewa $penyewa)
    {
        $penyewa->load('unit');
        return view('inventory.penyewas.show', compact('penyewa'));
    }

    public function edit(Penyewa $penyewa)
    {
        $units = Unit::query()
            ->orderBy('tower')->orderBy('lantai')->orderBy('nomor_unit')
            ->get();

        return view('inventory.penyewas.edit', compact('penyewa','units'));
    }

    public function update(UpdatePenyewaRequest $request, Penyewa $penyewa)
    {
        $before = $penyewa->toArray();

        $data = $request->validated();

        // aturan: tidak boleh assign penyewa aktif ke unit maintenance
        $this->occupancy->ensureCanAssignActiveTenant((int)$data['unit_id'], $data['status'], $penyewa->id);

        $oldUnitId = (int)$penyewa->unit_id;
        $newUnitId = (int)$data['unit_id'];

        $penyewa->update($data);

        // sync unit lama & unit baru (kalau pindah unit)
        $this->occupancy->syncUnitStatus($oldUnitId);
        $this->occupancy->syncUnitStatus($newUnitId);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'update',
            'subject_type' => Penyewa::class,
            'subject_id' => $penyewa->id,
            'description' => 'Update Penyewa '.$penyewa->nama,
            'properties' => ['before' => $before, 'after' => $penyewa->fresh()->toArray()],
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('penyewas.index')->with('success', 'Penyewa berhasil diupdate.');
    }

    public function destroy(Request $request, Penyewa $penyewa)
    {
        $unitId = (int)$penyewa->unit_id;

        $penyewa->delete(); // soft delete (sementara kita biarkan)

        // sync status unit setelah penyewa dihapus
        $this->occupancy->syncUnitStatus($unitId);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'delete',
            'subject_type' => Penyewa::class,
            'subject_id' => $penyewa->id,
            'description' => 'Delete Penyewa '.$penyewa->nama,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('penyewas.index')->with('success', 'Penyewa berhasil dihapus.');
    }
}
