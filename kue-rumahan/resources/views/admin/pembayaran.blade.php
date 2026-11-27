@extends('layouts.main')
@section('title', 'Pembayaran')
@section('content')
<h3 class="mb-3">Pembayaran</h3>

<h6 class="fw-bold">Pesanan belum lunas</h6>
<table class="table align-middle mb-4">
    <thead><tr><th>Kode</th><th>Pemesan</th><th>Total</th><th>Dibayar</th><th>Sisa</th><th>Aksi</th></tr></thead>
    <tbody>
    @forelse ($belumLunas as $p)
        <tr>
            <td>{{ $p->kode_pesanan }}</td>
            <td>{{ $p->nama_pemesan }}</td>
            <td>Rp {{ number_format($p->total_harga, 0, ',', '.') }}</td>
            <td>Rp {{ number_format($p->total_bayar, 0, ',', '.') }}</td>
            <td>Rp {{ number_format($p->total_harga - $p->total_bayar, 0, ',', '.') }}</td>
            <td><a href="{{ route('admin.pesanan.show', $p) }}">Catat pembayaran</a></td>
        </tr>
    @empty
        <tr><td colspan="6" class="text-center text-muted">Semua pesanan sudah lunas.</td></tr>
    @endforelse
    </tbody>
</table>

<h6 class="fw-bold">Riwayat pembayaran</h6>
<table class="table align-middle">
    <thead><tr><th>Tanggal</th><th>Pesanan</th><th>Jumlah</th><th>Metode</th></tr></thead>
    <tbody>
    @forelse ($pembayaran as $b)
        <tr>
            <td>{{ $b->tanggal_bayar->format('d M Y') }}</td>
            <td><a href="{{ route('admin.pesanan.show', $b->pesanan_id) }}">{{ $b->pesanan->kode_pesanan }}</a></td>
            <td>Rp {{ number_format($b->jumlah_bayar, 0, ',', '.') }}</td>
            <td>{{ ucfirst($b->metode) }}</td>
        </tr>
    @empty
        <tr><td colspan="4" class="text-center text-muted">Belum ada pembayaran.</td></tr>
    @endforelse
    </tbody>
</table>
@endsection