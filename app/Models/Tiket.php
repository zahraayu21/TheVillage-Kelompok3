<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nama_tiket', 'deskripsi_singkat', 'harga', 'fasilitas_termasuk', 'gambar_url', 'is_active'])]
class Tiket extends Model
{
    public $timestamps = false;

    protected $table = 'tiket';

    protected $primaryKey = 'tiket_id';

    /**
     * Get order details that use this ticket type.
     *
     * @return HasMany<DetailPesanan, $this>
     */
    public function detailPesanans(): HasMany
    {
        return $this->hasMany(DetailPesanan::class, 'tiket_id', 'tiket_id');
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }
}
