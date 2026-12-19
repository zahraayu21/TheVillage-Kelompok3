<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tiket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class TiketController extends Controller
{
    public function index(Request $request): View
    {
        $query = Tiket::query();

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search) {
                $q->where('nama_tiket', 'like', "%{$search}%")
                    ->orWhere('deskripsi_singkat', 'like', "%{$search}%")
                    ->orWhere('fasilitas_termasuk', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            if ($request->status === 'aktif') {
                $query->where('is_active', true);
            } elseif ($request->status === 'nonaktif') {
                $query->where('is_active', false);
            }
        }

        $stats = [
            'total_jenis' => Tiket::count(),
            'total_aktif' => Tiket::where('is_active', true)->count(),
            'total_nonaktif' => Tiket::where('is_active', false)->count(),
        ];

        $tikets = $query
            ->orderByDesc('tiket_id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.tiket.index', compact('tikets', 'stats'));
    }

    public function create(): View
    {
        return view('admin.tiket.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_tiket' => ['required', 'string', 'max:100'],
            'deskripsi_singkat' => ['required', 'string', 'max:255'],
            'harga' => ['required', 'numeric', 'min:0'],
            'fasilitas_termasuk' => ['required', 'string'],
            'gambar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $path = $request->file('gambar')->store('tiket', 'public');

        Tiket::create([
            'nama_tiket' => $validated['nama_tiket'],
            'deskripsi_singkat' => $validated['deskripsi_singkat'],
            'harga' => $validated['harga'],
            'fasilitas_termasuk' => $validated['fasilitas_termasuk'],
            'gambar_url' => $path,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()
            ->route('admin.tiket.index')
            ->with('success', 'Jenis tiket berhasil ditambahkan.');
    }

    public function edit(Tiket $tiket): View
    {
        return view('admin.tiket.edit', compact('tiket'));
    }

    public function update(Request $request, Tiket $tiket): RedirectResponse
    {
        $validated = $request->validate([
            'nama_tiket' => ['required', 'string', 'max:100'],
            'deskripsi_singkat' => ['required', 'string', 'max:255'],
            'harga' => ['required', 'numeric', 'min:0'],
            'fasilitas_termasuk' => ['required', 'string'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data = [
            'nama_tiket' => $validated['nama_tiket'],
            'deskripsi_singkat' => $validated['deskripsi_singkat'],
            'harga' => $validated['harga'],
            'fasilitas_termasuk' => $validated['fasilitas_termasuk'],
            'is_active' => $request->boolean('is_active', false),
        ];

        if ($request->hasFile('gambar')) {
            if (
                $tiket->gambar_url &&
                !str_starts_with($tiket->gambar_url, 'http') &&
                Storage::disk('public')->exists($tiket->gambar_url)
            ) {
                Storage::disk('public')->delete($tiket->gambar_url);
            }

            $data['gambar_url'] = $request->file('gambar')->store('tiket', 'public');
        }

        $tiket->update($data);

        return redirect()
            ->route('admin.tiket.index')
            ->with('success', 'Jenis tiket berhasil diperbarui.');
    }

    public function destroy(Tiket $tiket): RedirectResponse
    {
        if (
            $tiket->gambar_url &&
            !str_starts_with($tiket->gambar_url, 'http') &&
            Storage::disk('public')->exists($tiket->gambar_url)
        ) {
            Storage::disk('public')->delete($tiket->gambar_url);
        }

        $tiket->delete();

        return redirect()
            ->route('admin.tiket.index')
            ->with('success', 'Jenis tiket berhasil dihapus.');
    }
}   