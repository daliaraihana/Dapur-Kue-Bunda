@extends('layouts.main')
@section('title', 'Dashboard Admin')
@section('content')
<h3 class="mb-4">Dashboard</h3>
<div class="row g-3 mb-4">
    <div class="col-md-4"><div class="stat"><div class="label">Pesanan baru</div><div class="num">{{ $baru }}</div></div></div>
    <div class="col-md-4"><div class="stat"><div class="label">Sedang diproses</div><div class="num">{{ $diproses }}</div></div></div>
    <div class="col-md-4"><div class="stat"><div class="label">Pendapatan bulan ini</div><div class="num">Rp {{ number_format($pendapatan, 0, ',', '.') }}</div></div></div>
</div>

<h6 class="fw-bold">Pesanan terbaru</h6>
<table class="table align-middle">
    <thead><tr><th>Kode</th><th>Pemesan</th><th>Total</th><th>Status</th></tr></thead>
    <tbody>
    @forelse ($terbaru as $p)
        <tr>
            <td><a href="{{ route('admin.pesanan.show', $p) }}">{{ $p->kode_pesanan }}</a></td>
            <td>{{ $p->nama_pemesan }}</td>
            <td>Rp {{ number_format($p->total_harga, 0, ',', '.') }}</td>
            <td><span class="badge bg-{{ $p->warna_status }}">{{ $p->label_status }}</span></td>
        </tr>
    @empty
        <tr><td colspan="4" class="text-center text-muted">Belum ada pesanan.</td></tr>
    @endforelse
    </tbody>
</table>
@endsection