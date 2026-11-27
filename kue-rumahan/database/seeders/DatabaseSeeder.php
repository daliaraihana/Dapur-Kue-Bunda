<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create(['name' => 'Admin Kue', 'email' => 'admin@kue.test', 'password' => 'password', 'role' => 'admin']);
        User::create(['name' => 'Pelanggan Contoh', 'email' => 'pelanggan@kue.test', 'password' => 'password', 'role' => 'pelanggan']);

        $kering = Kategori::create(['nama_kategori' => 'Kue Kering']);
        $basah = Kategori::create(['nama_kategori' => 'Kue Basah']);
        $ultah = Kategori::create(['nama_kategori' => 'Kue Ulang Tahun']);

        Produk::create(['kategori_id' => $kering->id, 'nama_produk' => 'Nastar Keju', 'deskripsi' => 'Toples 500 gram', 'harga' => 85000]);
        Produk::create(['kategori_id' => $kering->id, 'nama_produk' => 'Kastengel', 'deskripsi' => 'Toples 500 gram', 'harga' => 95000]);
        Produk::create(['kategori_id' => $basah->id, 'nama_produk' => 'Brownies Kukus', 'deskripsi' => 'Loyang 20 cm', 'harga' => 45000]);
        Produk::create(['kategori_id' => $basah->id, 'nama_produk' => 'Bolu Pandan', 'deskripsi' => 'Ukuran sedang', 'harga' => 35000]);
        Produk::create(['kategori_id' => $ultah->id, 'nama_produk' => 'Kue Ulang Tahun Coklat', 'deskripsi' => 'Diameter 20 cm', 'harga' => 175000]);
        Produk::create(['kategori_id' => $ultah->id, 'nama_produk' => 'Kue Ulang Tahun Red Velvet', 'deskripsi' => 'Diameter 20 cm', 'harga' => 195000, 'stok_status' => 'habis']);
    }
}