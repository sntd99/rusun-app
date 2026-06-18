@extends('layouts.app')
@section('title','Tagihan Sewa')

@section('content')
<div class="card card-elegant p-3">
  <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
    <div>
      <div class="fw-bold">Tagihan Sewa</div>
      <div class="text-muted small">Buat tagihan • Update status • Cetak invoice</div>
    </div>
    <a class="btn btn-primary" href="{{ route('rent-bills.create') }}">
      <i class="bi bi-plus-lg me-1"></i> Buat Tagihan
    </a>
  </div>

  <div class="table-responsive">
    <table id="billsTable" class="table table-striped table-hover align-middle mb-0">
      <thead>
        <tr>
          <th>Invoice</th>
          <th>TRX</th>
          <th>Penyewa</th>
          <th>Unit</th>
          <th>Periode</th>
          <th>Jumlah</th>
          <th>Status</th>
          <th width="180">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach($bills as $b)
        <tr>
          <td>{{ $b->invoice_no }}</td>
          <td>{{ $b->trx_no }}</td>
          <td>{{ $b->penyewa?->nama }}</td>
          <td>{{ $b->unit?->kode_unit }}</td>
          <td>{{ str_pad($b->bulan,2,'0',STR_PAD_LEFT) }}/{{ $b->tahun }}</td>
          <td>Rp {{ number_format($b->jumlah,0,',','.') }}</td>
          <td>
            <span class="badge {{ $b->status==='lunas' ? 'text-bg-success' : 'text-bg-warning' }}">
              {{ strtoupper($b->status) }}
            </span>
          </td>
          <td>
            <a class="btn btn-sm btn-outline-primary" href="{{ route('rent-bills.edit',$b) }}">Edit</a>
            <a class="btn btn-sm btn-outline-dark" href="{{ route('rent-bills.invoice-pdf',$b) }}">PDF</a>
        </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection

@push('scripts')
<script>
  $('#billsTable').DataTable();
</script>
@endpush
