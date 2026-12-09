<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'kode_tiket',
    'detail_id',
    'validated_by',
    'nama_pemilik',
    'qr_code_token',
    'tanggal_berlaku',
    'status_tiket',
    'waktu_digunakan',
])]
class ETiket extends Model
{
    public $timestamps = false;

    protected $table = 'e_tiket';

    protected $primaryKey = 'eticket_id';

    /**
     * Get the order detail for this e-ticket.
     *
     * @return BelongsTo<DetailPesanan, $this>
     */
    public function detailPesanan(): BelongsTo
    {
        return $this->belongsTo(DetailPesanan::class, 'detail_id', 'detail_id');
    }

    /**
     * Get the admin who validated this e-ticket.
     *
     * @return BelongsTo<Admin, $this>
     */
    public function validator(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'validated_by', 'admin_id');
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_berlaku' => 'date',
            'waktu_digunakan' => 'datetime',
        ];
    }
}
