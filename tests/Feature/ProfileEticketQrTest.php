<?php

namespace Tests\Feature;

use App\Models\DetailPesanan;
use App\Models\ETiket;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\Tiket;
use App\Models\User;
use App\Services\ETiketQrCode;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileEticketQrTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_renders_the_same_qr_svg_generator_used_by_the_pdf(): void
    {
        $user = User::factory()->create();
        $ticket = Tiket::create([
            'nama_tiket' => 'Tiket Reguler',
            'deskripsi_singkat' => 'Tiket masuk',
            'harga' => 25000,
            'fasilitas_termasuk' => 'Akses area wisata',
            'gambar_url' => 'tiket.jpg',
            'is_active' => true,
        ]);
        $pesanan = Pesanan::create([
            'user_id' => $user->user_id,
            'kode_transaksi' => 'TV-20261222120000-PROFILE',
            'nama_pemesan' => 'Pengunjung',
            'email_pemesan' => 'pengunjung@example.test',
            'no_hp_pemesan' => '081234567890',
            'alamat_pemesan' => 'Purwokerto',
            'tanggal_kunjungan' => now()->addDay()->toDateString(),
            'total_pembayaran' => 25000,
            'status_pesanan' => 'pembayaran_berhasil',
        ]);
        $detail = DetailPesanan::create([
            'pesanan_id' => $pesanan->pesanan_id,
            'tiket_id' => $ticket->tiket_id,
            'jumlah_tiket' => 1,
            'harga_satuan' => 25000,
            'subtotal' => 25000,
        ]);

        Pembayaran::create([
            'pesanan_id' => $pesanan->pesanan_id,
            'metode_pembayaran' => 'qris',
            'jumlah_bayar' => 25000,
            'status_pembayaran' => 'pembayaran_berhasil',
        ]);

        $token = 'profile-eticket-qr-token';
        ETiket::create([
            'kode_tiket' => 'TV-20261222120000-QR',
            'detail_id' => $detail->detail_id,
            'nama_pemilik' => 'Pengunjung',
            'qr_code_token' => $token,
            'tanggal_berlaku' => now()->addDay()->toDateString(),
            'status_tiket' => 'belum_digunakan',
        ]);

        $expectedSvg = (new ETiketQrCode())->render($token);

        $response = $this->actingAs($user)
            ->get(route('profile.index'))
            ->assertOk();

        $this->assertStringContainsString(
            $expectedSvg,
            $response->getContent()
        );
    }
}
