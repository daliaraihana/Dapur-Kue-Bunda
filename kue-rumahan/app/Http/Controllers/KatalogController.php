<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    public function index(Request $request)
    {
        $produk = Produk::query()
            ->when($request->q, fn ($q, $cari) => $q->where('nama', 'like', "%{$cari}%"))
            ->orderBy('nama')
            ->get();

        return view('katalog', compact('produk'));
    }
}