<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['pesanan_id', 'tiket_id', 'jumlah_tiket', 'harga_satuan', 'subtotal'])]
class DetailPesanan extends Model
{
    public $timestamps = false;

    protected $table = 'detail_pesanan';

    protected $primaryKey = 'detail_id';

    /**
     * Get the order that owns this detail.
     *
     * @return BelongsTo<Pesanan, $this>
     */
    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(Pesanan::class, 'pesanan_id', 'pesanan_id');
    }

    /**
     * Get the ticket type for this detail.
     *
     * @return BelongsTo<Tiket, $this>
     */
    public function tiket(): BelongsTo
    {
        return $this->belongsTo(Tiket::class, 'tiket_id', 'tiket_id');
    }

    /**
     * Get the individual e-tickets issued for this detail.
     *
     * @return HasMany<ETiket, $this>
     */
    public function eTikets(): HasMany
    {
        return $this->hasMany(ETiket::class, 'detail_id', 'detail_id');
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'jumlah_tiket' => 'integer',
            'harga_satuan' => 'decimal:2',
            'subtotal' => 'decimal:2',
        ];
    }
}
