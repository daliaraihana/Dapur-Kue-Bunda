@extends('layouts.main')
@section('title', 'Kelola Kategori')
@section('content')
<h3 class="mb-3">Kategori Kue</h3>

<form method="POST" action="{{ route('admin.kategori.store') }}" class="row g-2 mb-4">
    @csrf
    <div class="col-md-8"><input type="text" name="nama_kategori" class="form-control" placeholder="Nama kategori baru" required></div>
    <div class="col-md-4"><button class="btn btn-warning w-100">Tambah</button></div>
</form>

<div class="table-responsive">
    <table class="table bg-white align-middle">
        <thead><tr><th>Nama kategori</th><th>Jumlah produk</th><th style="width:260px">Aksi</th></tr></thead>
        <tbody>
        @foreach ($kategori as $k)
            <tr>
                <td>
                    <form method="POST" action="{{ route('admin.kategori.update', $k) }}" class="d-flex gap-1" id="f{{ $k->id }}">
                        @csrf @method('PUT')
                        <input type="text" name="nama_kategori" value="{{ $k->nama_kategori }}" class="form-control form-control-sm">
                    </form>
                </td>
                <td>{{ $k->produk_count }}</td>
                <td class="d-flex gap-1">
                    <button form="f{{ $k->id }}" class="btn btn-sm btn-primary">Simpan</button>
                    <form method="POST" action="{{ route('admin.kategori.destroy', $k) }}" onsubmit="return confirm('Hapus kategori ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection