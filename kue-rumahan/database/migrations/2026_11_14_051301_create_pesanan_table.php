<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pesanan', function (Blueprint $t) {
            $t->id();
            $t->string('kode_pesanan')->unique();
            $t->foreignId('user_id')->constrained('users');
            $t->string('nama_pemesan');
            $t->string('no_hp', 20);
            $t->text('alamat')->nullable();
            $t->date('tanggal_ambil');
            $t->enum('metode_ambil', ['ambil', 'antar']);
            $t->unsignedInteger('total_harga');
            $t->string('status')->default('baru');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};