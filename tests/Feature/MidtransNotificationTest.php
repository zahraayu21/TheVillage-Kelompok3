<?php

namespace Tests\Feature;

use App\Models\DetailPesanan;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\Tiket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MidtransNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_valid_server_key_signature_settles_order_and_issues_tickets_once(): void
    {
        $serverKey = 'sandbox-server-key-for-test';

        config([
            'services.midtrans.server_key' => $serverKey,
            'services.midtrans.signature_secret_key' => 'different-test-key',
        ]);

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
            'kode_transaksi' => 'TV-20260101120000-ABC123',
            'nama_pemesan' => 'Pengunjung',
            'email_pemesan' => 'pengunjung@example.test',
            'no_hp_pemesan' => '081234567890',
            'alamat_pemesan' => 'Purwokerto',
            'tanggal_kunjungan' => '2026-01-10',
            'total_pembayaran' => 50000,
            'status_pesanan' => 'menunggu_pembayaran',
        ]);

        $detail = DetailPesanan::create([
            'pesanan_id' => $pesanan->pesanan_id,
            'tiket_id' => $ticket->tiket_id,
            'jumlah_tiket' => 2,
            'harga_satuan' => 25000,
            'subtotal' => 50000,
        ]);

        Pembayaran::create([
            'pesanan_id' => $pesanan->pesanan_id,
            'metode_pembayaran' => 'qris',
            'jumlah_bayar' => 50000,
            'status_pembayaran' => 'menunggu_pembayaran',
        ]);

        $notification = [
            'order_id' => $pesanan->kode_transaksi,
            'status_code' => '200',
            'gross_amount' => '50000.00',
            'transaction_status' => 'settlement',
            'fraud_status' => 'accept',
            'payment_type' => 'qris',
        ];
        $notification['signature_key'] = hash(
            'sha512',
            $notification['order_id'] .
                $notification['status_code'] .
                $notification['gross_amount'] .
                $serverKey
        );

        $this->postJson(route('midtrans.notification'), $notification)
            ->assertOk();

        $this->assertDatabaseHas('pesanan', [
            'pesanan_id' => $pesanan->pesanan_id,
            'status_pesanan' => 'pembayaran_berhasil',
        ]);
        $this->assertDatabaseHas('pembayaran', [
            'pesanan_id' => $pesanan->pesanan_id,
            'status_pembayaran' => 'pembayaran_berhasil',
        ]);
        $this->assertSame(2, $detail->eTikets()->count());

        $this->postJson(route('midtrans.notification'), $notification)
            ->assertOk();

        $this->assertSame(2, $detail->eTikets()->count());
    }

    public function test_midtrans_return_sends_unpaid_order_to_ticket_listing(): void
    {
        $user = User::factory()->create();
        $pesanan = $this->createOrderForReturn($user, 'menunggu_pembayaran');
        Pembayaran::create([
            'pesanan_id' => $pesanan->pesanan_id,
            'metode_pembayaran' => 'qris',
            'jumlah_bayar' => 50000,
            'status_pembayaran' => 'menunggu_pembayaran',
        ]);

        $this->actingAs($user)
            ->get(route('pesanan.berhasil', $pesanan->pesanan_id))
            ->assertRedirect(route('tiket.index'));
    }

    public function test_midtrans_return_sends_paid_order_to_e_tickets(): void
    {
        $user = User::factory()->create();
        $pesanan = $this->createOrderForReturn($user, 'pembayaran_berhasil');
        Pembayaran::create([
            'pesanan_id' => $pesanan->pesanan_id,
            'metode_pembayaran' => 'qris',
            'jumlah_bayar' => 50000,
            'status_pembayaran' => 'pembayaran_berhasil',
        ]);

        $this->actingAs($user)
            ->get(route('pesanan.berhasil', $pesanan->pesanan_id))
            ->assertRedirect(route('pesanan.e-tiket', $pesanan->pesanan_id));
    }

    private function createOrderForReturn(User $user, string $status): Pesanan
    {
        return Pesanan::create([
            'user_id' => $user->user_id,
            'kode_transaksi' => 'TV-' . uniqid(),
            'nama_pemesan' => 'Pengunjung',
            'email_pemesan' => 'pengunjung@example.test',
            'no_hp_pemesan' => '081234567890',
            'alamat_pemesan' => 'Purwokerto',
            'tanggal_kunjungan' => '2026-12-30',
            'total_pembayaran' => 50000,
            'status_pesanan' => $status,
        ]);
    }
}
