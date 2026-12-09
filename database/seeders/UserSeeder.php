<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'user@gmail.com'],
            [
                'nama_lengkap' => 'User Uji Coba',
                'password' => 'UserUji!2026',
                'no_telepon' => '081234567890',
                'alamat' => 'Purwokerto',
            ],
        );
    }
}