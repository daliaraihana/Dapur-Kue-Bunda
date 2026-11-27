<?php

namespace App\Http\Controllers;

use App\Models\Kue;
use Illuminate\Http\Request;

class KueController extends Controller
{
    public function index()
    {
        $kues = Kue::all();
        return view('kue.index', compact('kues'));
    }

    public function create()
    {
        return view('kue.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kue' => 'required',
            'deskripsi' => 'required',
            'harga' => 'required|integer'
        ]);

        Kue::create($request->all());
        return redirect()->route('kue.index')->with('success','Kue berhasil ditambahkan');
    }

    public function edit(Kue $kue)
    {
        return view('kue.edit', compact('kue'));
    }

    public function update(Request $request, Kue $kue)
    {
        $request->validate([
            'nama_kue' => 'required',
            'deskripsi' => 'required',
            'harga' => 'required|integer'
        ]);

        $kue->update($request->all());
        return redirect()->route('kue.index')->with('success','Data kue berhasil diubah');
    }

    public function destroy(Kue $kue)
    {
        $kue->delete();
        return redirect()->route('kue.index')->with('success','Kue berhasil dihapus');
    }
}