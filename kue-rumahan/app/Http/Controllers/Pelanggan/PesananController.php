<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PesananController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_pemesan' => 'required|string|max:100',
            'no_hp' => 'required|string|max:20',
            'metode_ambil' => 'required|in:ambil,antar',
            'alamat' => 'required_if:metode_ambil,antar|nullable|string|max:500',
            'tanggal_ambil' => 'required|date|after_or_equal:today',
        ]);

        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('keranjang')->with('error', 'Keranjang masih kosong.');
        }

        $produk = Produk::whereIn('id', array_keys($cart))->where('stok_status', 'tersedia')->get();
        if ($produk->isEmpty()) {
            return redirect()->route('keranjang')->with('error', 'Produk di keranjang tidak tersedia.');
        }

        $pesanan = DB::transaction(function () use ($data, $produk, $cart, $request) {
            $total = $produk->sum(fn ($p) => $p->harga * $cart[$p->id]);

            do {
                $kode = 'KUE-'.now()->format('ymd').'-'.strtoupper(Str::random(4));
            } while (Pesanan::where('kode_pesanan', $kode)->exists());

            $pesanan = Pesanan::create($data + [
                'kode_pesanan' => $kode,
                'user_id' => $request->user()->id,
                'total_harga' => $total,
                'status' => 'baru',
            ]);

            foreach ($produk as $p) {
                $pesanan->detail()->create([
                    'produk_id' => $p->id,
                    'jumlah' => $cart[$p->id],
                    'harga_satuan' => $p->harga,
                    'subtotal' => $p->harga * $cart[$p->id],
                ]);
            }

            return $pesanan;
        });

        session()->forget('cart');

        return redirect()->route('cek-status', ['kode' => $pesanan->kode_pesanan])
            ->with('success', 'Pesanan terkirim! Simpan kode pesanan Anda: '.$pesanan->kode_pesanan);
    }
}