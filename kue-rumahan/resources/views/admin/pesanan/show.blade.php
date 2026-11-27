@extends('layouts.main')
@section('title', 'Pembayaran dan Nota')
@section('content')
@php $hp = preg_replace('/^0/', '62', preg_replace('/\D/', '', $pesanan->no_hp)); @endphp
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <h3 class="mb-0">Catat Pembayaran dan Nota</h3>
    <div class="d-flex gap-2">
        <a href="https://wa.me/{{ $hp }}?text={{ urlencode('Halo '.$pesanan->nama_pemesan.', pesanan '.$pesanan->kode_pesanan.' saat ini berstatus: '.$pesanan->label_status) }}"
           target="_blank" class="btn btn-outline-success">Chat Pelanggan</a>
        <a href="{{ route('admin.pesanan.nota', $pesanan) }}" target="_blank" class="btn btn-warning">Cetak Nota</a>
        <a href="{{ route('admin.pesanan.index') }}" class="btn btn-light border">Kembali</a>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card mb-3"><div class="card-body">
            <div class="d-flex justify-content-between mb-2">
                <b>{{ $pesanan->kode_pesanan }}</b>
                <span class="badge bg-{{ $pesanan->warna_status }}">{{ $pesanan->label_status }}</span>
            </div>
            <div class="small">Pemesan: {{ $pesanan->nama_pemesan }} ({{ $pesanan->no_hp }})</div>
            <div class="small">Akun: {{ $pesanan->user->email }}</div>
            <div class="small mb-2">{{ $pesanan->metode_ambil === 'antar' ? 'Diantar' : 'Ambil sendiri' }} pada {{ $pesanan->tanggal_ambil->format('d M Y') }}</div>
            @if ($pesanan->alamat) <div class="small mb-2">Alamat: {{ $pesanan->alamat }}</div> @endif

            <table class="table table-sm">
                <thead><tr><th>Kue</th><th>Harga</th><th>Qty</th><th class="text-end">Subtotal</th></tr></thead>
                <tbody>
                @foreach ($pesanan->detail as $d)
                    <tr>
                        <td>{{ $d->produk->nama_produk }}</td>
                        <td>Rp {{ number_format($d->harga_satuan, 0, ',', '.') }}</td>
                        <td>{{ $d->jumlah }}</td>
                        <td class="text-end">Rp {{ number_format($d->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
                </tbody>
                <tfoot>
                    <tr><th colspan="3" class="text-end">Total</th><th class="text-end">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</th></tr>
                    <tr><td colspan="3" class="text-end">Dibayar</td><td class="text-end">Rp {{ number_format($pesanan->total_bayar, 0, ',', '.') }}</td></tr>
                    <tr><td colspan="3" class="text-end">Sisa</td><td class="text-end">Rp {{ number_format(max(0, $pesanan->total_harga - $pesanan->total_bayar), 0, ',', '.') }}</td></tr>
                </tfoot>
            </table>

            <form method="POST" action="{{ route('admin.pesanan.status', $pesanan) }}" class="d-flex gap-2">
                @csrf @method('PATCH')
                <select name="status" class="form-select form-select-sm">
                    @foreach (\App\Models\Pesanan::STATUS as $k => $v)
                        <option value="{{ $k }}" @selected($pesanan->status === $k)>{{ $v }}</option>
                    @endforeach
                </select>
                <button class="btn btn-warning btn-sm px-3">Ubah Status</button>
            </form>
        </div></div>
    </div>

    <div class="col-lg-6">
        <div class="card mb-3"><div class="card-body">
            <form method="POST" action="{{ route('admin.pesanan.bayar', $pesanan) }}">
                @csrf
                <div class="mb-2">
                    <label class="form-label small mb-1">Tanggal bayar</label>
                    <input type="date" name="tanggal_bayar" value="{{ now()->toDateString() }}" class="form-control" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small mb-1">Jumlah bayar</label>
                    <input type="number" name="jumlah_bayar" min="1" class="form-control" required>
                </div>
                <div class="mb-3">
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="metode" id="b1" value="tunai" checked>
                        <label class="form-check-label small" for="b1">Tunai</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="metode" id="b2" value="transfer">
                        <label class="form-check-label small" for="b2">Transfer</label>
                    </div>
                </div>
                <button class="btn btn-warning w-100">Simpan Pembayaran</button>
            </form>
        </div></div>

        <div class="card"><div class="card-body">
            <h6 class="fw-bold">Riwayat pembayaran</h6>
            <table class="table table-sm mb-0">
                <thead><tr><th>Tanggal</th><th>Jumlah</th><th>Metode</th></tr></thead>
                <tbody>
                @forelse ($pesanan->pembayaran as $b)
                    <tr>
                        <td>{{ $b->tanggal_bayar->format('d M Y') }}</td>
                        <td>Rp {{ number_format($b->jumlah_bayar, 0, ',', '.') }}</td>
                        <td>{{ ucfirst($b->metode) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="text-muted text-center">Belum ada pembayaran.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div></div>
    </div>
</div>
@endsection