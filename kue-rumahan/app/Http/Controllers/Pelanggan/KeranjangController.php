<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use Illuminate\Http\Request;

class KeranjangController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);

        $items = Produk::whereIn('id', array_keys($cart))->get()->map(fn ($p) => (object) [
            'produk' => $p,
            'jumlah' => $cart[$p->id],
            'subtotal' => $p->harga * $cart[$p->id],
        ]);

        $total = $items->sum('subtotal');

        return view('keranjang.index', compact('items', 'total'));
    }

    public function tambah(Request $request, Produk $produk)
    {
        if ($produk->stok_status === 'habis') {
            return back()->with('error', "{$produk->nama_produk} sedang habis.");
        }

        $cart = session('cart', []);
        $cart[$produk->id] = ($cart[$produk->id] ?? 0) + max(1, (int) $request->input('jumlah', 1));
        session(['cart' => $cart]);

        return back()->with('success', "{$produk->nama_produk} ditambahkan ke keranjang.");
    }

    public function update(Request $request, Produk $produk)
    {
        $request->validate(['jumlah' => 'required|integer|min:1|max:100']);

        $cart = session('cart', []);
        if (isset($cart[$produk->id])) {
            $cart[$produk->id] = (int) $request->jumlah;
            session(['cart' => $cart]);
        }

        return back();
    }

    public function hapus(Produk $produk)
    {
        $cart = session('cart', []);
        unset($cart[$produk->id]);
        session(['cart' => $cart]);

        return back()->with('success', 'Item dihapus dari keranjang.');
    }
}