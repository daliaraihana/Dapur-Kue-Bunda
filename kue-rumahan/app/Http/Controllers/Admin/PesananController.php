<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PesananController extends Controller
{
    public function index(Request $request)
    {
        $pesanan = Pesanan::with('pembayaran')
            ->when($request->status, fn ($q, $v) => $q->where('status', $v))
            ->when($request->q, fn ($q, $v) => $q->where(fn ($w) => $w
                ->where('kode_pesanan', 'like', "%{$v}%")
                ->orWhere('nama_pemesan', 'like', "%{$v}%")))
            ->latest()
            ->get();

        return view('admin.pesanan.index', compact('pesanan'));
    }

    public function show(Pesanan $pesanan)
    {
        $pesanan->load('detail.produk', 'pembayaran', 'user');

        return view('admin.pesanan.show', compact('pesanan'));
    }

    public function status(Request $request, Pesanan $pesanan)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(Pesanan::STATUS))],
        ]);

        $pesanan->update($data);

        return back()->with('success', 'Status pesanan diperbarui.');
    }

    public function bayar(Request $request, Pesanan $pesanan)
    {
        $data = $request->validate([
            'jumlah_bayar' => 'required|integer|min:1',
            'metode' => 'required|in:tunai,transfer',
            'tanggal_bayar' => 'required|date',
        ]);

        $pesanan->pembayaran()->create($data);

        return back()->with('success', 'Pembayaran dicatat.');
    }

    public function pembayaran()
    {
        $pembayaran = \App\Models\Pembayaran::with('pesanan')->latest('tanggal_bayar')->latest('id')->get();

        $belumLunas = Pesanan::with('pembayaran')
            ->where('status', '!=', 'dibatalkan')
            ->latest()->get()
            ->filter(fn ($p) => $p->total_bayar < $p->total_harga);

        return view('admin.pembayaran', compact('pembayaran', 'belumLunas'));
    }

    public function nota(Pesanan $pesanan)
    {
        $pesanan->load('detail.produk', 'pembayaran');

        return view('admin.pesanan.nota', compact('pesanan'));
    }
}