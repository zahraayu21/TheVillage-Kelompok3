<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'pesanan_id',
    'metode_pembayaran',
    'jumlah_bayar',
    'status_pembayaran',
    'waktu_bayar',
    'snap_token',
    'snap_redirect_url',
])]
class Pembayaran extends Model
{
    public $timestamps = false;

    protected $table = 'pembayaran';

    protected $primaryKey = 'pembayaran_id';

    /**
     * Get the order for this payment.
     *
     * @return BelongsTo<Pesanan, $this>
     */
    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(
            Pesanan::class,
            'pesanan_id',
            'pesanan_id'
        );
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'jumlah_bayar' => 'decimal:2',
            'waktu_bayar' => 'datetime',
        ];
    }
}
