@extends('layouts.main')
@section('title', 'Kelola Produk')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h3>Produk Kue</h3>
    <a href="{{ route('admin.produk.create') }}" class="btn btn-warning">+ Tambah Produk</a>
</div>
<div class="table-responsive">
    <table class="table bg-white align-middle">
        <thead><tr><th>Foto</th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
        @foreach ($produk as $p)
            <tr>
                <td>
                    @if ($p->foto) <img src="{{ asset('uploads/'.$p->foto) }}" width="60" height="60" style="object-fit:cover" class="rounded">
                    @else 🧁 @endif
                </td>
                <td>{{ $p->nama_produk }}</td>
                <td>{{ $p->kategori->nama_kategori }}</td>
                <td>Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                <td><span class="badge bg-{{ $p->stok_status === 'tersedia' ? 'success' : 'secondary' }}">{{ ucfirst($p->stok_status) }}</span></td>
                <td class="d-flex gap-1">
                    <a href="{{ route('admin.produk.edit', $p) }}" class="btn btn-sm btn-primary">Ubah</a>
                    <form method="POST" action="{{ route('admin.produk.destroy', $p) }}" onsubmit="return confirm('Hapus produk ini?')">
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