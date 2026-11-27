<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ProdukController extends Controller
{
    private function rules(): array
    {
        return [
            'kategori_id' => 'required|exists:kategori,id',
            'nama_produk' => 'required|string|max:150',
            'deskripsi' => 'nullable|string|max:1000',
            'harga' => 'required|integer|min:0',
            'stok_status' => 'required|in:tersedia,habis',
            'foto' => 'nullable|image|max:2048',
        ];
    }

    private function simpanFoto(Request $request): string
    {
        $file = $request->file('foto');
        $nama = time().'_'.Str::random(6).'.'.$file->extension();
        $file->move(public_path('uploads/produk'), $nama);

        return 'produk/'.$nama;
    }

    private function hapusFoto(?string $foto): void
    {
        if ($foto) {
            File::delete(public_path('uploads/'.$foto));
        }
    }

    public function index()
    {
        $produk = Produk::with('kategori')->latest()->get();

        return view('admin.produk.index', compact('produk'));
    }

    public function create()
    {
        return view('admin.produk.form', ['produk' => new Produk(), 'kategori' => Kategori::all()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        if ($request->hasFile('foto')) {
            $data['foto'] = $this->simpanFoto($request);
        }

        Produk::create($data);

        return redirect()->route('admin.produk.index')->with('success', 'Produk ditambahkan.');
    }

    public function edit(Produk $produk)
    {
        return view('admin.produk.form', ['produk' => $produk, 'kategori' => Kategori::all()]);
    }

    public function update(Request $request, Produk $produk)
    {
        $data = $request->validate($this->rules());

        if ($request->hasFile('foto')) {
            $this->hapusFoto($produk->foto);
            $data['foto'] = $this->simpanFoto($request);
        } else {
            unset($data['foto']);
        }

        $produk->update($data);

        return redirect()->route('admin.produk.index')->with('success', 'Produk diperbarui.');
    }

    public function destroy(Produk $produk)
    {
        try {
            $produk->delete();
        } catch (\Illuminate\Database\QueryException $e) {
            return back()->with('error', 'Produk sudah pernah dipesan, tidak bisa dihapus. Ubah status menjadi "habis" saja.');
        }

        $this->hapusFoto($produk->foto);

        return back()->with('success', 'Produk dihapus.');
    }
}