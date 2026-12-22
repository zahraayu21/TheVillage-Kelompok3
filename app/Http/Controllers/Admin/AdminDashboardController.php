<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ETiket;
use App\Models\Pesanan;
use App\Models\Tiket;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminDashboardController extends Controller
{
    private const STATUS_LUNAS = 'pembayaran_berhasil';

    public function dashboard()
    {
        $pembayaranBerhasil = Pesanan::where('status_pesanan', self::STATUS_LUNAS)->count();
        $totalBooking = Pesanan::count();
        $tiketHariIni = ETiket::whereDate('tanggal_berlaku', now()->toDateString())->count();

        $startDate = now()->subDays(6)->toDateString();
        $endDate = now()->toDateString();

        $harianMap = DB::table('detail_pesanan')
            ->join('pesanan', 'detail_pesanan.pesanan_id', '=', 'pesanan.pesanan_id')
            ->where('pesanan.status_pesanan', self::STATUS_LUNAS)
            ->whereBetween('pesanan.created_at', ["{$startDate} 00:00:00", "{$endDate} 23:59:59"])
            ->selectRaw('DATE(pesanan.created_at) as tgl, SUM(detail_pesanan.jumlah_tiket) as total')
            ->groupBy('tgl')
            ->pluck('total', 'tgl');

        $namaHari = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
        $grafik = collect(range(6, 0))->map(function ($i) use ($namaHari, $harianMap) {
            $tgl = now()->subDays($i);

            return [
                'label' => $namaHari[$tgl->dayOfWeek],
                'total' => (int) ($harianMap[$tgl->toDateString()] ?? 0),
            ];
        });

        return view('admin.dashboard', compact('pembayaranBerhasil', 'totalBooking', 'tiketHariIni', 'grafik'));
    }

    public function pesananIndex(Request $request)
    {
        $relations = [];
        if (method_exists(Pesanan::class, 'user')) {
            $relations[] = 'user';
        }
        if (method_exists(Pesanan::class, 'detailPesanans')) {
            $relations[] = 'detailPesanans.tiket';
        } elseif (method_exists(Pesanan::class, 'details')) {
            $relations[] = 'details.tiket';
        }
        if (method_exists(Pesanan::class, 'pembayaran')) {
            $relations[] = 'pembayaran';
        }

        $query = Pesanan::query();
        if (! empty($relations)) {
            $query->with($relations);
        }

        if ($request->filled('search')) {
            $s = addcslashes($request->string('search')->toString(), '%_\\');
            $query->where(function ($q) use ($s) {
                $q->where('kode_transaksi', 'like', "%{$s}%");

                foreach (['nama_pemesan', 'email_pemesan', 'no_hp_pemesan'] as $col) {
                    if (Schema::hasColumn('pesanan', $col)) {
                        $q->orWhere($col, 'like', "%{$s}%");
                    }
                }

                if (method_exists(Pesanan::class, 'user')) {
                    $q->orWhereHas('user', function ($u) use ($s) {
                        $u->where(function ($uq) use ($s) {
                            $hasAny = false;
                            foreach (['nama_lengkap', 'name', 'nama', 'email', 'no_telepon', 'no_hp'] as $col) {
                                if (Schema::hasColumn('users', $col)) {
                                    $uq->{$hasAny ? 'orWhere' : 'where'}($col, 'like', "%{$s}%");
                                    $hasAny = true;
                                }
                            }
                        });
                    });
                }
            });
        }

        if ($request->filled('status')) {
            if ($request->status === 'berhasil') {
                $query->where('status_pesanan', self::STATUS_LUNAS);
            } elseif ($request->status === 'menunggu') {
                $query->where('status_pesanan', '!=', self::STATUS_LUNAS);
            }
        }

        if ($request->filled('jenis_tiket')) {
            $tiketId = $request->integer('jenis_tiket');
            if (method_exists(Pesanan::class, 'detailPesanans')) {
                $query->whereHas('detailPesanans', function ($d) use ($tiketId) {
                    $d->where('tiket_id', $tiketId);
                });
            } elseif (method_exists(Pesanan::class, 'details')) {
                $query->whereHas('details', function ($d) use ($tiketId) {
                    $d->where('tiket_id', $tiketId);
                });
            }
        }

        if ($request->filled('kunjungan')) {
            $query->whereDate('tanggal_kunjungan', $request->kunjungan);
        }

        $pesanans = $query->orderByDesc('pesanan_id')->paginate(15)->withQueryString();
        $jenisTikets = Tiket::orderBy('nama_tiket')->get();

        return view('admin.pesanan-index', compact('pesanans', 'jenisTikets'));
    }

    public function pesananShow($pesanan_id)
    {
        $relations = [];
        if (method_exists(Pesanan::class, 'user')) {
            $relations[] = 'user';
        }
        if (method_exists(Pesanan::class, 'detailPesanans')) {
            $relations[] = 'detailPesanans.tiket';
        } elseif (method_exists(Pesanan::class, 'details')) {
            $relations[] = 'details.tiket';
        }
        if (method_exists(Pesanan::class, 'pembayaran')) {
            $relations[] = 'pembayaran';
        }

        $pesanan = Pesanan::with($relations)->findOrFail($pesanan_id);

        return view('admin.pesanan-show', compact('pesanan'));
    }

    public function laporanIndex(Request $request)
    {
        [$periode, $dari, $sampai] = $this->resolvePeriodeRange($request);

        $pesananQuery = Pesanan::query()
            ->where('status_pesanan', self::STATUS_LUNAS)
            ->whereBetween('created_at', ["{$dari} 00:00:00", "{$sampai} 23:59:59"]);

        $pendapatanTerverifikasi = (clone $pesananQuery)->sum('total_pembayaran');
        $transaksiSuccess = (clone $pesananQuery)->count();

        $rekapJenis = DB::table('detail_pesanan')
            ->join('tiket', 'detail_pesanan.tiket_id', '=', 'tiket.tiket_id')
            ->join('pesanan', 'detail_pesanan.pesanan_id', '=', 'pesanan.pesanan_id')
            ->where('pesanan.status_pesanan', self::STATUS_LUNAS)
            ->whereBetween('pesanan.created_at', ["{$dari} 00:00:00", "{$sampai} 23:59:59"])
            ->select(
                'tiket.nama_tiket',
                DB::raw('SUM(detail_pesanan.jumlah_tiket) as total_terjual'),
                DB::raw('SUM(detail_pesanan.subtotal) as total_pendapatan')
            )
            ->groupBy('tiket.tiket_id', 'tiket.nama_tiket')
            ->orderByDesc('total_terjual')
            ->get();

        $tiketTerjual = (int) $rekapJenis->sum('total_terjual');

        $harianMap = DB::table('detail_pesanan')
            ->join('pesanan', 'detail_pesanan.pesanan_id', '=', 'pesanan.pesanan_id')
            ->where('pesanan.status_pesanan', self::STATUS_LUNAS)
            ->whereBetween('pesanan.created_at', ["{$dari} 00:00:00", "{$sampai} 23:59:59"])
            ->selectRaw('DATE(pesanan.created_at) as tgl, SUM(detail_pesanan.jumlah_tiket) as total')
            ->groupBy('tgl')
            ->pluck('total', 'tgl');

        $namaHari = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
        $start = Carbon::parse($dari);
        $end = Carbon::parse($sampai);
        $grafikHarian = collect();

        $daysDiff = max(0, $start->diffInDays($end));
        $step = $daysDiff > 13 ? (int) ceil(($daysDiff + 1) / 14) : 1;

        for ($cursor = $start->copy(); $cursor->lte($end); $cursor->addDays($step)) {
            $key = $cursor->toDateString();
            $grafikHarian->push([
                'label' => $daysDiff <= 13 ? $namaHari[$cursor->dayOfWeek] : $cursor->format('d/m'),
                'total' => (int) ($harianMap[$key] ?? 0),
            ]);
        }

        return view('admin.laporan-index', compact(
            'periode',
            'dari',
            'sampai',
            'pendapatanTerverifikasi',
            'transaksiSuccess',
            'tiketTerjual',
            'rekapJenis',
            'grafikHarian'
        ));
    }

    public function laporanExport(Request $request): StreamedResponse
    {
        [$periode, $dari, $sampai] = $this->resolvePeriodeRange($request);

        $rows = Pesanan::query()
            ->where('status_pesanan', self::STATUS_LUNAS)
            ->whereBetween('created_at', ["{$dari} 00:00:00", "{$sampai} 23:59:59"])
            ->orderByDesc('pesanan_id')
            ->cursor();

        $sanitizeCsv = static function ($value): string {
            $text = (string) ($value ?? '');
            if ($text !== '' && preg_match('/^[=+\-@\t\r]/', $text)) {
                return "'" . $text;
            }

            return $text;
        };

        $filename = "laporan-the-village-{$periode}-" . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($rows, $sanitizeCsv) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, ['Kode Transaksi', 'Tanggal Kunjungan', 'Total Bayar', 'Status']);

            foreach ($rows as $r) {
                fputcsv($handle, [
                    $sanitizeCsv($r->kode_transaksi),
                    $sanitizeCsv($r->tanggal_kunjungan),
                    $sanitizeCsv($r->total_pembayaran),
                    $sanitizeCsv($r->status_pesanan),
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function resolvePeriodeRange(Request $request): array
    {
        $periode = $request->input('periode', '7d');
        $today = now()->toDateString();

        if ($periode === 'today') {
            return ['today', $today, $today];
        }

        if ($periode === '30d') {
            return ['30d', now()->subDays(29)->toDateString(), $today];
        }

        if ($periode === 'custom' && $request->filled('dari') && $request->filled('sampai')) {
            $dari = Carbon::parse($request->dari)->toDateString();
            $sampai = Carbon::parse($request->sampai)->toDateString();

            if ($dari > $sampai) {
                [$dari, $sampai] = [$sampai, $dari];
            }

            return ['custom', $dari, $sampai];
        }

        return ['7d', now()->subDays(6)->toDateString(), $today];
    }
}