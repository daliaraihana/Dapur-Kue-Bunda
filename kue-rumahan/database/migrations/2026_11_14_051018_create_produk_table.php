<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('produk', function (Blueprint $t) {
            $t->id();
            $t->foreignId('kategori_id')->constrained('kategori');
            $t->string('nama_produk');
            $t->text('deskripsi')->nullable();
            $t->unsignedInteger('harga');
            $t->string('foto')->nullable();
            $t->enum('stok_status', ['tersedia', 'habis'])->default('tersedia');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produk');
    }
};