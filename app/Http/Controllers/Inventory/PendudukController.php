<?php

namespace App\Http\Controllers\Inventory;

use App\Http\Controllers\Controller;
use App\Http\Requests\Inventory\StorePendudukRequest;
use App\Http\Requests\Inventory\UpdatePendudukRequest;
use App\Models\ActivityLog;
use App\Models\Penduduk;
use App\Models\Penyewa;
use App\Services\PenyewaFamilyService;
use Illuminate\Http\Request;

class PendudukController extends Controller
{
    public function __construct(private PenyewaFamilyService $familyService)
    {}

    public function index(Request $request)
    {
        $statusPenyewa = $request->get('status'); // aktif/nonaktif/blank

        $penduduks = Penduduk::with(['penyewa.unit'])
            ->when($statusPenyewa, function ($q) use ($statusPenyewa) {
                $q->whereHas('penyewa', fn($p) => $p->where('status', $statusPenyewa));
            })
            ->orderByDesc('id')
            ->get();

        return view('inventory.penduduks.index', compact('penduduks', 'statusPenyewa'));
    }

    public function create()
    {
        // disarankan: hanya tampilkan penyewa aktif agar tidak salah input
        $penyewas = Penyewa::with('unit')
            ->where('status', 'aktif')
            ->orderByDesc('tanggal_masuk')
            ->get();

        return view('inventory.penduduks.create', compact('penyewas'));
    }

    public function store(StorePendudukRequest $request)
    {
        $data = $request->validated();

        $penduduk = Penduduk::create($data);

        // ✅ SYNC jumlah anggota keluarga penyewa (1 penyewa + jumlah penduduk)
        $this->familyService->syncFamilyCount((int)$penduduk->penyewa_id);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'create',
            'subject_type' => Penduduk::class,
            'subject_id' => $penduduk->id,
            'description' => 'Create Penduduk ' . $penduduk->nama,
            'properties' => $penduduk->toArray(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('penduduks.index')->with('success', 'Penduduk berhasil ditambahkan.');
    }

    public function show(Penduduk $penduduk)
    {
        $penduduk->load(['penyewa.unit']);
        return view('inventory.penduduks.show', compact('penduduk'));
    }

    public function edit(Penduduk $penduduk)
    {
        // disarankan: hanya penyewa aktif (tapi kalau penduduk terkait penyewa nonaktif, tetap tampil)
        $penyewas = Penyewa::with('unit')
            ->orderByDesc('tanggal_masuk')
            ->get();

        return view('inventory.penduduks.edit', compact('penduduk', 'penyewas'));
    }

    public function update(UpdatePendudukRequest $request, Penduduk $penduduk)
    {
        $before = $penduduk->toArray();

        // ✅ simpan penyewa lama (kalau penduduk pindah penyewa)
        $oldPenyewaId = (int)$penduduk->penyewa_id;

        $penduduk->update($request->validated());

        $newPenyewaId = (int)$penduduk->penyewa_id;

        // ✅ SYNC untuk penyewa lama & baru
        $this->familyService->syncFamilyCount($oldPenyewaId);
        $this->familyService->syncFamilyCount($newPenyewaId);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'update',
            'subject_type' => Penduduk::class,
            'subject_id' => $penduduk->id,
            'description' => 'Update Penduduk ' . $penduduk->nama,
            'properties' => ['before' => $before, 'after' => $penduduk->fresh()->toArray()],
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('penduduks.index')->with('success', 'Penduduk berhasil diupdate.');
    }

    public function destroy(Request $request, Penduduk $penduduk)
    {
        // ✅ simpan penyewa id dulu sebelum delete
        $penyewaId = (int)$penduduk->penyewa_id;

        $penduduk->delete();

        // ✅ SYNC setelah delete
        $this->familyService->syncFamilyCount($penyewaId);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'delete',
            'subject_type' => Penduduk::class,
            'subject_id' => $penduduk->id,
            'description' => 'Delete Penduduk ' . $penduduk->nama,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('penduduks.index')->with('success', 'Penduduk berhasil dihapus.');
    }
}
