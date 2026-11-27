<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Penjualan - Dapur Kue Bunda</title>
    <style>
        body { margin:0; font-family:Georgia,serif; background:#fbf6f0; color:#2b1d12; }
        main { max-width:1000px; margin:0 auto; padding:24px 16px; }
        h1 { color:#4e2c17; margin:0 0 4px; }
        .filter { display:flex; gap:8px; flex-wrap:wrap; margin:16px 0; }
        .filter input, .filter select { padding:9px 10px; border:1px solid #e6d8c9; border-radius:8px; font:inherit; }
        .btn { background:#7a4a2b; color:#fff; border:0; border-radius:8px; padding:9px 16px; font:inherit; cursor:pointer; }
        .ringkas { display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:12px; margin-bottom:20px; }
        .box { background:#fff; border:1px solid #e6d8c9; border-radius:10px; padding:14px; }
        .box b { display:block; font-size:1.3rem; color:#7a4a2b; }
        h2 { color:#4e2c17; font-size:1.1rem; margin:22px 0 8px; }
        .tabel { overflow-x:auto; background:#fff; border:1px solid #e6d8c9; border-radius:10px; }
        table { width:100%; border-collapse:collapse; font-size:.92rem; }
        th, td { padding:10px 12px; text-align:left; border-bottom:1px solid #f0e6da; white-space:nowrap; }
        th { background:#f6ece1; }
        .kanan { text-align:right; }
        @media print { .filter, .btn { display:none; } body { background:#fff; } }
    </style>
</head>
<body>
<main>
    <h1>Laporan Penjualan</h1>
    <div>Periode {{ \Carbon\Carbon::parse($dari)->format('d M Y') }} sampai {{ \Carbon\Carbon::parse($sampai)->format('d M Y') }}</div>

    <form class="filter" method="GET" action="{{ route('admin.laporan') }}">
        <input type="date" name="dari" value="{{ $dari }}">
        <input type="date" name="sampai" value="{{ $sampai }}">
        <select name="status">
            <option value="">Semua status</option>
            @foreach ($daftarStatus as $s)
                <option value="{{ $s }}" @selected(request('status') == $s)>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
        <button class="btn" type="submit">Tampilkan</button>
        <button class="btn" type="button" onclick="window.print()">Cetak</button>
    </form>

    <div class="ringkas">
        <div class="box">Jumlah pesanan<b>{{ $ringkasan['jumlah_pesanan'] }}</b></div>
        <div class="box">Total omzet<b>Rp {{ number_format($ringkasan['omzet'], 0, ',', '.') }}</b></div>
        <div class="box">Rata-rata per pesanan<b>Rp {{ number_format($ringkasan['rata_rata'], 0, ',', '.') }}</b></div>
    </div>

    <h2>Kue terlaris</h2>
    <div class="tabel">
        <table>
            <tr><th>Kue</th><th class="kanan">Terjual</th><th class="kanan">Omzet</th></tr>
            @forelse ($terlaris as $t)
                <tr>
                    <td>{{ $t->nama_produk }}</td>
                    <td class="kanan">{{ $t->terjual }}</td>
                    <td class="kanan">Rp {{ number_format($t->omzet, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="3">Belum ada penjualan di periode ini.</td></tr>
            @endforelse
        </table>
    </div>

    <h2>Daftar pesanan</h2>
    <div class="tabel">
        <table>
            <tr><th>No</th><th>Tanggal</th><th>Pelanggan</th><th>Status</th><th class="kanan">Total</th></tr>
            @forelse ($pesanan as $p)
                <tr>
                    <td>{{ $p->kode_pesanan }}</td>
                    <td>{{ \Carbon\Carbon::parse($p->created_at)->format('d M Y, H:i') }}</td>
                    <td>{{ $p->nama_pemesan }}</td>
                    <td>{{ ucfirst($p->status) }}</td>
                    <td class="kanan">Rp {{ number_format($p->total_harga, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="5">Tidak ada pesanan di periode ini.</td></tr>
            @endforelse
        </table>
    </div>
</main>
</body>
</html>