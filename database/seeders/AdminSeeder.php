<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Admin::query()->updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'nama_admin' => 'Nama Admin',
                'password' => 'AdminUji!2026',
                'jabatan' => 'Administrator',
            ],
        );
    }
}