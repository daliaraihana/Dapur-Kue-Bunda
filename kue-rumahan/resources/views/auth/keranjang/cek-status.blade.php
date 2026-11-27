@extends('layouts.main')
@section('title', 'Cek Status Pesanan')
@section('content')
<h3 class="mb-3">Cek Status Pesanan</h3>

<form method="GET" class="row g-2 mb-4">
    <div class="col-md-8">
        <input type="text" name="kode" value="{{ $kode }}" class="form-control" placeholder="Masukkan kode pesanan, mis. KUE-261025-AB12">
    </div>
    <div class="col-md-4"><button class="btn btn-warning w-100">Cek</button></div>
</form>

@if ($pesanan)
<div class="card shadow-sm mb-4">
    <div class="card-body">
        <div class="d-flex justify-content-between flex-wrap">
            <h5>{{ $pesanan->kode_pesanan }}</h5>
            <span class="badge bg-{{ $pesanan->warna_status }} fs-6">{{ $pesanan->label_status }}</span>
        </div>
        <p class="mb-1">Pemesan: <b>{{ $pesanan->nama_pemesan }}</b> ({{ $pesanan->no_hp }})</p>
        <p class="mb-1">{{ $pesanan->metode_ambil === 'antar' ? 'Diantar' : 'Ambil sendiri' }} pada {{ $pesanan->tanggal_ambil->format('d M Y') }}</p>
        @if ($pesanan->alamat) <p class="mb-2">Alamat: {{ $pesanan->alamat }}</p> @endif
        <ul class="mb-2">
            @foreach ($pesanan->detail as $d)
                <li>{{ $d->produk->nama_produk }} &times; {{ $d->jumlah }} — Rp {{ number_format($d->subtotal, 0, ',', '.') }}</li>
            @endforeach
        </ul>
        <b>Total: Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</b>
    </div>
</div>
@endif

@if ($riwayat->isNotEmpty())
<h5>Pesanan Saya</h5>
<div class="table-responsive">
    <table class="table bg-white">
        <thead><tr><th>Kode</th><th>Tanggal ambil</th><th>Total</th><th>Status</th></tr></thead>
        <tbody>
        @foreach ($riwayat as $r)
            <tr>
                <td><a href="{{ route('cek-status', ['kode' => $r->kode_pesanan]) }}">{{ $r->kode_pesanan }}</a></td>
                <td>{{ $r->tanggal_ambil->format('d M Y') }}</td>
                <td>Rp {{ number_format($r->total_harga, 0, ',', '.') }}</td>
                <td><span class="badge bg-{{ $r->warna_status }}">{{ $r->label_status }}</span></td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endif
@endsection