@extends('layouts.main')
@section('title', 'Daftar Pesanan')
@section('content')
<h3 class="mb-3">Daftar Pesanan</h3>
<form method="GET" class="row g-2 mb-3">
    <div class="col-md-5"><input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari kode / nama pemesan"></div>
    <div class="col-md-4">
        <select name="status" class="form-select">
            <option value="">Semua status</option>
            @foreach (\App\Models\Pesanan::STATUS as $k => $v)
                <option value="{{ $k }}" @selected(request('status') === $k)>{{ $v }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3"><button class="btn btn-warning w-100">Filter</button></div>
</form>
<div class="table-responsive">
    <table class="table bg-white align-middle">
        <thead><tr><th>Kode</th><th>Pemesan</th><th>Tgl ambil</th><th>Total</th><th>Dibayar</th><th>Status</th></tr></thead>
        <tbody>
        @forelse ($pesanan as $p)
            <tr>
                <td><a href="{{ route('admin.pesanan.show', $p) }}">{{ $p->kode_pesanan }}</a></td>
                <td>{{ $p->nama_pemesan }}</td>
                <td>{{ $p->tanggal_ambil->format('d M Y') }}</td>
                <td>Rp {{ number_format($p->total_harga, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($p->total_bayar, 0, ',', '.') }}</td>
                <td><span class="badge bg-{{ $p->warna_status }}">{{ $p->label_status }}</span></td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center text-muted">Tidak ada pesanan.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection