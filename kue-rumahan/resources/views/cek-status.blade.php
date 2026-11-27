@extends('layouts.main')
@section('title', 'Cek Status Pesanan')
@section('content')
<div class="panel">
    <h3 class="text-center mb-3">Cek Status Pesanan</h3>

    <form method="GET" class="d-flex gap-2 mx-auto mb-2" style="max-width:520px">
        <input type="text" name="kode" value="{{ $kode }}" class="form-control" placeholder="Masukkan kode pesanan">
        <button class="btn btn-warning px-4">Cek</button>
    </form>

    @if ($pesanan)
        @php
            $urutan = ['baru' => 'Baru', 'dikonfirmasi' => 'Dikonfirmasi', 'diproses' => 'Diproses', 'siap' => 'Siap', 'selesai' => 'Selesai'];
            $idx = array_search($pesanan->status, array_keys($urutan));
        @endphp

        <p class="text-center fw-semibold mt-4 mb-0">Status saat ini: <span style="color:var(--pink)">{{ $pesanan->label_status }}</span></p>

        @if ($idx === false)
            <div class="alert alert-danger text-center mt-3">Pesanan ini dibatalkan.</div>
        @else
            <div class="stepper">
                <div class="stepper-line"><div style="width:{{ $idx / 4 * 100 }}%"></div></div>
                @foreach ($urutan as $key => $label)
                    <div class="step {{ $loop->index <= $idx ? 'done' : '' }}"><div class="dot"></div>{{ $label }}</div>
                @endforeach
            </div>
        @endif

        <div class="card mt-4 mx-auto" style="max-width:560px"><div class="card-body">
            <div class="fw-bold mb-1">{{ $pesanan->kode_pesanan }}</div>
            <div class="small">Pemesan: {{ $pesanan->nama_pemesan }} ({{ $pesanan->no_hp }})</div>
            <div class="small mb-2">{{ $pesanan->metode_ambil === 'antar' ? 'Diantar' : 'Ambil sendiri' }} pada {{ $pesanan->tanggal_ambil->format('d M Y') }}</div>
            <ul class="small mb-2">
                @foreach ($pesanan->detail as $d)
                    <li>{{ $d->produk->nama_produk }} &times; {{ $d->jumlah }} — Rp {{ number_format($d->subtotal, 0, ',', '.') }}</li>
                @endforeach
            </ul>
            <b>Total: Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</b>

            @php
                $pesan = "Halo admin, saya sudah memesan kue.\nKode pesanan: {$pesanan->kode_pesanan}\nTotal: Rp ".number_format($pesanan->total_harga, 0, ',', '.')."\nMohon konfirmasi pesanan saya. Terima kasih.";
            @endphp
            <div>
                <a href="https://wa.me/{{ config('app.admin_wa') }}?text={{ urlencode($pesan) }}" target="_blank" class="btn btn-success btn-sm mt-3">Konfirmasi via WhatsApp</a>
            </div>
        </div></div>
    @endif

    @if ($riwayat->isNotEmpty())
        <h6 class="mt-4">Pesanan saya</h6>
        <table class="table align-middle">
            <thead><tr><th>Kode</th><th>Tgl ambil</th><th>Total</th><th>Status</th></tr></thead>
            <tbody>
            @foreach ($riwayat as $r)
                <tr>
                    <td><a href="{{ route('cek-status', ['kode' => $r->kode_pesanan]) }}">{{ $r->kode_pesanan }}</a></td>
                    <td>{{ $r->tanggal_ambil->format('d M Y') }}</td>
                    <td>Rp {{ number_format($r->total_harga, 0, ',', '.') }}</td>
                    <td>{{ $r->label_status }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection