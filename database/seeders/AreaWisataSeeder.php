<?php

namespace Database\Seeders;

use App\Models\AreaWisata;
use Illuminate\Database\Seeder;

class AreaWisataSeeder extends Seeder
{
    public function run(): void
    {
        $areas = [
            [
                'nama_area' => 'Area Bermain',
                'kategori' => 'Rekreasi',
                'deskripsi_singkat' => 'Ruang aktivitas luar ruangan untuk bersantai dan bermain bersama keluarga.',
                'status_operasional' => 'tersedia',
            ],
            [
                'nama_area' => 'Kereta Wisata',
                'kategori' => 'Rekreasi',
                'deskripsi_singkat' => 'Pengalaman berkeliling area wisata dengan kereta tematik yang seru.',
                'status_operasional' => 'tersedia',
            ],
            [
                'nama_area' => 'Perahu Keluarga',
                'kategori' => 'Aktivitas',
                'deskripsi_singkat' => 'Menyusuri wahana air dengan suasana santai bersama keluarga.',
                'status_operasional' => 'tersedia',
            ],
            [
                'nama_area' => 'Aktivitas Edukasi',
                'kategori' => 'Edukasi',
                'deskripsi_singkat' => 'Kegiatan belajar interaktif dan kreatif untuk anak maupun rombongan.',
                'status_operasional' => 'tersedia',
            ],
        ];

        foreach ($areas as $area) {
            AreaWisata::updateOrCreate(
                ['nama_area' => $area['nama_area']],
                $area
            );
        }
    }
}