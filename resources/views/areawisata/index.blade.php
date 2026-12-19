@extends('layouts.admin')

@section('title', 'Kelola Area Wisata')

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Area Wisata</h1>
            <p class="text-sm text-gray-500">Kelola daftar area wisata yang tampil di halaman publik.</p>
        </div>
        <a href="{{ route('admin.area-wisata.create') }}"
           class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-700">
            + Tambah Area Wisata
        </a>
    </div>

    @if (session('success'))
        <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            {{ session('error') }}
        </div>
    @endif

    <form method="GET" action="{{ route('admin.area-wisata.index') }}"
          class="grid grid-cols-1 gap-3 rounded-xl border border-gray-200 bg-white p-4 md:grid-cols-4">
        <input type="text" name="search" value="{{ request('search') }}"
               placeholder="Cari nama, lokasi, deskripsi..."
               class="rounded-lg border-gray-300 text-sm md:col-span-2">

        <select name="status" class="rounded-lg border-gray-300 text-sm">
            <option value="">Semua Status</option>
            <option value="aktif" @selected(request('status') === 'aktif')>Aktif</option>
            <option value="nonaktif" @selected(request('status') === 'nonaktif')>Nonaktif</option>
        </select>

        <div class="flex gap-2">
            <button type="submit"
                    class="flex-1 rounded-lg bg-gray-900 px-3 py-2 text-sm font-medium text-white hover:bg-gray-800">
                Filter
            </button>
            <a href="{{ route('admin.area-wisata.index') }}"
               class="rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">
                Reset
            </a>
        </div>
    </form>

    <div class="overflow-x-auto rounded-xl border border-gray-200 bg-white">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-left text-xs font-semibold uppercase text-gray-500">
                <tr>
                    <th class="px-4 py-3">Urutan</th>
                    <th class="px-4 py-3">Gambar</th>
                    <th class="px-4 py-3">Nama Area</th>
                    <th class="px-4 py-3">Lokasi</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($areas as $area)
                    @php
                        $gambarSrc = $area->gambar_url
                            ? (\Illuminate\Support\Str::startsWith($area->gambar_url, ['http://', 'https://'])
                                ? $area->gambar_url
                                : asset('storage/' . $area->gambar_url))
                            : null;
                    @endphp
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 font-medium text-gray-700">{{ $area->urutan ?? 0 }}</td>
                        <td class="px-4 py-3">
                            @if ($gambarSrc)
                                <img src="{{ $gambarSrc }}" alt="{{ $area->nama_area }}"
                                     class="h-12 w-16 rounded-md object-cover">
                            @else
                                <span class="text-xs text-gray-400">Tidak ada</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <div class="font-medium text-gray-900">{{ $area->nama_area }}</div>
                            <div class="line-clamp-1 text-xs text-gray-500">{{ $area->deskripsi_singkat }}</div>
                        </td>
                        <td class="px-4 py-3 text-gray-600">{{ $area->lokasi ?: '-' }}</td>
                        <td class="px-4 py-3">
                            @if ($area->is_active)
                                <span class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-medium text-emerald-700">
                                    Aktif
                                </span>
                            @else
                                <span class="rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-medium text-gray-600">
                                    Nonaktif
                                </span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('admin.area-wisata.edit', $area->getKey()) }}"
                                   class="rounded-md border border-gray-300 px-2.5 py-1 text-xs font-medium text-gray-700 hover:bg-gray-50">
                                    Edit
                                </a>
                                <form action="{{ route('admin.area-wisata.destroy', $area->getKey()) }}"
                                      method="POST"
                                      onsubmit="return confirm('Hapus area wisata ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="rounded-md border border-red-200 px-2.5 py-1 text-xs font-medium text-red-600 hover:bg-red-50">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                            Belum ada data area wisata.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>
        {{ $areas->links() }}
    </div>
</div>
@endsection