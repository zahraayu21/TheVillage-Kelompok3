<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        $faqs = [
            [
                'kategori' => 'Tiket',
                'pertanyaan' => 'Bagaimana cara membeli tiket masuk The Village secara online?',
                'jawaban' => 'Pilih menu Tiket, tentukan jenis tiket dan tanggal kunjungan, lalu selesaikan proses pemesanan dan pembayaran.',
                'urutan' => 1,
            ],
            [
                'kategori' => 'Jam Operasional',
                'pertanyaan' => 'Kapan jam operasional The Village dibuka untuk pengunjung?',
                'jawaban' => 'Jam operasional mengikuti jadwal hari kerja dan akhir pekan yang tercantum pada informasi resmi wisata.',
                'urutan' => 2,
            ],
            [
                'kategori' => 'Lokasi',
                'pertanyaan' => 'Di mana lokasi The Village berada?',
                'jawaban' => 'The Village berlokasi di kawasan Purwokerto dan dapat diakses menggunakan kendaraan pribadi maupun rombongan.',
                'urutan' => 3,
            ],
            [
                'kategori' => 'Kunjungan',
                'pertanyaan' => 'Apakah tersedia paket kunjungan rombongan sekolah atau outing class?',
                'jawaban' => 'Ya, tersedia pilihan Tiket Outing Class serta area edukasi dan rekreasi yang mendukung kegiatan rombongan.',
                'urutan' => 4,
            ],
            [
                'kategori' => 'Informasi Umum',
                'pertanyaan' => 'Bagaimana jika salah satu area wisata sedang tutup sementara?',
                'jawaban' => 'Status ketersediaan area wisata diperbarui secara berkala oleh pengelola pada halaman Area Wisata.',
                'urutan' => 5,
            ],
        ];

        foreach ($faqs as $faq) {
            Faq::updateOrCreate(
                ['pertanyaan' => $faq['pertanyaan']],
                $faq
            );
        }
    }
}