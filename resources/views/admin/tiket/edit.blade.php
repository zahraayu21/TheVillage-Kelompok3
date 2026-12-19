@extends('layouts.admin')

@section('title', 'Edit Tiket')
@section('page_title', 'Edit Tiket')

@section('content')
    @php
        $imgSrc = $tiket->gambar_url
            ? (str_starts_with($tiket->gambar_url, 'http') ? $tiket->gambar_url : asset('storage/' . $tiket->gambar_url))
            : null;
        $isActive = (bool) old('is_active', $tiket->is_active);
    @endphp

    <div class="mx-auto max-w-3xl">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="flex items-start justify-between gap-4 px-6 py-5 border-b border-slate-100">
                <div>
                    <h2 class="text-xl font-bold text-slate-900">Edit Tiket</h2>
                    <p class="text-sm text-slate-500 mt-0.5">Perbarui informasi tiket yang akan ditampilkan di halaman pembelian user.</p>
                </div>
                <a href="{{ route('admin.tiket.index') }}" class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 text-slate-500 hover:bg-slate-50">✕</a>
            </div>

            @if ($errors->any())
                <div class="mx-6 mt-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.tiket.update', $tiket) }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-5">
                @csrf @method('PUT')

                <div>
                    <label for="nama_tiket" class="block text-sm font-semibold text-slate-800 mb-1.5">Nama Tiket</label>
                    <input type="text" id="nama_tiket" name="nama_tiket" value="{{ old('nama_tiket', $tiket->nama_tiket) }}" required
                           class="w-full rounded-xl border px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none {{ $errors->has('nama_tiket') ? 'border-red-500' : 'border-slate-200 focus:border-[#D9531E]' }}">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="harga" class="block text-sm font-semibold text-slate-800 mb-1.5">Harga Tiket</label>
                        <div class="flex rounded-xl border border-slate-200 overflow-hidden focus-within:border-[#D9531E]">
                            <span class="inline-flex items-center bg-slate-50 px-3.5 text-sm font-medium text-slate-500 border-r border-slate-200">Rp</span>
                            <input type="number" id="harga" name="harga" min="0" step="1" value="{{ old('harga', (int) $tiket->harga) }}" required class="w-full px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none">
                        </div>
                    </div>
                    <div>
                        <label for="stok_total" class="block text-sm font-semibold text-slate-800 mb-1.5">Jumlah Stok</label>
                        <input type="number" id="stok_total" name="stok_total" min="0" step="1" value="{{ old('stok_total', (int) ($tiket->stok_total ?? $tiket->kuota ?? 0)) }}" required
                               class="w-full rounded-xl border px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none {{ $errors->has('stok_total') ? 'border-red-500' : 'border-slate-200 focus:border-[#D9531E]' }}">
                    </div>
                </div>

                <div>
                    <label for="deskripsi_singkat" class="block text-sm font-semibold text-slate-800 mb-1.5">Deskripsi</label>
                    <textarea id="deskripsi_singkat" name="deskripsi_singkat" rows="2" required
                              class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:border-[#D9531E]">{{ old('deskripsi_singkat', $tiket->deskripsi_singkat) }}</textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="fasilitas_termasuk" class="block text-sm font-semibold text-slate-800 mb-1.5">Fasilitas</label>
                        <textarea id="fasilitas_termasuk" name="fasilitas_termasuk" rows="3" required
                                  class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:border-[#D9531E]">{{ old('fasilitas_termasuk', $tiket->fasilitas_termasuk) }}</textarea>
                    </div>
                    <div>
                        <label for="ketentuan_tiket" class="block text-sm font-semibold text-slate-800 mb-1.5">Ketentuan Tiket</label>
                        <textarea id="ketentuan_tiket" name="ketentuan_tiket" rows="3"
                                  class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:border-[#D9531E]">{{ old('ketentuan_tiket', $tiket->ketentuan_tiket ?? '') }}</textarea>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-800 mb-1.5">Upload Gambar</label>
                    @if ($imgSrc)
                        <div class="mb-3 flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50/70 p-3">
                            <img id="editPreviewImg" src="{{ $imgSrc }}" alt="{{ $tiket->nama_tiket }}" class="h-16 w-24 rounded-lg object-cover border border-slate-200">
                            <div class="text-xs text-slate-600">
                                <p class="font-semibold text-slate-800">Gambar saat ini</p>
                                <p class="text-slate-400 mt-0.5">Pilih file baru di bawah jika ingin mengganti.</p>
                            </div>
                        </div>
                    @endif
                    <label for="gambar" class="flex flex-col items-center justify-center rounded-xl border-2 border-dashed border-[#F3C6B3] bg-[#FFF8F5] px-4 py-6 text-center cursor-pointer hover:bg-[#FFF3ED] transition">
                        <span id="gambarLabel" class="text-xs font-medium text-slate-600">Klik untuk ganti gambar, PNG/JPG maks. 2 MB</span>
                        <input type="file" id="gambar" name="gambar" accept=".jpg,.jpeg,.png,.webp" class="sr-only" onchange="previewEditGambar(this)">
                    </label>
                </div>

                <div class="flex items-center justify-between rounded-xl border border-slate-200 bg-slate-50/60 px-4 py-3.5">
                    <div>
                        <label for="is_active" class="text-sm font-semibold text-slate-800 cursor-pointer">Tiket Aktif</label>
                        <p class="text-xs text-slate-500 mt-0.5">Tiket nonaktif tidak tampil di halaman pembelian user.</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" id="is_active" name="is_active" value="1" @checked($isActive) class="sr-only peer">
                        <div class="w-11 h-6 bg-slate-300 rounded-full peer peer-checked:bg-[#D9531E] transition after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-full"></div>
                    </label>
                </div>

                <div class="flex items-center justify-end gap-3 pt-2 border-t border-slate-100">
                    <a href="{{ route('admin.tiket.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</a>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#D9531E] hover:bg-[#b84315] text-white text-sm font-semibold">Perbarui Tiket</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function previewEditGambar(input) {
            if (!input.files || !input.files[0]) return;
            const file = input.files[0];
            document.getElementById('gambarLabel').textContent = file.name;
            const reader = new FileReader();
            reader.onload = (e) => {
                const img = document.getElementById('editPreviewImg');
                if (img) img.src = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    </script>
@endsection