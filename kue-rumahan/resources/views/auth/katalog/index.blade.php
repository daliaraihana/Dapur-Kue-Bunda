@extends('layouts.main')
@section('title', 'Katalog Kue')
@section('content')
<h3 class="mb-3">Katalog Kue</h3>

<form method="GET" class="row g-2 mb-4">
    <div class="col-md-5">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari kue...">
    </div>
    <div class="col-md-4">
        <select name="kategori" class="form-select">
            <option value="">Semua kategori</option>
            @foreach ($kategori as $k)
                <option value="{{ $k->id }}" @selected(request('kategori') == $k->id)>{{ $k->nama_kategori }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3"><button class="btn btn-warning w-100">Cari</button></div>
</form>

<div class="row g-3">
    @forelse ($produk as $p)
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card card-produk h-100 shadow-sm">
                @if ($p->foto)
                    <img src="{{ asset('uploads/'.$p->foto) }}" class="card-img-top" alt="{{ $p->nama_produk }}">
                @else
                    <div class="ph card-img-top">🧁</div>
                @endif
                <div class="card-body d-flex flex-column">
                    <small class="text-muted">{{ $p->kategori->nama_kategori }}</small>
                    <h6 class="card-title">{{ $p->nama_produk }}</h6>
                    <p class="small text-muted mb-2">{{ $p->deskripsi }}</p>
                    <div class="mt-auto">
                        <div class="fw-bold mb-2">Rp {{ number_format($p->harga, 0, ',', '.') }}</div>
                        @if ($p->stok_status === 'tersedia')
                            <form method="POST" action="{{ route('keranjang.tambah', $p) }}" class="d-flex gap-1">
                                @csrf
                                <input type="number" name="jumlah" value="1" min="1" class="form-control form-control-sm" style="width:70px">
                                <button class="btn btn-sm btn-warning flex-grow-1">+ Keranjang</button>
                            </form>
                        @else
                            <span class="badge bg-secondary">Habis</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @empty
        <p class="text-muted">Kue tidak ditemukan.</p>
    @endforelse
</div>
@endsection