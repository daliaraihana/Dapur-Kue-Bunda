<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dapur Kue Bunda')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --coklat:#7b4a2e; --pink:#e0607e; --pink-tua:#c94d6b; --krem:#fdf6f0; --kartu:#fffaf6; --garis:#f0e0d6; }
        body { background:var(--krem); color:#3b2a20; font-family:'Segoe UI',Roboto,Arial,sans-serif; }
        h3 { color:var(--coklat); font-weight:700; }
        td a { color:var(--pink); text-decoration:none; font-weight:500; }
        td a:hover { color:var(--pink-tua); }

        .btn-warning { background:var(--pink); border:0; color:#fff; font-weight:600; border-radius:8px; }
        .btn-warning:hover { background:var(--pink-tua); color:#fff; }
        .btn { border-radius:8px; }
        .card { border:1px solid var(--garis); border-radius:12px; box-shadow:none; }
        .form-control, .form-select { border-radius:8px; border-color:#e6d3c6; }
        .form-control:focus, .form-select:focus { border-color:var(--pink); box-shadow:0 0 0 .2rem rgba(224,96,126,.2); }
        .form-check-input:checked { background-color:var(--pink); border-color:var(--pink); }
        .table { --bs-table-bg:#fff; border:1px solid var(--garis); }
        .table thead th { background:#faf0e8; color:var(--coklat); font-weight:600; font-size:.9rem; border-bottom:1px solid var(--garis); }
        .panel { background:var(--kartu); border:1px solid var(--garis); border-radius:14px; padding:28px; }

        /* Navbar pelanggan */
        .topbar { background:var(--coklat); padding:14px 0; }
        .topbar .brand { color:#fff; font-weight:700; font-size:1.15rem; text-decoration:none; }
        .topbar .links a { color:#f3dfcf; text-decoration:none; margin-left:22px; font-size:.92rem; }
        .topbar .links a:hover, .topbar .links a.active { color:#fff; font-weight:600; }
        .page { padding-top:28px; padding-bottom:40px; }

        /* Sidebar admin */
        .admin-shell { display:flex; min-height:100vh; }
        .sidebar { width:210px; background:var(--coklat); padding:22px 14px; flex-shrink:0; display:flex; flex-direction:column; }
        .side-title { color:#fff; font-weight:700; margin:0 8px 22px; font-size:1.05rem; }
        .sidebar a.item { display:block; color:#f3dfcf; text-decoration:none; padding:10px 12px; border-radius:8px; margin-bottom:4px; font-size:.92rem; }
        .sidebar a.item:hover { background:rgba(255,255,255,.1); color:#fff; }
        .sidebar a.item.active { background:var(--pink); color:#fff; font-weight:600; }
        .admin-main { flex:1; padding:30px; min-width:0; }
        @media (max-width:768px) {
            .admin-shell { flex-direction:column; }
            .sidebar { width:100%; flex-direction:row; flex-wrap:wrap; gap:4px; padding:12px; }
            .side-title { width:100%; margin-bottom:8px; }
            .admin-main { padding:16px; }
        }

        /* Kartu statistik */
        .stat { background:#fff; border:1px solid var(--garis); border-radius:12px; padding:18px 20px; }
        .stat .label { color:#8a6f5e; font-size:.85rem; }
        .stat .num { font-size:1.8rem; font-weight:700; color:var(--coklat); }

        /* Katalog */
        .pill { display:inline-block; padding:6px 18px; margin:0 6px 8px 0; border-radius:50px; background:#fff; color:var(--coklat); text-decoration:none; border:1px solid var(--garis); font-size:.9rem; }
        .pill:hover { background:#ffe9ec; color:var(--coklat); }
        .pill.active { background:var(--pink); color:#fff; border-color:var(--pink); }
        .produk-card { background:#fff; border:1px solid var(--garis); border-radius:12px; padding:12px; height:100%; display:flex; flex-direction:column; }
        .produk-img { height:130px; border-radius:8px; background:#f5e6da; display:flex; align-items:center; justify-content:center; font-size:3rem; overflow:hidden; margin-bottom:10px; position:relative; }
        .produk-img img { width:100%; height:100%; object-fit:cover; }
        .habis-tag { position:absolute; inset:0; background:rgba(0,0,0,.5); color:#fff; display:flex; align-items:center; justify-content:center; font-weight:600; }
        .harga { color:var(--pink); font-weight:700; font-size:.95rem; }

        /* Cek status */
        .stepper { display:flex; position:relative; max-width:560px; margin:30px auto 10px; }
        .stepper-line { position:absolute; top:11px; left:10%; right:10%; height:3px; background:#e6d3c6; }
        .stepper-line div { height:100%; background:var(--pink); }
        .step { position:relative; flex:1; text-align:center; font-size:.8rem; color:#8a6f5e; }
        .step .dot { width:24px; height:24px; border-radius:50%; background:#e6d3c6; margin:0 auto 8px; position:relative; z-index:1; }
        .step.done { color:var(--coklat); font-weight:600; }
        .step.done .dot { background:var(--pink); }

        /* Login */
        .auth-card { max-width:420px; margin:60px auto; background:var(--kartu); border:1px solid var(--garis); border-radius:14px; padding:32px; }
    </style>
</head>
@php $isAdmin = auth()->check() && auth()->user()->isAdmin(); @endphp
<body>

@if ($isAdmin)
<div class="admin-shell">
    <aside class="sidebar">
        <div class="side-title">Admin Panel</div>
        <a class="item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Dashboard</a>
        <a class="item {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}" href="{{ route('admin.kategori.index') }}">Kategori</a>
        <a class="item {{ request()->routeIs('admin.produk.*') ? 'active' : '' }}" href="{{ route('admin.produk.index') }}">Produk</a>
        <a class="item {{ request()->routeIs('admin.pesanan.*') ? 'active' : '' }}" href="{{ route('admin.pesanan.index') }}">Pesanan</a>
        <a class="item {{ request()->routeIs('admin.pembayaran') ? 'active' : '' }}" href="{{ route('admin.pembayaran') }}">Pembayaran</a>
        <a class="item {{ request()->routeIs('admin.laporan') ? 'active' : '' }}" href="{{ route('admin.laporan') }}">Laporan</a>
        <form method="POST" action="{{ route('logout') }}" class="mt-auto">
            @csrf
            <button class="btn btn-outline-light btn-sm w-100">Logout</button>
        </form>
    </aside>
    <main class="admin-main">
@else
    @auth
    <header class="topbar">
        <div class="container d-flex align-items-center justify-content-between flex-wrap gap-2">
            <a class="brand" href="{{ route('dashboard') }}">Dapur Kue Bunda</a>
            <nav class="links d-flex align-items-center flex-wrap">
                <a href="{{ route('katalog') }}" class="{{ request()->routeIs('katalog') ? 'active' : '' }}">Katalog</a>
                <a href="{{ route('keranjang') }}" class="{{ request()->routeIs('keranjang') ? 'active' : '' }}">Keranjang ({{ count(session('cart', [])) }})</a>
                <a href="{{ route('cek-status') }}" class="{{ request()->routeIs('cek-status') ? 'active' : '' }}">Cek Status</a>
                <form method="POST" action="{{ route('logout') }}" class="d-inline ms-4">
                    @csrf
                    <button class="btn btn-sm btn-outline-light">Logout</button>
                </form>
            </nav>
        </div>
    </header>
    @endauth
    <main class="container page">
@endif

    @if (session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if (session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif
    @if ($errors->any())
        <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif

    @yield('content')

@if ($isAdmin)
    </main>
</div>
@else
    </main>
    <a href="https://wa.me/{{ config('app.admin_wa') }}?text={{ urlencode('Halo admin, saya mau bertanya tentang kue.') }}"
       target="_blank" class="btn btn-success rounded-pill shadow position-fixed"
       style="bottom:20px; right:20px; z-index:1000">Chat Admin</a>
@endif

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>