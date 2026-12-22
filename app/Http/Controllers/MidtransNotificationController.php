<?php

namespace App\Http\Controllers;

use App\Models\ETiket;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class MidtransNotificationController extends Controller
{
    public function handle(Request $request): JsonResponse
    {
        $notification = $request->all();

        Log::info('MIDTRANS WEBHOOK MASUK', [
            'payload' => $notification,
        ]);

        $orderId = $notification['order_id'] ?? null;
        $statusCode = $notification['status_code'] ?? null;
        $grossAmount = $notification['gross_amount'] ?? null;
        $signatureKey = $notification['signature_key'] ?? null;

        // Validasi kelengkapan notifikasi.
        if (
            $orderId === null || $orderId === '' ||
            $statusCode === null || $statusCode === '' ||
            $grossAmount === null || $grossAmount === '' ||
            $signatureKey === null || $signatureKey === ''
        ) {
            Log::warning('MIDTRANS DATA TIDAK LENGKAP', [
                'order_id' => $orderId,
                'status_code' => $statusCode,
                'gross_amount' => $grossAmount,
                'has_signature' => !empty($signatureKey),
            ]);

            return response()->json([
                'message' => 'Data notifikasi tidak lengkap.',
            ], 400);
        }

        // Ambil Signature Secret Key.
        $signatureSecretKey = config(
            'services.midtrans.signature_secret_key'
        );

        if (!$signatureSecretKey) {
            Log::error('MIDTRANS SIGNATURE SECRET KEY KOSONG');

            return response()->json([
                'message' => 'Konfigurasi Signature Secret Key tidak ditemukan.',
            ], 500);
        }

        // Verifikasi signature dari Midtrans.
        $expectedSignature = hash(
            'sha512',
            $orderId . $statusCode . $grossAmount . $signatureSecretKey
        );

        if (!hash_equals($expectedSignature, (string) $signatureKey)) {
            Log::warning('MIDTRANS SIGNATURE INVALID', [
                'expected' => $expectedSignature,
                'received' => $signatureKey,
                'order_id' => $orderId,
                'gross_amount' => $grossAmount,
                'status_code' => $statusCode,
            ]);

            return response()->json([
                'message' => 'Signature tidak valid.',
            ], 401);
        }

        // Cari pesanan berdasarkan kode transaksi.
        $pesanan = Pesanan::where(
            'kode_transaksi',
            $orderId
        )->first();

        if (!$pesanan) {
            Log::warning('MIDTRANS PESANAN TIDAK DITEMUKAN', [
                'order_id' => $orderId,
            ]);

            return response()->json([
                'message' => 'Pesanan tidak ditemukan.',
            ], 404);
        }

        // Cocokkan nominal pembayaran dengan total pesanan.
        $notificationAmount = $this->amountToCents($grossAmount);

        $orderAmount = $this->amountToCents(
            $pesanan->total_pembayaran
        );

        if (
            $notificationAmount === null ||
            $orderAmount === null ||
            $notificationAmount !== $orderAmount
        ) {
            Log::warning('MIDTRANS NOMINAL TIDAK SESUAI', [
                'order_id' => $orderId,
                'gross_amount' => $grossAmount,
                'notification_cents' => $notificationAmount,
                'total_pembayaran' => $pesanan->total_pembayaran,
                'order_cents' => $orderAmount,
            ]);

            return response()->json([
                'message' => 'Nominal pembayaran tidak sesuai.',
            ], 422);
        }

        $transactionStatus = $notification['transaction_status'] ?? null;
        $fraudStatus = $notification['fraud_status'] ?? null;
        $paymentType = $notification['payment_type'] ?? null;

        // Proses notifikasi dalam database transaction.
        $result = DB::transaction(function () use (
            $orderId,
            $notification,
            $transactionStatus,
            $fraudStatus,
            $paymentType,
            $orderAmount
        ) {
            // Kunci pesanan agar notifikasi bersamaan tidak bentrok.
            $pesanan = Pesanan::where(
                'kode_transaksi',
                $orderId
            )->lockForUpdate()->first();

            if (!$pesanan) {
                return 'not_found';
            }

            $pembayaran = Pembayaran::where(
                'pesanan_id',
                $pesanan->pesanan_id
            )->lockForUpdate()->first();

            if (!$pembayaran) {
                return 'payment_not_found';
            }

            // Cocokkan nominal pada tabel pembayaran.
            $paymentAmount = $this->amountToCents(
                $pembayaran->jumlah_bayar
            );

            if (
                $paymentAmount === null ||
                $paymentAmount !== $orderAmount
            ) {
                Log::warning('MIDTRANS NOMINAL PEMBAYARAN TIDAK SESUAI', [
                    'order_id' => $orderId,
                    'jumlah_bayar' => $pembayaran->jumlah_bayar,
                    'payment_cents' => $paymentAmount,
                    'order_cents' => $orderAmount,
                ]);

                return 'amount_mismatch';
            }

            // Jika sudah berhasil, pastikan e-tiket tersedia.
            if (
                $pesanan->status_pesanan === 'pembayaran_berhasil' &&
                $pembayaran->status_pembayaran === 'pembayaran_berhasil'
            ) {
                $this->buatETiket($pesanan);

                return 'already_paid';
            }

            // Simpan jenis pembayaran dari Midtrans.
            if ($paymentType) {
                $pembayaran->metode_pembayaran = $paymentType;
            }

            $statusCode = (string) (
                $notification['status_code'] ?? ''
            );

            // Periksa status transaksi.
            $isSuccessful =
                (
                    $transactionStatus === 'settlement' &&
                    $statusCode === '200'
                ) ||
                (
                    $transactionStatus === 'capture' &&
                    $statusCode === '200' &&
                    $fraudStatus === 'accept'
                );

            if ($isSuccessful) {
                // Perbarui status pembayaran dan pesanan.
                $pembayaran->status_pembayaran = 'pembayaran_berhasil';
                $pembayaran->waktu_bayar = now();

                $pesanan->status_pesanan = 'pembayaran_berhasil';

                $pembayaran->save();
                $pesanan->save();

                // Buat e-tiket otomatis sesuai jumlah pembelian.
                $this->buatETiket($pesanan);

            } elseif ($transactionStatus === 'pending') {
                $pembayaran->status_pembayaran = 'menunggu_pembayaran';
                $pembayaran->save();

            } elseif (in_array(
                $transactionStatus,
                ['deny', 'cancel', 'expire'],
                true
            )) {
                $pembayaran->status_pembayaran = 'gagal';
                $pesanan->status_pesanan = 'dibatalkan';

                $pembayaran->save();
                $pesanan->save();

            } else {
                Log::info('MIDTRANS STATUS DIABAIKAN', [
                    'order_id' => $orderId,
                    'transaction_status' => $transactionStatus,
                    'status_code' => $statusCode,
                    'fraud_status' => $fraudStatus,
                ]);

                return 'ignored';
            }

            return 'processed';
        });

        Log::info('MIDTRANS HASIL PROSES', [
            'order_id' => $orderId,
            'result' => $result,
            'transaction_status' => $transactionStatus,
            'status_code' => $statusCode,
        ]);

        // Respons berdasarkan hasil pemrosesan.
        if ($result === 'not_found') {
            return response()->json([
                'message' => 'Pesanan tidak ditemukan.',
            ], 404);
        }

        if ($result === 'payment_not_found') {
            return response()->json([
                'message' => 'Data pembayaran tidak ditemukan.',
            ], 404);
        }

        if ($result === 'amount_mismatch') {
            return response()->json([
                'message' => 'Nominal pembayaran tidak sesuai.',
            ], 422);
        }

        if ($result === 'ignored') {
            return response()->json([
                'message' => 'Status transaksi belum diproses.',
            ], 200);
        }

        return response()->json([
            'message' => 'Notifikasi berhasil diproses.',
            'status' => $result,
        ], 200);
    }

    /**
     * Membuat e-tiket otomatis berdasarkan jumlah tiket yang dibeli.
     */
    private function buatETiket(Pesanan $pesanan): void
    {
        $detailPesanans = $pesanan->detailPesanans()
            ->lockForUpdate()
            ->get();

        foreach ($detailPesanans as $detail) {
            // Hitung e-tiket yang sudah dibuat.
            $jumlahSudahDibuat = $detail->eTikets()->count();

            $jumlahSeharusnya = (int) $detail->jumlah_tiket;

            // Buat hanya e-tiket yang belum tersedia.
            for (
                $i = $jumlahSudahDibuat;
                $i < $jumlahSeharusnya;
                $i++
            ) {
                $detail->eTikets()->create([
                    'kode_tiket' => 'TV-' .
                        now()->format('YmdHis') .
                        '-' .
                        Str::upper(Str::random(8)),

                    'nama_pemilik' => $pesanan->nama_pemesan,

                    'qr_code_token' => Str::random(64),

                    'tanggal_berlaku' => $pesanan->tanggal_kunjungan,

                    'status_tiket' => 'belum_digunakan',
                ]);
            }
        }
    }

    /**
     * Mengubah nominal menjadi satuan sen untuk perbandingan.
     */
    private function amountToCents(mixed $amount): ?int
    {
        $amount = (string) $amount;

        if (!preg_match('/^\d+(\.\d{1,2})?$/', $amount)) {
            return null;
        }

        $parts = explode('.', $amount, 2);

        $whole = (int) $parts[0];

        $decimal = str_pad(
            $parts[1] ?? '',
            2,
            '0'
        );

        return ($whole * 100) + (int) $decimal;
    }
}