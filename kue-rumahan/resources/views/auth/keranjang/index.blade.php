@extends('layouts.main')
@section('title', 'Keranjang')
@section('content')
<h3 class="mb-3">Keranjang & Pemesanan</h3>

@if ($items->isEmpty())
    <div class="alert alert-info">Keranjang masih kosong. <a href="{{ route('katalog') }}">Lihat katalog</a></div>
@else
<div class="row g-4">
    <div class="col-lg-7">
        <div class="table-responsive">
            <table class="table bg-white align-middle">
                <thead><tr><th>Kue</th><th>Harga</th><th style="width:130px">Jumlah</th><th>Subtotal</th><th></th></tr></thead>
                <tbody>
                @foreach ($items as $i)
                    <tr>
                        <td>{{ $i->produk->nama_produk }}
                            @if ($i->produk->stok_status === 'habis') <span class="badge bg-danger">Habis</span> @endif
                        </td>
                        <td>Rp {{ number_format($i->produk->harga, 0, ',', '.') }}</td>
                        <td>
                            <form method="POST" action="{{ route('keranjang.update', $i->produk) }}" class="d-flex gap-1">
                                @csrf @method('PATCH')
                                <input type="number" name="jumlah" value="{{ $i->jumlah }}" min="1" class="form-control form-control-sm">
                                <button class="btn btn-sm btn-outline-secondary">OK</button>
                            </form>
                        </td>
                        <td>Rp {{ number_format($i->subtotal, 0, ',', '.') }}</td>
                        <td>
                            <form method="POST" action="{{ route('keranjang.hapus', $i->produk) }}">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">&times;</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
                <tfoot><tr><th colspan="3" class="text-end">Total</th><th colspan="2">Rp {{ number_format($total, 0, ',', '.') }}</th></tr></tfoot>
            </table>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5>Data Pemesan</h5>
                <form method="POST" action="{{ route('pesanan.store') }}">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label">Nama pemesan</label>
                        <input type="text" name="nama_pemesan" class="form-control" value="{{ old('nama_pemesan', auth()->user()->name) }}" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">No. HP / WhatsApp</label>
                        <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp') }}" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Tanggal ambil / kirim</label>
                        <input type="date" name="tanggal_ambil" class="form-control" min="{{ now()->toDateString() }}" value="{{ old('tanggal_ambil') }}" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Metode</label>
                        <select name="metode_ambil" id="metode" class="form-select">
                            <option value="ambil" @selected(old('metode_ambil') == 'ambil')>Ambil sendiri</option>
                            <option value="antar" @selected(old('metode_ambil') == 'antar')>Diantar</option>
                        </select>
                    </div>
                    <div class="mb-3" id="boxAlamat">
                        <label class="form-label">Alamat pengantaran</label>
                        <textarea name="alamat" rows="2" class="form-control">{{ old('alamat') }}</textarea>
                    </div>
                    <button class="btn btn-warning w-100">Kirim Pesanan</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    const metode = document.getElementById('metode');
    const box = document.getElementById('boxAlamat');
    const toggle = () => box.style.display = metode.value === 'antar' ? 'block' : 'none';
    metode.addEventListener('change', toggle);
    toggle();
</script>
@endif
@endsection