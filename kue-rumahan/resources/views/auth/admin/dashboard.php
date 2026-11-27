@extends('layouts.main')
@section('title', 'Dashboard Admin')
@section('content')
<h3 class="mb-3">Dashboard</h3>
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3"><div class="card text-bg-primary"><div class="card-body"><div class="fs-2">{{ $baru }}</div>Pesanan baru</div></div></div>
    <div class="col-6 col-lg-3"><div class="card text-bg-warning"><div class="card-body"><div class="fs-2">{{ $diproses }}</div>Sedang diproses</div></div></div>
    <div class="col-6 col-lg-3"><div class="card text-bg-success"><div class="card-body"><div class="fs-5 py-2">Rp {{ number_format($pendapatan, 0, ',', '.') }}</div>Pendapatan bulan ini</div></div></div>
    <div class="col-6 col-lg-3"><div class="card text-bg-secondary"><div class="card-body"><div class="fs-2">{{ $totalProduk }}</div>Total produk</div></div></div>
</div>

<h5>Pesanan Terbaru</h5>
<div class="table-responsive">
    <table class="table bg-white">
        <thead><tr><th>Kode</th><th>Pemesan</th><th>Tgl ambil</th><th>Total</th><th>Status</th></tr></thead>
        <tbody>
        @forelse ($terbaru as $p)
            <tr>
                <td><a href="{{ route('admin.pesanan.show', $p) }}">{{ $p->kode_pesanan }}</a></td>
                <td>{{ $p->nama_pemesan }}</td>
                <td>{{ $p->tanggal_ambil->format('d M Y') }}</td>
                <td>Rp {{ number_format($p->total_harga, 0, ',', '.') }}</td>
                <td><span class="badge bg-{{ $p->warna_status }}">{{ $p->label_status }}</span></td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center text-muted">Belum ada pesanan.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection