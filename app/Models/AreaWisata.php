<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['nama_area', 'kategori', 'deskripsi_singkat', 'status_operasional'])]
class AreaWisata extends Model
{
    public $timestamps = false;

    protected $table = 'area_wisata';

    protected $primaryKey = 'area_id';
}
