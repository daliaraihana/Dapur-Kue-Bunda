<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $table = 'pesanan';
    protected $guarded = [];
    protected $casts = ['tanggal_ambil' => 'date'];

    public const STATUS = [
        'baru'         => 'Baru',
        'dikonfirmasi' => 'Dikonfirmasi',
        'diproses'     => 'Diproses',
        'siap'         => 'Siap Diambil/Dikirim',
        'selesai'      => 'Selesai',
        'dibatalkan'   => 'Dibatalkan',
    ];

    private const WARNA = [
        'baru' => 'primary', 'dikonfirmasi' => 'info', 'diproses' => 'warning',
        'siap' => 'success', 'selesai' => 'secondary', 'dibatalkan' => 'danger',
    ];

    public function getLabelStatusAttribute(): string
    {
        return self::STATUS[$this->status] ?? $this->status;
    }

    public function getWarnaStatusAttribute(): string
    {
        return self::WARNA[$this->status] ?? 'dark';
    }

    public function getTotalBayarAttribute(): int
    {
        return (int) $this->pembayaran->sum('jumlah_bayar');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function detail()
    {
        return $this->hasMany(DetailPesanan::class);
    }

    public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class);
    }
}