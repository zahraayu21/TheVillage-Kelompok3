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
        'tanggal_kunjungan',
        'total_pembayaran',
        'status_pesanan',
    ];

    protected $casts = [
        'tanggal_kunjungan' => 'date',
        'total_pembayaran' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function details()
    {
        return $this->hasMany(DetailPesanan::class, 'pesanan_id', 'pesanan_id');
    }

    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class, 'pesanan_id', 'pesanan_id');
    }

    public function eTikets()
    {
        return $this->hasMany(ETiket::class, 'pesanan_id', 'pesanan_id');
    }
}