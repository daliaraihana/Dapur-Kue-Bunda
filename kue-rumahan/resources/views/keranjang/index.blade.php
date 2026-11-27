@extends('layouts.main')
@section('title', 'Keranjang')
@section('content')
<div class="panel">
    <h3 class="mb-4">Keranjang dan Data Pemesan</h3>

    @if ($items->isEmpty())
        <div class="alert alert-info mb-0">Keranjang masih kosong. <a href="{{ route('katalog') }}">Lihat katalog</a></div>
    @else
    <div class="row g-4">
        <div class="col-lg-7">
            <table class="table align-middle">
                <thead><tr><th>Produk</th><th style="width:130px">Jml</th><th>Subtotal</th><th></th></tr></thead>
                <tbody>
                @foreach ($items as $i)
                    <tr>
                        <td>{{ $i->produk->nama_produk }}
                            @if ($i->produk->stok_status === 'habis') <span class="badge bg-danger">Habis</span> @endif
                        </td>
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
                <tfoot>
                    <tr><th colspan="2">Total</th><th colspan="2" style="color:var(--pink)">Rp {{ number_format($total, 0, ',', '.') }}</th></tr>
                </tfoot>
            </table>
        </div>

        <div class="col-lg-5">
            <div class="card"><div class="card-body">
                <form method="POST" action="{{ route('pesanan.store') }}">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label small mb-1">Nama pemesan</label>
                        <input type="text" name="nama_pemesan" class="form-control" value="{{ old('nama_pemesan', auth()->user()->name) }}" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small mb-1">No. HP / WhatsApp</label>
                        <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp') }}" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small mb-1">Tanggal ambil / kirim</label>
                        <input type="date" name="tanggal_ambil" class="form-control" min="{{ now()->toDateString() }}" value="{{ old('tanggal_ambil') }}" required>
                    </div>
                    <div class="mb-2">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="metode_ambil" id="m1" value="ambil" {{ old('metode_ambil', 'ambil') === 'ambil' ? 'checked' : '' }}>
                            <label class="form-check-label small" for="m1">Ambil sendiri</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="metode_ambil" id="m2" value="antar" {{ old('metode_ambil') === 'antar' ? 'checked' : '' }}>
                            <label class="form-check-label small" for="m2">Diantar</label>
                        </div>
                    </div>
                    <div class="mb-3" id="boxAlamat">
                        <label class="form-label small mb-1">Alamat pengantaran</label>
                        <textarea name="alamat" rows="2" class="form-control">{{ old('alamat') }}</textarea>
                    </div>
                    <button class="btn btn-warning w-100 py-2">Kirim Pesanan</button>
                </form>
            </div></div>
        </div>
    </div>

    <script>
        const box = document.getElementById('boxAlamat');
        const toggle = () => box.style.display = document.querySelector('input[name=metode_ambil]:checked').value === 'antar' ? 'block' : 'none';
        document.querySelectorAll('input[name=metode_ambil]').forEach(r => r.addEventListener('change', toggle));
        toggle();
    </script>
    @endif
</div>
@endsection