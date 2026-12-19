<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreAreaWisataRequest;
use App\Http\Requests\Admin\UpdateAreaWisataRequest;
use App\Models\AreaWisata;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AreaWisataController extends Controller
{
    public function index(Request $request): View
    {
        $query = AreaWisata::query();

        if ($request->filled('search')) {
            $search = addcslashes($request->string('search')->toString(), '%_\\');
            $query->where(function ($q) use ($search) {
                $q->where('nama_area', 'like', "%{$search}%")
                    ->orWhere('deskripsi_singkat', 'like', "%{$search}%")
                    ->orWhere('lokasi', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            if ($request->status === 'aktif') {
                $query->where('is_active', true);
            } elseif ($request->status === 'nonaktif') {
                $query->where('is_active', false);
            }
        }

        $areas = $query
            ->orderBy('urutan')
            ->orderByDesc($query->getModel()->getKeyName())
            ->paginate(10)
            ->withQueryString();

        return view('admin.area-wisata.index', compact('areas'));
    }

    public function create(): View
    {
        return view('admin.area-wisata.create');
    }

    public function store(StoreAreaWisataRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $path = $request->file('gambar')->store('area-wisata', 'public');

        AreaWisata::create([
            'nama_area' => $validated['nama_area'],
            'deskripsi_singkat' => $validated['deskripsi_singkat'],
            'deskripsi_lengkap' => $validated['deskripsi_lengkap'] ?? null,
            'lokasi' => $validated['lokasi'] ?? null,
            'gambar_url' => $path,
            'urutan' => $validated['urutan'] ?? 0,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()
            ->route('admin.area-wisata.index')
            ->with('success', 'Area wisata berhasil ditambahkan.');
    }

    public function edit(AreaWisata $area_wisatum): View
    {
        return view('admin.area-wisata.edit', ['area' => $area_wisatum]);
    }

    public function update(UpdateAreaWisataRequest $request, AreaWisata $area_wisatum): RedirectResponse
    {
        $validated = $request->validated();

        $data = [
            'nama_area' => $validated['nama_area'],
            'deskripsi_singkat' => $validated['deskripsi_singkat'],
            'deskripsi_lengkap' => $validated['deskripsi_lengkap'] ?? null,
            'lokasi' => $validated['lokasi'] ?? null,
            'urutan' => $validated['urutan'] ?? 0,
            'is_active' => $request->boolean('is_active', false),
        ];

        if ($request->hasFile('gambar')) {
            if (
                $area_wisatum->gambar_url &&
                ! str_starts_with($area_wisatum->gambar_url, 'http') &&
                Storage::disk('public')->exists($area_wisatum->gambar_url)
            ) {
                Storage::disk('public')->delete($area_wisatum->gambar_url);
            }

            $data['gambar_url'] = $request->file('gambar')->store('area-wisata', 'public');
        }

        $area_wisatum->update($data);

        return redirect()
            ->route('admin.area-wisata.index')
            ->with('success', 'Area wisata berhasil diperbarui.');
    }

    public function destroy(AreaWisata $area_wisatum): RedirectResponse
    {
        try {
            $area_wisatum->delete();
        } catch (QueryException $e) {
            return redirect()
                ->route('admin.area-wisata.index')
                ->with('error', 'Area wisata tidak bisa dihapus karena masih terhubung dengan data lain.');
        }

        if (
            $area_wisatum->gambar_url &&
            ! str_starts_with($area_wisatum->gambar_url, 'http') &&
            Storage::disk('public')->exists($area_wisatum->gambar_url)
        ) {
            Storage::disk('public')->delete($area_wisatum->gambar_url);
        }

        return redirect()
            ->route('admin.area-wisata.index')
            ->with('success', 'Area wisata berhasil dihapus.');
    }
}