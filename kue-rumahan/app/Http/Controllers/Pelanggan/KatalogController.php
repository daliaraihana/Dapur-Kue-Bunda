<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    public function index(Request $request)
    {
        $kategori = Kategori::orderBy('nama_kategori')->get();

        $produk = Produk::with('kategori')
            ->when($request->kategori, fn ($q, $v) => $q->where('kategori_id', $v))
            ->when($request->q, fn ($q, $v) => $q->where('nama_produk', 'like', "%{$v}%"))
            ->latest()
            ->get();

        return view('katalog', compact('produk', 'kategori'));
    }
}