<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

#[Fillable(['nama_admin', 'email', 'password', 'jabatan'])]
#[Hidden(['password'])]
class Admin extends Authenticatable
{
    protected $table = 'admins';

    protected $primaryKey = 'admin_id';

    /**
     * Get e-tickets validated by this admin.
     *
     * @return HasMany<ETiket, $this>
     */
    public function eTikets(): HasMany
    {
        return $this->hasMany(ETiket::class, 'validated_by', 'admin_id');
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'last_login' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
