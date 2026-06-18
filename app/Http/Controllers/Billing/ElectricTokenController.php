<?php

namespace App\Http\Controllers\Billing;

use App\Http\Controllers\Controller;
use App\Http\Requests\Billing\StoreElectricTokenRequest;
use App\Http\Requests\Billing\UpdateElectricTokenRequest;
use App\Models\ElectricToken;
use App\Models\Unit;
use Illuminate\Http\Request;

class ElectricTokenController extends Controller
{
    public function index(Request $request)
    {
        // filter enterprise
        $tower = $request->get('tower');
        $unitId = $request->get('unit_id');
        $status = $request->get('status');
        $month  = $request->get('month'); // 1..12
        $year   = $request->get('year');  // 2026

        $query = ElectricToken::with(['unit','createdBy','updatedBy'])
            ->when($tower, fn($q) => $q->whereHas('unit', fn($u) => $u->where('tower', $tower)))
            ->when($unitId, fn($q) => $q->where('unit_id', $unitId))
            ->when($status, fn($q) => $q->where('status', $status))
            ->when($month, fn($q) => $q->whereMonth('tanggal_transaksi', $month))
            ->when($year, fn($q) => $q->whereYear('tanggal_transaksi', $year))
            ->orderByDesc('tanggal_transaksi')
            ->orderByDesc('id');

        $tokens = $query->get();

        // dropdown filter
        $towers = Unit::query()->select('tower')->distinct()->orderBy('tower')->pluck('tower');
        $units  = Unit::query()->orderBy('tower')->orderBy('kode_unit')->get();

        return view('billing.electric-tokens.index', compact(
            'tokens','towers','units','tower','unitId','status','month','year'
        ));
    }

    public function create()
    {
        $units = Unit::query()->orderBy('tower')->orderBy('kode_unit')->get();

        return view('billing.electric-tokens.create', compact('units'));
    }

    public function store(StoreElectricTokenRequest $request)
    {
        $data = $request->validated();
        $data['created_by'] = auth()->id();

        ElectricToken::create($data);

        return redirect()->route('electric-tokens.index')->with('success', 'Token listrik berhasil ditambahkan.');
    }

    public function edit(ElectricToken $electric_token)
    {
        $electric_token->load('unit');
        $units = Unit::query()->orderBy('tower')->orderBy('kode_unit')->get();

        return view('billing.electric-tokens.edit', [
            'token' => $electric_token,
            'units' => $units,
        ]);
    }

    public function update(UpdateElectricTokenRequest $request, ElectricToken $electric_token)
    {
        $data = $request->validated();
        $data['updated_by'] = auth()->id();

        $electric_token->update($data);

        return redirect()->route('electric-tokens.index')->with('success', 'Token listrik berhasil diupdate.');
    }

    public function destroy(ElectricToken $electric_token)
    {
        $electric_token->delete();

        return redirect()->route('electric-tokens.index')->with('success', 'Token listrik berhasil dihapus.');
    }
}
