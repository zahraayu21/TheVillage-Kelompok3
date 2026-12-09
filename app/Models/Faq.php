<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['kategori', 'pertanyaan', 'jawaban', 'urutan'])]
class Faq extends Model
{
    public $timestamps = false;

    protected $table = 'faq';

    protected $primaryKey = 'faq_id';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'urutan' => 'integer',
        ];
    }
}
