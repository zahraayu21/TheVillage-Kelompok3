<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tiket;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class TiketController extends Controller
{
    private const STATUS_LUNAS = 'pembayaran_berhasil';

    private function stokColumn(): string
    {
        if (Schema::hasColumn('tiket', 'stok_total')) {
            return 'stok_total';
        }
        if (Schema::hasColumn('tiket', 'kuota')) {
            return 'kuota';
        }
        return 'stok';
    }

    public function index(Request $request)
    {
        $stokCol = $this->stokColumn();
        $hasStokCol = Schema::hasColumn('tiket', $stokCol);

        $terjualSubquery = DB::table('detail_pesanan')
            ->join('pesanan', 'detail_pesanan.pesanan_id', '=', 'pesanan.pesanan_id')
            ->where('pesanan.status_pesanan', self::STATUS_LUNAS)
            ->select('detail_pesanan.tiket_id', DB::raw('SUM(detail_pesanan.jumlah_tiket) as terjual_count'))
            ->groupBy('detail_pesanan.tiket_id');

        $query = Tiket::query()
            ->leftJoinSub($terjualSubquery, 'tj', fn ($join) => $join->on('tiket.tiket_id', '=', 'tj.tiket_id'))
            ->select('tiket.*', DB::raw('COALESCE(tj.terjual_count, 0) as terjual_count'));

        if ($request->filled('search')) {
            $s = addcslashes($request->string('search')->toString(), '%_\\');
            $query->where(function ($q) use ($s) {
                $q->where('tiket.nama_tiket', 'like', "%{$s}%")
                    ->orWhere('tiket.deskripsi_singkat', 'like', "%{$s}%")
                    ->orWhere('tiket.fasilitas_termasuk', 'like', "%{$s}%");
            });
        }

        if ($request->filled('status')) {
            if ($request->status === 'aktif') {
                $query->where('tiket.is_active', true);
            } elseif ($request->status === 'nonaktif') {
                $query->where('tiket.is_active', false);
            }
        }

        $tikets = $query->orderBy('tiket.tiket_id')->paginate(10)->withQueryString();

        $totalStok = $hasStokCol ? (int) Tiket::sum($stokCol) : 0;
        $tiketTerjual = (int) DB::table('detail_pesanan')
            ->join('pesanan', 'detail_pesanan.pesanan_id', '=', 'pesanan.pesanan_id')
            ->where('pesanan.status_pesanan', self::STATUS_LUNAS)
            ->sum('detail_pesanan.jumlah_tiket');

        $stats = [
            'total_jenis' => Tiket::count(),
            'total_aktif' => Tiket::where('is_active', true)->count(),
            'total_nonaktif' => Tiket::where('is_active', false)->count(),
        ];

        $kpi = [
            'total_jenis' => $stats['total_jenis'],
            'total_stok' => $totalStok,
            'tiket_terjual' => $tiketTerjual,
            'tiket_tersedia' => max(0, $totalStok - $tiketTerjual),
        ];

        return view('admin.tiket.index', compact('tikets', 'stats', 'kpi'));
    }

    public function create()
    {
        return view('admin.tiket.create');
    }

    public function store(Request $request)
    {
        $stokCol = $this->stokColumn();
        $hasStokCol = Schema::hasColumn('tiket', $stokCol);

        $rules = [
            'nama_tiket' => ['required', 'string', 'max:120'],
            'harga' => ['required', 'integer', 'min:0'],
            'deskripsi_singkat' => ['required', 'string', 'max:255'],
            'fasilitas_termasuk' => ['required', 'string'],
            'ketentuan_tiket' => ['nullable', 'string'],
            'gambar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_active' => ['nullable', 'boolean'],
        ];

        if ($hasStokCol) {
            $rules['stok_total'] = ['required', 'integer', 'min:0'];
        }

        $validated = $request->validate($rules);
        $path = $request->file('gambar')->store('tiket', 'public');

        $payload = [
            'nama_tiket' => $validated['nama_tiket'],
            'harga' => (int) $validated['harga'],
            'deskripsi_singkat' => $validated['deskripsi_singkat'],
            'fasilitas_termasuk' => $validated['fasilitas_termasuk'],
            'gambar_url' => $path,
            'is_active' => $request->boolean('is_active', true),
        ];

        if ($hasStokCol) {
            $payload[$stokCol] = (int) $validated['stok_total'];
        }
        if (Schema::hasColumn('tiket', 'ketentuan_tiket')) {
            $payload['ketentuan_tiket'] = $validated['ketentuan_tiket'] ?? null;
        }

        Tiket::create($payload);

        return redirect()->route('admin.tiket.index')->with('success', 'Tiket berhasil ditambahkan.');
    }

    public function edit(Tiket $tiket)
    {
        return view('admin.tiket.edit', compact('tiket'));
    }

    public function update(Request $request, Tiket $tiket)
    {
        $stokCol = $this->stokColumn();
        $hasStokCol = Schema::hasColumn('tiket', $stokCol);

        $rules = [
            'nama_tiket' => ['required', 'string', 'max:120'],
            'harga' => ['required', 'integer', 'min:0'],
            'deskripsi_singkat' => ['required', 'string', 'max:255'],
            'fasilitas_termasuk' => ['required', 'string'],
            'ketentuan_tiket' => ['nullable', 'string'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_active' => ['nullable', 'boolean'],
        ];

        if ($hasStokCol) {
            $rules['stok_total'] = ['required', 'integer', 'min:0'];
        }

        $validated = $request->validate($rules);

        $payload = [
            'nama_tiket' => $validated['nama_tiket'],
            'harga' => (int) $validated['harga'],
            'deskripsi_singkat' => $validated['deskripsi_singkat'],
            'fasilitas_termasuk' => $validated['fasilitas_termasuk'],
            'is_active' => $request->boolean('is_active', false),
        ];

        if ($hasStokCol) {
            $payload[$stokCol] = (int) $validated['stok_total'];
        }
        if (Schema::hasColumn('tiket', 'ketentuan_tiket')) {
            $payload['ketentuan_tiket'] = $validated['ketentuan_tiket'] ?? null;
        }

        if ($request->hasFile('gambar')) {
            if (
                $tiket->gambar_url &&
                ! str_starts_with($tiket->gambar_url, 'http') &&
                Storage::disk('public')->exists($tiket->gambar_url)
            ) {
                Storage::disk('public')->delete($tiket->gambar_url);
            }
            $payload['gambar_url'] = $request->file('gambar')->store('tiket', 'public');
        }

        $tiket->update($payload);

        return redirect()->route('admin.tiket.index')->with('success', 'Tiket berhasil diperbarui.');
    }

    public function toggleStatus(Request $request, Tiket $tiket)
    {
        $nextStatus = $request->has('is_active')
            ? $request->boolean('is_active')
            : ! (bool) $tiket->is_active;

        $tiket->update(['is_active' => $nextStatus]);

        return redirect()
            ->route('admin.tiket.index')
            ->with(
                'success',
                $nextStatus
                    ? "Tiket \"{$tiket->nama_tiket}\" berhasil diaktifkan."
                    : "Tiket \"{$tiket->nama_tiket}\" berhasil dinonaktifkan."
            );
    }

    public function destroy(Tiket $tiket)
    {
        try {
            $tiket->delete();
        } catch (QueryException $e) {
            return redirect()
                ->route('admin.tiket.index')
                ->with('error', 'Tiket tidak bisa dihapus karena sudah dipakai pada pesanan.');
        }

        if (
            $tiket->gambar_url &&
            ! str_starts_with($tiket->gambar_url, 'http') &&
            Storage::disk('public')->exists($tiket->gambar_url)
        ) {
            Storage::disk('public')->delete($tiket->gambar_url);
        }

        return redirect()->route('admin.tiket.index')->with('success', 'Tiket berhasil dihapus.');
    }
}