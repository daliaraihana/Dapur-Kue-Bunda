<?php


use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\PesananController as AdminPesananController;
use App\Http\Controllers\Admin\ProdukController;
use App\Http\Controllers\Pelanggan\CekStatusController;
use App\Http\Controllers\Pelanggan\KatalogController;
use App\Http\Controllers\Pelanggan\KeranjangController;
use App\Http\Controllers\Pelanggan\PesananController as PelangganPesananController;
use App\Http\Middleware\AdminMiddleware;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => auth()->check() ? redirect()->route('dashboard') : redirect()->route('login'));

Route::get('/dashboard', function () {
    return auth()->user()->isAdmin()
        ? redirect()->route('admin.dashboard')
        : redirect()->route('katalog');
})->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/katalog', [KatalogController::class, 'index'])->name('katalog');

    Route::get('/keranjang', [KeranjangController::class, 'index'])->name('keranjang');
    Route::post('/keranjang/{produk}', [KeranjangController::class, 'tambah'])->name('keranjang.tambah');
    Route::patch('/keranjang/{produk}', [KeranjangController::class, 'update'])->name('keranjang.update');
    Route::delete('/keranjang/{produk}', [KeranjangController::class, 'hapus'])->name('keranjang.hapus');

    Route::post('/pesanan', [PelangganPesananController::class, 'store'])->name('pesanan.store');
    Route::get('/cek-status', [CekStatusController::class, 'index'])->name('cek-status');
});

Route::middleware(['auth', AdminMiddleware::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan');
    Route::resource('kategori', KategoriController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('produk', ProdukController::class)->except(['show']);

    Route::get('pesanan', [AdminPesananController::class, 'index'])->name('pesanan.index');
    Route::get('pesanan/{pesanan}', [AdminPesananController::class, 'show'])->name('pesanan.show');
    Route::patch('pesanan/{pesanan}/status', [AdminPesananController::class, 'status'])->name('pesanan.status');
    Route::post('pesanan/{pesanan}/bayar', [AdminPesananController::class, 'bayar'])->name('pesanan.bayar');
    Route::get('pesanan/{pesanan}/nota', [AdminPesananController::class, 'nota'])->name('pesanan.nota');

    Route::get('pembayaran', [AdminPesananController::class, 'pembayaran'])->name('pembayaran');
    Route::get('laporan', [LaporanController::class, 'index'])->name('laporan');
});

require __DIR__.'/auth.php';