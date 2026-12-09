<?php

namespace Database\Seeders;

use App\Models\Tiket;
use Illuminate\Database\Seeder;

class TiketSeeder extends Seeder
{
    public function run(): void
    {
        $tickets = [
            [
                'nama_tiket' => 'Reguler',
                'deskripsi_singkat' => 'Tiket masuk reguler untuk satu pengunjung.',
                'harga' => 25000,
                'fasilitas_termasuk' => 'Akses masuk area wisata.',
                'gambar_url' => 'reguler.jpg',
                'is_active' => true,
            ],
            [
                'nama_tiket' => 'Terusan',
                'deskripsi_singkat' => 'Tiket masuk dengan akses ke area pilihan.',
                'harga' => 88000,
                'fasilitas_termasuk' => 'Akses masuk dan wahana pilihan.',
                'gambar_url' => 'terusan.jpg',
                'is_active' => true,
            ],
            [
                'nama_tiket' => 'Outing Class',
                'deskripsi_singkat' => 'Paket kunjungan edukasi untuk rombongan sekolah.',
                'harga' => 40000,
                'fasilitas_termasuk' => 'Akses masuk dan kegiatan edukasi kelompok.',
                'gambar_url' => 'outing-class.jpg',
                'is_active' => true,
            ],
        ];

        foreach ($tickets as $ticket) {
            Tiket::query()->updateOrCreate(
                ['nama_tiket' => $ticket['nama_tiket']],
                $ticket,
            );
        }
    }
}