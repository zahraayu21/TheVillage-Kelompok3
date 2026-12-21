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

    <style>
        .edit-form-control {
            border: 1px solid #e2e8f0 !important;
            background-color: #ffffff !important;
            box-shadow: none !important;
            outline: none !important;
        }
        .edit-form-control:focus {
            border-color: #D9531E !important;
            box-shadow: none !important;
            outline: none !important;
        }
        .edit-form-control-error {
            border-color: #ef4444 !important;
        }
        .edit-harga-group {
            border: 1px solid #e2e8f0 !important;
            background-color: #ffffff !important;
            box-shadow: none !important;
            outline: none !important;
        }
        .edit-harga-group:focus-within {
            border-color: #D9531E !important;
            box-shadow: none !important;
            outline: none !important;
        }
        .edit-harga-input {
            border: none !important;
            background: transparent !important;
            box-shadow: none !important;
            outline: none !important;
            -moz-appearance: textfield;
        }
        .edit-harga-input::-webkit-outer-spin-button,
        .edit-harga-input::-webkit-inner-spin-button,
        .edit-number-clean::-webkit-outer-spin-button,
        .edit-number-clean::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        .edit-number-clean {
            -moz-appearance: textfield;
        }
    </style>

    <div class="mx-auto max-w-3xl">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="flex items-start justify-between gap-4 px-6 py-5 border-b border-slate-100">
                <div>
                    <h2 class="text-xl font-bold text-slate-900">Edit Tiket</h2>
                    <p class="text-sm text-slate-500 mt-0.5">Perbarui informasi tiket yang akan ditampilkan di halaman pembelian user.</p>
                </div>
                <a href="{{ route('admin.tiket.index') }}"
                   title="Tutup"
                   aria-label="Kembali ke Kelola Tiket"
                   style="border: none; background: transparent;"
                   class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-600 transition shrink-0">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 6 6 18" />
                        <path d="m6 6 12 12" />
                    </svg>
                </a>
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
                    <label for="nama_tiket" class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Tiket</label>
                    <input type="text"
                           id="nama_tiket"
                           name="nama_tiket"
                           value="{{ old('nama_tiket', $tiket->nama_tiket) }}"
                           required
                           class="edit-form-control {{ $errors->has('nama_tiket') ? 'edit-form-control-error' : '' }} w-full rounded-xl px-3.5 py-2.5 text-sm text-slate-800 placeholder:text-slate-400">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="harga" class="block text-xs font-semibold text-slate-700 mb-1.5">Harga Tiket</label>
                        <div class="edit-harga-group flex items-center rounded-xl overflow-hidden">
                            <span class="inline-flex items-center bg-slate-50 px-3.5 py-2.5 text-sm font-medium text-slate-500 select-none"
                                  style="border-right: 1px solid #e2e8f0;">Rp</span>
                            <input type="number"
                                   id="harga"
                                   name="harga"
                                   min="0"
                                   step="1"
                                   value="{{ old('harga', (int) $tiket->harga) }}"
                                   required
                                   class="edit-harga-input w-full px-3.5 py-2.5 text-sm text-slate-800">
                        </div>
                    </div>

                    <div>
                        <label for="stok_total" class="block text-xs font-semibold text-slate-700 mb-1.5">Jumlah Stok</label>
                        <input type="number"
                               id="stok_total"
                               name="stok_total"
                               min="0"
                               step="1"
                               value="{{ old('stok_total', (int) ($tiket->stok_total ?? $tiket->kuota ?? 0)) }}"
                               required
                               class="edit-form-control edit-number-clean {{ $errors->has('stok_total') ? 'edit-form-control-error' : '' }} w-full rounded-xl px-3.5 py-2.5 text-sm text-slate-800 placeholder:text-slate-400">
                    </div>
                </div>

                <div>
                    <label for="deskripsi_singkat" class="block text-xs font-semibold text-slate-700 mb-1.5">Deskripsi</label>
                    <textarea id="deskripsi_singkat"
                              name="deskripsi_singkat"
                              rows="2"
                              required
                              class="edit-form-control w-full rounded-xl px-3.5 py-2.5 text-sm text-slate-800 placeholder:text-slate-400">{{ old('deskripsi_singkat', $tiket->deskripsi_singkat) }}</textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="fasilitas_termasuk" class="block text-xs font-semibold text-slate-700 mb-1.5">Fasilitas</label>
                        <textarea id="fasilitas_termasuk"
                                  name="fasilitas_termasuk"
                                  rows="3"
                                  required
                                  class="edit-form-control w-full rounded-xl px-3.5 py-2.5 text-sm text-slate-800 placeholder:text-slate-400">{{ old('fasilitas_termasuk', $tiket->fasilitas_termasuk) }}</textarea>
                    </div>

                    <div>
                        <label for="ketentuan_tiket" class="block text-xs font-semibold text-slate-700 mb-1.5">Ketentuan Tiket</label>
                        <textarea id="ketentuan_tiket"
                                  name="ketentuan_tiket"
                                  rows="3"
                                  class="edit-form-control w-full rounded-xl px-3.5 py-2.5 text-sm text-slate-800 placeholder:text-slate-400">{{ old('ketentuan_tiket', $tiket->ketentuan_tiket ?? '') }}</textarea>
                    </div>
                </div>

                <div class="space-y-3">
                    <label class="block text-xs font-semibold text-slate-700">Upload Gambar</label>

                    @if ($imgSrc)
                        <div class="flex items-center gap-3.5 rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-3">
                            <div class="h-16 w-24 rounded-lg bg-[#FFF4EE] border border-[#F8DFD2] flex items-center justify-center overflow-hidden shrink-0">
                                <img id="editPreviewImg"
                                     src="{{ $imgSrc }}"
                                     alt="{{ $tiket->nama_tiket }}"
                                     onerror="this.classList.add('hidden'); document.getElementById('editCurrentFallback').classList.remove('hidden');"
                                     class="h-full w-full object-cover">
                                <span id="editCurrentFallback" class="hidden text-[#D9531E]">
                                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z" />
                                    </svg>
                                </span>
                            </div>
                            <div class="text-xs text-slate-600">
                                <p class="font-semibold text-slate-800">Gambar saat ini</p>
                                <p class="text-slate-400 mt-0.5">Pilih file baru di bawah jika ingin mengganti.</p>
                            </div>
                        </div>
                    @endif

                    <label for="gambar"
                           class="flex flex-col items-center justify-center rounded-xl border border-dashed border-[#F3C6B3] bg-[#FFF8F5] px-4 py-6 text-center cursor-pointer hover:bg-[#FFF3ED] transition">
                        <svg id="editUploadIcon" class="w-5 h-5 text-[#D9531E] mb-2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                            <polyline points="17 8 12 3 7 8" />
                            <line x1="12" y1="3" x2="12" y2="15" />
                        </svg>
                        <span id="gambarLabel" class="text-xs font-medium text-slate-600">Klik untuk ganti gambar, PNG/JPG maks. 2 MB</span>
                        <input type="file" id="gambar" name="gambar" accept=".jpg,.jpeg,.png,.webp" class="sr-only" onchange="previewEditGambar(this)">
                    </label>
                </div>

                <div class="flex items-center justify-between rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-3.5">
                    <div>
                        <div class="text-xs font-semibold text-slate-500">Status</div>
                        <label for="is_active" class="text-sm font-bold text-slate-900 cursor-pointer">Tiket Aktif</label>
                        <p class="text-xs text-slate-500 mt-0.5">Tiket nonaktif tidak tampil di halaman pembelian user.</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer shrink-0">
                        <input type="checkbox" id="is_active" name="is_active" value="1" @checked($isActive) class="sr-only peer">
                        <div class="w-11 h-6 bg-slate-300 rounded-full peer peer-checked:bg-[#D9531E] transition after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-full"></div>
                    </label>
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                    <a href="{{ route('admin.tiket.index') }}"
                       class="px-5 py-2.5 rounded-xl border border-slate-200 bg-white text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
                        Batal
                    </a>
                    <button type="submit"
                            style="border: none !important; outline: none !important; box-shadow: none !important; cursor: pointer;"
                            class="px-5 py-2.5 rounded-xl bg-[#D9531E] hover:bg-[#b84315] text-white text-sm font-semibold transition">
                        Perbarui Tiket
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function previewEditGambar(input) {
            if (!input.files || !input.files[0]) return;
            const file = input.files[0];
            document.getElementById('gambarLabel').textContent = file.name;
            const icon = document.getElementById('editUploadIcon');
            if (icon) icon.classList.add('hidden');
            const reader = new FileReader();
            reader.onload = (e) => {
                const img = document.getElementById('editPreviewImg');
                const fallback = document.getElementById('editCurrentFallback');
                if (img) {
                    img.src = e.target.result;
                    img.classList.remove('hidden');
                }
                if (fallback) fallback.classList.add('hidden');
            };
            reader.readAsDataURL(file);
        }
    </script>
@endsection