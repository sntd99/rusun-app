<?php

namespace App\Http\Controllers\Inventory;

use App\Exports\UnitsExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Inventory\StoreUnitRequest;
use App\Http\Requests\Inventory\UpdateUnitRequest;
use App\Models\ActivityLog;
use App\Models\Unit;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class UnitController extends Controller
{
    public function index(Request $request)
    {
        $tower = $request->get('tower');

        $units = Unit::query()
            ->when($tower, fn($q) => $q->where('tower', $tower))
            ->orderBy('tower')
            ->orderBy('lantai')
            ->orderBy('nomor_unit')
            ->get();

        $towers = Unit::query()->select('tower')->distinct()->orderBy('tower')->pluck('tower');

        return view('inventory.units.index', compact('units','towers','tower'));
    }

    public function create()
    {
        return view('inventory.units.create');
    }

    public function store(StoreUnitRequest $request)
    {
        $unit = Unit::create($request->validated());

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'create',
            'subject_type' => Unit::class,
            'subject_id' => $unit->id,
            'description' => 'Create Unit '.$unit->kode_unit,
            'properties' => $unit->toArray(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('units.index')->with('success', 'Unit berhasil ditambahkan.');
    }

    public function show(Unit $unit)
    {
        return view('inventory.units.show', compact('unit'));
    }

    public function edit(Unit $unit)
    {
        return view('inventory.units.edit', compact('unit'));
    }

    public function update(UpdateUnitRequest $request, Unit $unit)
    {
        $before = $unit->toArray();
        $unit->update($request->validated());

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'update',
            'subject_type' => Unit::class,
            'subject_id' => $unit->id,
            'description' => 'Update Unit '.$unit->kode_unit,
            'properties' => ['before' => $before, 'after' => $unit->fresh()->toArray()],
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('units.index')->with('success', 'Unit berhasil diupdate.');
    }

    public function destroy(Request $request, Unit $unit)
    {
        $unit->delete();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'delete',
            'subject_type' => Unit::class,
            'subject_id' => $unit->id,
            'description' => 'Delete Unit '.$unit->kode_unit,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('units.index')->with('success', 'Unit berhasil dihapus (soft delete).');
    }

    public function exportExcel(Request $request)
    {
        $tower = $request->get('tower');

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'export',
            'description' => 'Export Units Excel (tower='.$tower.')',
            'properties' => ['tower' => $tower],
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return Excel::download(new UnitsExport($tower), 'units.xlsx');
    }
}
