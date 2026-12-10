<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    protected $table = 'faq';
    protected $primaryKey = 'faq_id';
    public $timestamps = false;

    protected $fillable = [
        'kategori',
        'pertanyaan',
        'jawaban',
        'urutan',
    ];

    protected $casts = [
        'urutan' => 'integer',
    ];
}