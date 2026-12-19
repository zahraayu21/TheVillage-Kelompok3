@extends('layouts.admin')

@section('title', 'Edit Tiket')
@section('page_title', 'Kelola Tiket')

@section('content')
    <div class="max-w-2xl mx-auto bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm">
        <div class="flex items-start justify-between pb-5 border-b border-slate-100">
            <div>
                <h2 class="text-xl font-bold text-slate-900">Edit Tiket</h2>
                <p class="text-xs text-slate-500 mt-1">Perbarui informasi {{ $tiket->nama_tiket }}.</p>
            </div>
            <a href="{{ route('admin.tiket.index') }}" class="text-slate-400 hover:text-slate-600 text-lg">✕</a>
        </div>

        <form action="{{ route('admin.tiket.update', $tiket) }}" method="POST" enctype="multipart/form-data" class="mt-6 space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-semibold text-slate-800 mb-1.5">Nama Tiket <span class="text-red-500">*</span></label>
                <input type="text" name="nama_tiket" value="{{ old('nama_tiket', $tiket->nama_tiket) }}" required
                       class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#D9531E]">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-800 mb-1.5">Harga Tiket <span class="text-red-500">*</span></label>
                <div class="flex rounded-xl border border-slate-200 overflow-hidden focus-within:border-[#D9531E]">
                    <span class="px-3.5 py-2.5 bg-slate-50 text-slate-500 text-sm font-medium border-r border-slate-200">Rp</span>
                    <input type="number" name="harga" value="{{ old('harga', (int) $tiket->harga) }}" min="0" step="100" required
                           class="w-full px-3.5 py-2.5 text-sm focus:outline-none">
                </div>
                <p class="text-[11px] text-slate-400 mt-1">Perubahan harga berlaku untuk transaksi baru.</p>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-800 mb-1.5">Deskripsi Singkat <span class="text-red-500">*</span></label>
                <textarea name="deskripsi_singkat" rows="2" maxlength="255" required
                          class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#D9531E]">{{ old('deskripsi_singkat', $tiket->deskripsi_singkat) }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-800 mb-1.5">Fasilitas Termasuk <span class="text-red-500">*</span></label>
                <textarea name="fasilitas_termasuk" rows="3" required
                          class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#D9531E]">{{ old('fasilitas_termasuk', $tiket->fasilitas_termasuk) }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-800 mb-1.5">Upload Gambar (Opsional)</label>
                @if ($tiket->gambar_url)
                    @php
                        $previewUrl = str_starts_with($tiket->gambar_url, 'http')
                            ? $tiket->gambar_url
                            : asset('storage/' . $tiket->gambar_url);
                    @endphp
                    <div class="mb-2.5 flex items-center gap-3">
                        <img src="{{ $previewUrl }}" alt="{{ $tiket->nama_tiket }}" class="w-16 h-16 rounded-xl object-cover border border-slate-200">
                        <span class="text-xs text-slate-500">Gambar saat ini (biarkan kosong jika tidak ingin mengganti)</span>
                    </div>
                @endif
                <div class="rounded-xl border-2 border-dashed border-[#F4C2AE] bg-[#FFF8F5] p-5 text-center">
                    <input type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp"
                           class="block w-full text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#D9531E] file:text-white hover:file:bg-[#b84315]">
                    <p class="text-xs text-slate-400 mt-2">Klik atau pilih gambar baru untuk mengganti (PNG/JPG/WEBP maks. 2 MB)</p>
                </div>
            </div>

            <div class="rounded-xl border border-slate-200 p-4 flex items-center justify-between">
                <div>
                    <div class="text-sm font-semibold text-slate-800">Tiket Aktif</div>
                    <div class="text-xs text-slate-500">Tiket muncul dan tersedia di halaman pembelian user</div>
                </div>
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $tiket->is_active ? '1' : '0') == '1' ? 'checked' : '' }}
                       class="w-5 h-5 accent-[#D9531E] rounded">
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('admin.tiket.index') }}"
                   class="px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-medium text-slate-600 hover:bg-slate-50">
                    Batal
                </a>
                <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-[#D9531E] hover:bg-[#b84315] text-white text-sm font-semibold shadow-sm transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
@endsection