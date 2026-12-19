<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $table = 'pesanan';

    protected $primaryKey = 'pesanan_id';

    protected $fillable = [
        'user_id',
        'kode_transaksi',
        'nama_pemesan',
        'email_pemesan',
        'no_hp_pemesan',
        'alamat_pemesan',
        'tanggal_kunjungan',
        'total_pembayaran',
        'status_pesanan',
    ];

    protected $casts = [
        'tanggal_kunjungan' => 'date',
        'total_pembayaran' => 'integer',
    ];

    // Relasi ke tabel user
    public function user()
    {
        return $this->belongsTo(
            User::class,
            'user_id',
            'user_id'
        );
    }

    // Relasi ke detail pesanan
    public function detailPesanans()
    {
        return $this->hasMany(
            DetailPesanan::class,
            'pesanan_id',
            'pesanan_id'
        );
    }

    // Relasi ke pembayaran
    public function pembayaran()
    {
        return $this->hasOne(
            Pembayaran::class,
            'pesanan_id',
            'pesanan_id'
        );
    }

    // Relasi ke e-tiket
    public function eTikets()
    {
        return $this->hasMany(
            ETiket::class,
            'pesanan_id',
            'pesanan_id'
        );
    }
}
