<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\Produk;

class DashboardController extends Controller
{
    public function index()
    {
        $baru = Pesanan::where('status', 'baru')->count();
        $diproses = Pesanan::whereIn('status', ['dikonfirmasi', 'diproses', 'siap'])->count();
        $pendapatan = Pembayaran::whereMonth('tanggal_bayar', now()->month)
            ->whereYear('tanggal_bayar', now()->year)
            ->sum('jumlah_bayar');
        $totalProduk = Produk::count();
        $terbaru = Pesanan::latest()->take(5)->get();

        return view('admin.dashboard', compact('baru', 'diproses', 'pendapatan', 'totalProduk', 'terbaru'));
    }
}