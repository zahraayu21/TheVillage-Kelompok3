<?php

namespace Database\Seeders;

use App\Models\Tiket;
use Illuminate\Database\Seeder;

class JenisTiketSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'nama_tiket' => 'Tiket Reguler',
                'deskripsi_singkat' => 'Akses masuk kawasan wisata The Village dan area terbuka keluarga.',
                'harga' => 25000.00,
                'fasilitas_termasuk' => "Akses kawasan utama\nSpot foto tematik\nArea taman keluarga",
                'gambar_url' => 'tiket/reguler.jpg',
                'is_active' => true,
            ],
            [
                'nama_tiket' => 'Tiket Terusan',
                'deskripsi_singkat' => 'Paket hemat masuk kawasan plus wahana pilihan area wisata.',
                'harga' => 88000.00,
                'fasilitas_termasuk' => "Akses kawasan utama\nWahana pilihan area wisata\nVoucher aktivitas tertentu",
                'gambar_url' => 'tiket/terusan.jpg',
                'is_active' => true,
            ],
            [
                'nama_tiket' => 'Tiket Outing Class',
                'deskripsi_singkat' => 'Paket kunjungan edukatif rombongan sekolah atau komunitas.',
                'harga' => 40000.00,
                'fasilitas_termasuk' => "Pendampingan edukasi\nSesi aktivitas tematik\nArea kegiatan rombongan",
                'gambar_url' => 'tiket/outing-class.jpg',
                'is_active' => true,
            ],
        ];

        foreach ($items as $item) {
            Tiket::updateOrCreate(
                ['nama_tiket' => $item['nama_tiket']],
                $item
            );
        }
    }
}