<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DetailPesanan;
use App\Models\ETiket;
use App\Models\Tiket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ValidasiTiketController extends Controller
{
    public function index(Request $request)
    {
        $query = ETiket::with(['detailPesanan.pesanan', 'detailPesanan.tiket']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('kode_tiket', 'like', "%{$search}%")
                  ->orWhere('nama_pemilik', 'like', "%{$search}%");
            });
        }

        if ($request->filled('jenis')) {
            $jenis = $request->jenis;
            $query->whereHas('detailPesanan', function ($q) use ($jenis) {
                $q->where('tiket_id', $jenis);
            });
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal_berlaku', $request->tanggal);
        }

        if ($request->filled('status')) {
            $query->where('status_tiket', $request->status);
        }

        $tickets = $query->orderByDesc('eticket_id')->get();
        $jenisTikets = Tiket::orderBy('nama_tiket')->get();

        return view('admin.validasi-index', compact('tickets', 'jenisTikets'));
    }

    public function generateDummy()
    {
        $detail = DetailPesanan::first();

        if (!$detail) {
            return back()->with('error', 'Belum ada data detail_pesanan untuk menerbitkan E-Tiket.');
        }

        $randomNum = str_pad(rand(1, 99999), 5, '0', STR_PAD_LEFT);
        $kodeTiket = 'TKT-' . date('Ymd') . '-' . $randomNum . '-01';

        ETiket::create([
            'detail_id' => $detail->detail_id,
            'kode_tiket' => $kodeTiket,
            'qr_code_token' => (string) Str::uuid(),
            'nama_pemilik' => 'Pengunjung Baru ' . rand(10, 99),
            'tanggal_berlaku' => now()->toDateString(),
            'status_tiket' => 'belum_digunakan',
        ]);

        return back()->with('success', "E-Tiket baru ({$kodeTiket}) berhasil diterbitkan.");
    }

    public function konfirmasiMasuk($eticket_id)
    {
        $ticket = ETiket::findOrFail($eticket_id);

        if ($ticket->status_tiket !== 'belum_digunakan') {
            return back()->with('error', 'Tiket sudah digunakan atau kedaluwarsa dan tidak dapat divalidasi ulang.');
        }

        $ticket->update([
            'status_tiket' => 'sudah_digunakan',
            'waktu_digunakan' => now(),
            'validated_by' => Auth::guard('admin')->id(),
        ]);

        return redirect()->route('admin.validasi.index')
            ->with('success', "Tiket {$ticket->kode_tiket} berhasil divalidasi untuk masuk.");
    }
}