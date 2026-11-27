<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Nota {{ $pesanan->kode_pesanan }}</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 20px auto; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 6px; border-bottom: 1px solid #ccc; text-align: left; }
        .r { text-align: right; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <h2 style="margin-bottom:0">🍰 Kue Rumahan</h2>
    <p style="margin-top:0">Nota Pemesanan</p>
    <p>
        Kode: <b>{{ $pesanan->kode_pesanan }}</b><br>
        Pemesan: {{ $pesanan->nama_pemesan }} ({{ $pesanan->no_hp }})<br>
        {{ $pesanan->metode_ambil === 'antar' ? 'Diantar' : 'Ambil sendiri' }}: {{ $pesanan->tanggal_ambil->format('d M Y') }}<br>
        @if ($pesanan->alamat) Alamat: {{ $pesanan->alamat }}<br> @endif
    </p>
    <table>
        <thead><tr><th>Kue</th><th class="r">Harga</th><th class="r">Qty</th><th class="r">Subtotal</th></tr></thead>
        <tbody>
        @foreach ($pesanan->detail as $d)
            <tr>
                <td>{{ $d->produk->nama_produk }}</td>
                <td class="r">{{ number_format($d->harga_satuan, 0, ',', '.') }}</td>
                <td class="r">{{ $d->jumlah }}</td>
                <td class="r">{{ number_format($d->subtotal, 0, ',', '.') }}</td>
            </tr>
        @endforeach
        </tbody>
        <tfoot>
            <tr><th colspan="3" class="r">Total</th><th class="r">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</th></tr>
            <tr><td colspan="3" class="r">Dibayar</td><td class="r">Rp {{ number_format($pesanan->total_bayar, 0, ',', '.') }}</td></tr>
            <tr><td colspan="3" class="r">Sisa</td><td class="r">Rp {{ number_format(max(0, $pesanan->total_harga - $pesanan->total_bayar), 0, ',', '.') }}</td></tr>
        </tfoot>
    </table>
    <p style="text-align:center">Terima kasih sudah memesan!</p>
    <button class="no-print" onclick="window.print()">Cetak</button>
</body>
</html>