<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use Illuminate\Http\Request;

class CekStatusController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $pesanan = null;
        $kode = trim((string) $request->kode);

        if ($kode !== '') {
            $pesanan = Pesanan::with('detail.produk')
                ->where('kode_pesanan', $kode)
                ->when(! $user->isAdmin(), fn ($q) => $q->where('user_id', $user->id))
                ->first();

            if (! $pesanan) {
                session()->now('error', 'Kode pesanan tidak ditemukan.');
            }
        }

        $riwayat = $user->pesanan()->latest()->take(10)->get();

        return view('cek-status', compact('pesanan', 'kode', 'riwayat'));
    }
}