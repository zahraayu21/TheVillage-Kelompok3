<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AreaWisata extends Model
{
    protected $table = 'area_wisata';
    protected $primaryKey = 'area_id';
    public $timestamps = false;

    protected $fillable = [
        'nama_area',
        'kategori',
        'deskripsi_singkat',
        'status_operasional',
    ];
}