<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ETiket;
use App\Models\Pesanan;
use App\Models\Tiket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function dashboard()
    {
        $paidStatuses = ['berhasil', 'paid', 'settlement', 'SUCCESS'];

        $pembayaranBerhasil = Pesanan::whereIn('status_pembayaran', $paidStatuses)->count();
        $totalBooking = Pesanan::count();
        $tiketHariIni = ETiket::whereDate('tanggal_berlaku', now()->toDateString())->count();

        return view('admin.dashboard', compact('pembayaranBerhasil', 'totalBooking', 'tiketHariIni'));
    }

    public function pesananIndex(Request $request)
    {
        $query = Pesanan::with(['user', 'details.tiket']);

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where('kode_transaksi', 'like', "%{$s}%");
        }

        if ($request->filled('status')) {
            if ($request->status === 'berhasil') {
                $query->whereIn('status_pembayaran', ['berhasil', 'paid', 'settlement', 'SUCCESS']);
            } else {
                $query->whereNotIn('status_pembayaran', ['berhasil', 'paid', 'settlement', 'SUCCESS']);
            }
        }

        if ($request->filled('kunjungan')) {
            $query->whereDate('tanggal_kunjungan', $request->kunjungan);
        }

        $pesanans = $query->orderByDesc('pesanan_id')->get();
        $jenisTikets = Tiket::all();

        return view('admin.pesanan-index', compact('pesanans', 'jenisTikets'));
    }

    public function pesananShow($pesanan_id)
    {
        $pesanan = Pesanan::with(['user', 'details.tiket'])->findOrFail($pesanan_id);
        return view('admin.pesanan-show', compact('pesanan'));
    }

    public function laporanIndex(Request $request)
    {
        $paidStatuses = ['berhasil', 'paid', 'settlement', 'SUCCESS'];

        $pendapatanTerverifikasi = Pesanan::whereIn('status_pembayaran', $paidStatuses)->sum('total_bayar');
        $transaksiSuccess = Pesanan::whereIn('status_pembayaran', $paidStatuses)->count();
        $tiketTerjual = ETiket::count();

        $rekapJenis = DB::table('detail_pesanan')
            ->join('tiket', 'detail_pesanan.tiket_id', '=', 'tiket.tiket_id')
            ->join('pesanan', 'detail_pesanan.pesanan_id', '=', 'pesanan.pesanan_id')
            ->whereIn('pesanan.status_pembayaran', $paidStatuses)
            ->select(
                'tiket.nama_tiket',
                DB::raw('SUM(detail_pesanan.jumlah) as total_terjual'),
                DB::raw('SUM(detail_pesanan.subtotal) as total_pendapatan')
            )
            ->groupBy('tiket.tiket_id', 'tiket.nama_tiket')
            ->get();

        return view('admin.laporan-index', compact(
            'pendapatanTerverifikasi',
            'transaksiSuccess',
            'tiketTerjual',
            'rekapJenis'
        ));
    }

    public function laporanExport()
    {
        $rows = Pesanan::whereIn('status_pembayaran', ['berhasil', 'paid', 'settlement', 'SUCCESS'])->get();
        $csv = "Kode Transaksi,Tanggal Kunjungan,Total Bayar,Status\n";
        foreach ($rows as $r) {
            $csv .= "{$r->kode_transaksi},{$r->tanggal_kunjungan},{$r->total_bayar},{$r->status_pembayaran}\n";
        }

        return response($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="laporan-the-village.csv"',
        ]);
    }
}