<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
    {
        $kategori = Kategori::withCount('produk')->orderBy('nama_kategori')->get();

        return view('admin.kategori.index', compact('kategori'));
    }

    public function store(Request $request)
    {
        Kategori::create($request->validate(['nama_kategori' => 'required|string|max:100']));

        return back()->with('success', 'Kategori ditambahkan.');
    }

    public function update(Request $request, Kategori $kategori)
    {
        $kategori->update($request->validate(['nama_kategori' => 'required|string|max:100']));

        return back()->with('success', 'Kategori diperbarui.');
    }

    public function destroy(Kategori $kategori)
    {
        if ($kategori->produk()->exists()) {
            return back()->with('error', 'Kategori masih dipakai oleh produk, tidak bisa dihapus.');
        }

        $kategori->delete();

        return back()->with('success', 'Kategori dihapus.');
    }
}