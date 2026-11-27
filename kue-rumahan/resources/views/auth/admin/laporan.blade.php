@extends('layouts.main')
@section('title', 'Laporan')
@section('content')
<h3 class="mb-3">Laporan Pesanan & Pendapatan</h3>
<form method="GET" class="row g-2 mb-4">
    <div class="col-md-4"><label class="form-label">Dari</label><input type="date" name="dari" value="{{ $dari }}" class="form-control"></div>
    <div class="col-md-4"><label class="form-label">Sampai</label><input type="date" name="sampai" value="{{ $sampai }}" class="form-control"></div>
    <div class="col-md-4 d-flex align-items-end gap-2">
        <button class="btn btn-warning flex-grow-1">Tampilkan</button>
        <button type="button" class="btn btn-outline-dark" onclick="window.print()">Cetak</button>
    </div>
</form>

<div class="row g-3 mb-4">
    <div class="col-md-4"><div class="card"><div class="card-body"><div class="fs-3">{{ $jumlahPesanan }}</div>Jumlah pesanan</div></div></div>
    <div class="col-md-4"><div class="card"><div class="card-body"><div class="fs-5 py-1">Rp {{ number_format($nilaiPesanan, 0, ',', '.') }}</div>Nilai pesanan (tanpa batal)</div></div></div>
    <div class="col-md-4"><div class="card"><div class="card-body"><div class="fs-5 py-1">Rp {{ number_format($pendapatan, 0, ',', '.') }}</div>Pendapatan diterima</div></div></div>
</div>

<div class="table-responsive">
    <table class="table bg-white">
        <thead><tr><th>Tanggal</th><th>Kode</th><th>Pemesan</th><th>Total</th><th>Dibayar</th><th>Status</th></tr></thead>
        <tbody>
        @forelse ($pesanan as $p)
            <tr>
                <td>{{ $p->created_at->format('d M Y') }}</td>
                <td>{{ $p->kode_pesanan }}</td>
                <td>{{ $p->nama_pemesan }}</td>
                <td>Rp {{ number_format($p->total_harga, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($p->total_bayar, 0, ',', '.') }}</td>
                <td>{{ $p->label_status }}</td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center text-muted">Tidak ada data pada periode ini.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection