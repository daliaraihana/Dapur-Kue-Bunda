@extends('layouts.main')
@section('title', $produk->exists ? 'Ubah Produk' : 'Tambah Produk')
@section('content')
<h3 class="mb-3">{{ $produk->exists ? 'Ubah' : 'Tambah' }} Produk</h3>
<div class="card shadow-sm" style="max-width:640px">
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data"
              action="{{ $produk->exists ? route('admin.produk.update', $produk) : route('admin.produk.store') }}">
            @csrf
            @if ($produk->exists) @method('PUT') @endif

            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <select name="kategori_id" class="form-select" required>
                    @foreach ($kategori as $k)
                        <option value="{{ $k->id }}" @selected(old('kategori_id', $produk->kategori_id) == $k->id)>{{ $k->nama_kategori }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Nama produk</label>
                <input type="text" name="nama_produk" class="form-control" value="{{ old('nama_produk', $produk->nama_produk) }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" rows="3" class="form-control">{{ old('deskripsi', $produk->deskripsi) }}</textarea>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Harga (Rp)</label>
                    <input type="number" name="harga" min="0" class="form-control" value="{{ old('harga', $produk->harga) }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Ketersediaan</label>
                    <select name="stok_status" class="form-select">
                        <option value="tersedia" @selected(old('stok_status', $produk->stok_status) === 'tersedia')>Tersedia</option>
                        <option value="habis" @selected(old('stok_status', $produk->stok_status) === 'habis')>Habis</option>
                    </select>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Foto (maks 2 MB)</label>
                <input type="file" name="foto" accept="image/*" class="form-control">
                @if ($produk->foto)
                    <img src="{{ asset('uploads/'.$produk->foto) }}" width="100" class="mt-2 rounded">
                @endif
            </div>
            <button class="btn btn-warning">Simpan</button>
            <a href="{{ route('admin.produk.index') }}" class="btn btn-light">Batal</a>
        </form>
    </div>
</div>
@endsection