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
        'fasilitas_termasuk',
        'gambar_url',
        'is_active',
    ];

    protected $casts = [
        'harga' => 'decimal:2',
        'is_active' => 'boolean',
    ];
}