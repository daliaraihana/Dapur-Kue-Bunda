@extends('layouts.main')
@section('title', 'Kelola Kategori')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Kelola Kategori Kue</h3>
    <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#modalTambah">+ Tambah Kategori</button>
</div>

<table class="table align-middle">
    <thead><tr><th>Nama Kategori</th><th>Jumlah Produk</th><th>Aksi</th></tr></thead>
    <tbody>
    @foreach ($kategori as $k)
        <tr>
            <td>{{ $k->nama_kategori }}</td>
            <td>{{ $k->produk_count }}</td>
            <td class="d-flex gap-3">
                <a href="#" class="btn-ubah" data-id="{{ $k->id }}" data-nama="{{ $k->nama_kategori }}"
                   data-bs-toggle="modal" data-bs-target="#modalUbah">Ubah</a>
                <form method="POST" action="{{ route('admin.kategori.destroy', $k) }}" onsubmit="return confirm('Hapus kategori ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-link text-danger p-0 text-decoration-none">Hapus</button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>

<div class="modal fade" id="modalTambah" tabindex="-1"><div class="modal-dialog">
    <form method="POST" action="{{ route('admin.kategori.store') }}" class="modal-content">
        @csrf
        <div class="modal-header"><h5 class="modal-title">Tambah Kategori</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body"><input type="text" name="nama_kategori" class="form-control" placeholder="Nama kategori" required></div>
        <div class="modal-footer"><button class="btn btn-warning">Simpan</button></div>
    </form>
</div></div>

<div class="modal fade" id="modalUbah" tabindex="-1"><div class="modal-dialog">
    <form method="POST" id="formUbah" class="modal-content">
        @csrf @method('PUT')
        <div class="modal-header"><h5 class="modal-title">Ubah Kategori</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body"><input type="text" name="nama_kategori" id="namaUbah" class="form-control" required></div>
        <div class="modal-footer"><button class="btn btn-warning">Simpan</button></div>
    </form>
</div></div>

<script>
    document.querySelectorAll('.btn-ubah').forEach(b => b.addEventListener('click', () => {
        document.getElementById('formUbah').action = '{{ url('admin/kategori') }}/' + b.dataset.id;
        document.getElementById('namaUbah').value = b.dataset.nama;
    }));
</script>
@endsection