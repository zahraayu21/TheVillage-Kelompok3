@extends('layouts.admin')

@section('title', 'Edit Area Wisata')

@section('content')
<div class="mx-auto max-w-3xl space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Edit Area Wisata</h1>
            <p class="text-sm text-gray-500">Perbarui detail area wisata.</p>
        </div>
        <a href="{{ route('admin.area-wisata.index') }}" class="text-sm text-gray-600 hover:underline">
            Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.area-wisata.update', $area->getKey()) }}" method="POST" enctype="multipart/form-data"
          class="space-y-4 rounded-xl border border-gray-200 bg-white p-6">
        @csrf
        @method('PUT')

        <div>
            <label for="nama_area" class="block text-sm font-medium text-gray-700">Nama Area</label>
            <input type="text" id="nama_area" name="nama_area"
                   value="{{ old('nama_area', $area->nama_area) }}" required
                   class="mt-1 w-full rounded-lg border-gray-300 text-sm">
        </div>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div>
                <label for="lokasi" class="block text-sm font-medium text-gray-700">Lokasi</label>
                <input type="text" id="lokasi" name="lokasi"
                       value="{{ old('lokasi', $area->lokasi) }}"
                       class="mt-1 w-full rounded-lg border-gray-300 text-sm">
            </div>
            <div>
                <label for="urutan" class="block text-sm font-medium text-gray-700">Urutan Tampil</label>
                <input type="number" id="urutan" name="urutan" min="0"
                       value="{{ old('urutan', $area->urutan ?? 0) }}"
                       class="mt-1 w-full rounded-lg border-gray-300 text-sm">
            </div>
        </div>

        <div>
            <label for="deskripsi_singkat" class="block text-sm font-medium text-gray-700">Deskripsi Singkat</label>
            <input type="text" id="deskripsi_singkat" name="deskripsi_singkat"
                   value="{{ old('deskripsi_singkat', $area->deskripsi_singkat) }}" required
                   class="mt-1 w-full rounded-lg border-gray-300 text-sm">
        </div>

        <div>
            <label for="deskripsi_lengkap" class="block text-sm font-medium text-gray-700">Deskripsi Lengkap</label>
            <textarea id="deskripsi_lengkap" name="deskripsi_lengkap" rows="4"
                      class="mt-1 w-full rounded-lg border-gray-300 text-sm">{{ old('deskripsi_lengkap', $area->deskripsi_lengkap) }}</textarea>
        </div>

        <div class="space-y-2">
            <label for="gambar" class="block text-sm font-medium text-gray-700">Ganti Gambar (Opsional)</label>
            @if ($area->gambar_url)
                @php
                    $gambarSrc = \Illuminate\Support\Str::startsWith($area->gambar_url, ['http://', 'https://'])
                        ? $area->gambar_url
                        : asset('storage/' . $area->gambar_url);
                @endphp
                <img src="{{ $gambarSrc }}" alt="{{ $area->nama_area }}"
                     class="h-24 w-36 rounded-lg object-cover border border-gray-200">
            @endif
            <input type="file" id="gambar" name="gambar" accept=".jpg,.jpeg,.png,.webp"
                   class="w-full rounded-lg border border-gray-300 p-2 text-sm">
        </div>

        <label class="inline-flex items-center gap-2 text-sm text-gray-700">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $area->is_active))
                   class="rounded border-gray-300 text-emerald-600">
            Aktifkan area wisata di halaman publik
        </label>

        <div class="flex justify-end gap-2 pt-2">
            <a href="{{ route('admin.area-wisata.index') }}"
               class="rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                Batal
            </a>
            <button type="submit"
                    class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-700">
                Perbarui
            </button>
        </div>
    </form>
</div>
@endsection