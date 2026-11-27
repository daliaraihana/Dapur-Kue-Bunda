<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $dari   = $request->dari   ?? now()->startOfMonth()->toDateString();
        $sampai = $request->sampai ?? now()->toDateString();
        $batal  = ['dibatalkan', 'batal', 'ditolak'];

        $pesanan = DB::table('pesanan')
            ->whereBetween('created_at', [$dari . ' 00:00:00', $sampai . ' 23:59:59'])
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->orderByDesc('created_at')
            ->get();

        $sah = $pesanan->whereNotIn('status', $batal);

        $ringkasan = [
            'jumlah_pesanan' => $pesanan->count(),
            'omzet'          => $sah->sum('total_harga'),
            'rata_rata'      => $sah->count() ? round($sah->sum('total_harga') / $sah->count()) : 0,
        ];

        // cari nama kolom di detail_pesanan yang ada
        $kolom = fn (array $opsi) => collect($opsi)
            ->first(fn ($k) => Schema::hasColumn('detail_pesanan', $k));

        $kJumlah = $kolom(['jumlah', 'qty']);
        $kHarga  = $kolom(['harga', 'harga_satuan', 'harga_produk']);
        $kSub    = $kolom(['subtotal', 'sub_total']);

        $terlaris = collect();

        if ($kJumlah) {
            $omzetSql = $kSub
                ? "SUM(detail_pesanan.$kSub)"
                : ($kHarga ? "SUM(detail_pesanan.$kJumlah * detail_pesanan.$kHarga)" : "SUM(detail_pesanan.$kJumlah * produk.harga)");

            $terlaris = DB::table('detail_pesanan')
                ->join('pesanan', 'pesanan.id', '=', 'detail_pesanan.pesanan_id')
                ->join('produk', 'produk.id', '=', 'detail_pesanan.produk_id')
                ->whereBetween('pesanan.created_at', [$dari . ' 00:00:00', $sampai . ' 23:59:59'])
                ->whereNotIn('pesanan.status', $batal)
                ->select(
                    'produk.nama_produk',
                    DB::raw("SUM(detail_pesanan.$kJumlah) as terjual"),
                    DB::raw("$omzetSql as omzet")
                )
                ->groupBy('produk.id', 'produk.nama_produk')
                ->orderByDesc('terjual')
                ->limit(5)
                ->get();
        }

        $daftarStatus = DB::table('pesanan')->distinct()->pluck('status');

        return view('admin.laporan', compact(
            'pesanan', 'ringkasan', 'terlaris', 'daftarStatus', 'dari', 'sampai'
        ));
    }
}