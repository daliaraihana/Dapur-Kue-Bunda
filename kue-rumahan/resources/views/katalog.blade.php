<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Katalog - Dapur Kue Bunda</title>
    <style>
        :root { --coklat:#7a4a2b; --tua:#4e2c17; --krem:#fbf6f0; --garis:#e6d8c9; --hijau:#2e7d4f; }
        * { box-sizing:border-box; }
        body { margin:0; font-family:Georgia,serif; background:var(--krem); color:#2b1d12; }
        nav { background:var(--coklat); color:#fff; display:flex; justify-content:space-between; align-items:center; padding:14px 20px; flex-wrap:wrap; gap:10px; }
        nav a { color:#fff; text-decoration:none; margin-left:16px; }
        nav button { background:none; border:1px solid #fff; color:#fff; border-radius:6px; padding:5px 12px; margin-left:16px; cursor:pointer; }
        main { max-width:1100px; margin:0 auto; padding:24px 16px 90px; }
        h1 { margin:0 0 16px; color:var(--tua); }
        .filter { display:flex; gap:8px; flex-wrap:wrap; margin-bottom:22px; }
        .filter input, .filter select { padding:10px 12px; border:1px solid var(--garis); border-radius:8px; font:inherit; }
        .filter input { flex:1; min-width:160px; }
        .btn { background:var(--coklat); color:#fff; border:0; border-radius:8px; padding:10px 16px; font:inherit; cursor:pointer; }
        .btn:hover { background:var(--tua); }
        .btn:disabled { background:#b9a998; cursor:not-allowed; }
        .grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(230px,1fr)); gap:18px; }
        .kartu { background:#fff; border:1px solid var(--garis); border-radius:12px; overflow:hidden; display:flex; flex-direction:column; }
        .foto { width:100%; aspect-ratio:4/3; object-fit:cover; background:#efe3d5; display:flex; align-items:center; justify-content:center; color:#9b8570; }
        .isi { padding:14px; display:flex; flex-direction:column; gap:6px; flex:1; }
        .isi h3 { margin:0; font-size:1.05rem; }
        .isi p { margin:0; font-size:.9rem; color:#6b5646; flex:1; }
        .kat { font-size:.8rem; color:#6b5646; }
        .harga { font-weight:bold; color:var(--coklat); }
        .flash { background:#e5f4ea; border:1px solid #b9dfc6; padding:10px 14px; border-radius:8px; margin-bottom:16px; }
        .kosong { text-align:center; padding:50px 0; color:#6b5646; }
        .chat { position:fixed; right:18px; bottom:18px; background:var(--hijau); color:#fff; padding:12px 18px; border-radius:30px; text-decoration:none; }
    </style>
</head>
<body>
<nav>
    <strong>Dapur Kue Bunda</strong>
    <div>
        <a href="{{ url('/katalog') }}"><strong>Katalog</strong></a>
        <a href="{{ url('/keranjang') }}">Keranjang ({{ array_sum(session('cart', [])) }})</a>
        <a href="{{ url('/cek-status') }}">Cek Status</a>
        @auth
            <form method="POST" action="{{ route('logout') }}" style="display:inline">
                @csrf
                <button type="submit">Logout</button>
            </form>
        @endauth
    </div>
</nav>

<main>
    <h1>Katalog Kue</h1>

    @if ($errors->any())
    <div class="flash" style="background:#fdecec;border-color:#f3b9b9">
        @foreach ($errors->all() as $e) {{ $e }}<br> @endforeach
    </div>
    @endif
    @if (session('error'))
    <div class="flash" style="background:#fdecec;border-color:#f3b9b9">{{ session('error') }}</div>
    @endif

    @if (session('success'))
        <div class="flash">{{ session('success') }}</div>
    @endif

    <form class="filter" method="GET" action="{{ url('/katalog') }}">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama kue">
        <select name="kategori">
            <option value="">Semua kategori</option>
            @foreach ($kategori as $k)
                <option value="{{ $k->id }}" @selected(request('kategori') == $k->id)>{{ $k->nama_kategori }}</option>
            @endforeach
        </select>
        <button class="btn" type="submit">Cari</button>
    </form>

    @if ($produk->isEmpty())
        <div class="kosong">Kue tidak ditemukan. Coba kata kunci atau kategori lain.</div>
    @else
        <div class="grid">
            @foreach ($produk as $p)
                <div class="kartu">
                    @if ($p->foto)
                        @php
                            $nama = basename($p->foto);
                            $url = file_exists(public_path('uploads/produk/' . $nama))
                                ? '/uploads/produk/' . $nama
                                : '/storage/' . $p->foto;
                        @endphp
                        <img class="foto" src="{{ $url }}" alt="{{ $p->nama_produk }}">
                    @else
                        <div class="foto">Belum ada foto</div>
                    @endif
                    <div class="isi">
                        <span class="kat">{{ $p->kategori->nama_kategori ?? '' }}</span>
                        <h3>{{ $p->nama_produk }}</h3>
                        <p>{{ \Illuminate\Support\Str::limit($p->deskripsi ?? '', 70) }}</p>
                        <span class="harga">Rp {{ number_format($p->harga ?? 0, 0, ',', '.') }}</span>
                        <form method="POST" action="{{ route('keranjang.tambah', $p->id) }}">
                            @csrf
                            <button class="btn" type="submit" style="width:100%"
                                @disabled(($p->stok_status ?? '') === 'habis')>
                                Tambah ke keranjang
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</main>

<a class="chat" href="{{ url('/chat') }}">Chat Admin</a>
</body>
</html>