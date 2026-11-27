@extends('layouts.main')
@section('title', 'Detail Pesanan')
@section('content')
<div class="d-flex justify-content-between flex-wrap mb-3">
    <h3>{{ $pesanan->kode_pesanan }}
        <span class="badge bg-{{ $pesanan->warna_status }} fs-6">{{ $pesanan->label_status }}</span>
    </h3>
    <div>
        @php
    $pesan = "Halo admin, saya sudah memesan kue.\nKode pesanan: {$pesanan->kode_pesanan}\nTotal: Rp ".number_format($pesanan->total_harga, 0, ',', '.')."\nMohon konfirmasi pesanan saya. Terima kasih.";
@endphp
<div>
    <a href="https://wa.me/{{ config('app.admin_wa') }}?text={{ urlencode($pesan) }}"
       target="_blank" class="btn btn-success mt-3">Konfirmasi via WhatsApp</a>
</div>
        <a href="{{ route('admin.pesanan.nota', $pesanan) }}" target="_blank" class="btn btn-outline-dark">Cetak Nota</a>
        <a href="{{ route('admin.pesanan.index') }}" class="btn btn-light">Kembali</a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <p class="mb-1">Pemesan: <b>{{ $pesanan->nama_pemesan }}</b> ({{ $pesanan->no_hp }})</p>
                <p class="mb-1">Akun: {{ $pesanan->user->email }}</p>
                <p class="mb-1">{{ $pesanan->metode_ambil === 'antar' ? 'Diantar' : 'Ambil sendiri' }} pada {{ $pesanan->tanggal_ambil->format('d M Y') }}</p>
                @if ($pesanan->alamat) <p class="mb-3">Alamat: {{ $pesanan->alamat }}</p> @endif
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
                        <tr><td colspan="3" class="text-end">Sudah dibayar</td><td class="text-end">Rp {{ number_format($pesanan->total_bayar, 0, ',', '.') }}</td></tr>
                        <tr><td colspan="3" class="text-end">Sisa</td><td class="text-end">Rp {{ number_format(max(0, $pesanan->total_harga - $pesanan->total_bayar), 0, ',', '.') }}</td></tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <h5>Ubah Status</h5>
                <form method="POST" action="{{ route('admin.pesanan.status', $pesanan) }}" class="d-flex gap-2">
                    @csrf @method('PATCH')
                    <select name="status" class="form-select">
                        @foreach (\App\Models\Pesanan::STATUS as $k => $v)
                            <option value="{{ $k }}" @selected($pesanan->status === $k)>{{ $v }}</option>
                        @endforeach
                    </select>
                    <button class="btn btn-primary">Simpan</button>
                </form>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <h5>Catat Pembayaran</h5>
                <form method="POST" action="{{ route('admin.pesanan.bayar', $pesanan) }}" class="mb-3">
                    @csrf
                    <div class="mb-2"><input type="number" name="jumlah_bayar" min="1" class="form-control" placeholder="Jumlah bayar (Rp)" required></div>
                    <div class="mb-2">
                        <select name="metode" class="form-select">
                            <option value="tunai">Tunai</option>
                            <option value="transfer">Transfer</option>
                        </select>
                    </div>
                    <div class="mb-2"><input type="date" name="tanggal_bayar" value="{{ now()->toDateString() }}" class="form-control" required></div>
                    <button class="btn btn-success w-100">Simpan Pembayaran</button>
                </form>
                @if ($pesanan->pembayaran->isNotEmpty())
                    <h6>Riwayat pembayaran</h6>
                    <ul class="small mb-0">
                        @foreach ($pesanan->pembayaran as $b)
                            <li>{{ $b->tanggal_bayar->format('d M Y') }} — {{ ucfirst($b->metode) }} — Rp {{ number_format($b->jumlah_bayar, 0, ',', '.') }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection