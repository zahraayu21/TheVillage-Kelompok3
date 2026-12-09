<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'nama_destinasi',
    'alamat',
    'jam_operasional_weekday',
    'jam_operasional_weekend',
    'no_whatsapp',
    'email',
])]
class InformasiWisata extends Model
{
    public $timestamps = false;

    protected $table = 'informasi_wisata';

    protected $primaryKey = 'info_id';
}
