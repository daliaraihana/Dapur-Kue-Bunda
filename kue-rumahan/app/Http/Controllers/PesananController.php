<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Http\Request;

class PesananController extends Controller
{
    public function index()
    {
        $pesanans = Pesanan::with('kue')->get();
        return view('pesanan.index', compact('pesanans'));
    }

    public function create()
    {
        $kues = \App\Models\Kue::all();
        return view('pesanan.create', compact('kues'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kue_id' => 'required',
            'nama_pembeli' => 'required',
            'alamat' => 'required',
            'jumlah' => 'required|integer'
        ]);

        $hargaKue = \App\Models\Kue::find($request->kue_id)->harga;
        $request['total_harga'] = $hargaKue * $request->jumlah;

        Pesanan::create($request->all());
        return redirect()->route('pesanan.index')->with('success','Pesanan berhasil dibuat');
    }

    public function edit(Pesanan $pesanan)
    {
        $kues = \App\Models\Kue::all();
        return view('pesanan.edit', compact('pesanan','kues'));
    }

    public function update(Request $request, Pesanan $pesanan)
    {
        $request->validate([
            'kue_id' => 'required',
            'nama_pembeli' => 'required',
            'alamat' => 'required',
            'jumlah' => 'required|integer'
        ]);

        $hargaKue = \App\Models\Kue::find($request->kue_id)->harga;
        $request['total_harga'] = $hargaKue * $request->jumlah;

        $pesanan->update($request->all());
        return redirect()->route('pesanan.index')->with('success','Pesanan berhasil diubah');
    }

    public function destroy(Pesanan $pesanan)
    {
        $pesanan->delete();
        return redirect()->route('pesanan.index')->with('success','Pesanan berhasil dihapus');
    }
}