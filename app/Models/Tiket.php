<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tiket extends Model
{
    protected $table = 'tiket';
    protected $primaryKey = 'tiket_id';
    public $timestamps = false;

    protected $fillable = [
        'nama_tiket',
        'deskripsi_singkat',
        'harga',
        'stok_total',
        'fasilitas_termasuk',
        'ketentuan_tiket',
        'gambar_url',
        'is_active',
    ];

    protected $casts = [
        'harga' => 'integer',
        'stok_total' => 'integer',
        'is_active' => 'boolean',
    ];
}