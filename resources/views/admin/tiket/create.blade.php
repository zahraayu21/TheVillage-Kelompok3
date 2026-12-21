@extends('layouts.admin')

@section('title', 'Tambah Tiket')
@section('page_title', 'Tiket')

@section('content')
    @php $isActive = (bool) old('is_active', true); @endphp

    <style>
        .tiket-form-control {
            border: 1px solid #e2e8f0 !important;
            background-color: #ffffff !important;
            box-shadow: none !important;
            outline: none !important;
        }
        .tiket-form-control:focus {
            border-color: #D9531E !important;
            box-shadow: none !important;
            outline: none !important;
        }
        .tiket-form-control-error {
            border-color: #ef4444 !important;
        }
        .tiket-harga-group {
            border: 1px solid #e2e8f0 !important;
            background-color: #ffffff !important;
            box-shadow: none !important;
            outline: none !important;
        }
        .tiket-harga-group:focus-within {
            border-color: #D9531E !important;
            box-shadow: none !important;
            outline: none !important;
        }
        .tiket-harga-input {
            border: none !important;
            background: transparent !important;
            box-shadow: none !important;
            outline: none !important;
            -moz-appearance: textfield;
        }
        .tiket-harga-input::-webkit-outer-spin-button,
        .tiket-harga-input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        .tiket-number-clean::-webkit-outer-spin-button,
        .tiket-number-clean::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        .tiket-number-clean {
            -moz-appearance: textfield;
        }
    </style>

    <div class="mx-auto max-w-3xl">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="flex items-start justify-between gap-4 px-6 py-5 border-b border-slate-100">
                <div>
                    <h2 class="text-xl font-bold text-slate-900">Tambah Tiket Baru</h2>
                    <p class="text-sm text-slate-500 mt-0.5">Lengkapi informasi tiket yang akan ditampilkan di halaman pembelian user.</p>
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

            <form action="{{ route('admin.tiket.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-5">
                @csrf

                <div>
                    <label for="nama_tiket" class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Tiket</label>
                    <input type="text" id="nama_tiket" name="nama_tiket" value="{{ old('nama_tiket') }}" placeholder="Contoh: Tiket Reguler" required
                           class="tiket-form-control {{ $errors->has('nama_tiket') ? 'tiket-form-control-error' : '' }} w-full rounded-xl px-3.5 py-2.5 text-sm text-slate-800 placeholder:text-slate-400">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="harga" class="block text-xs font-semibold text-slate-700 mb-1.5">Harga Tiket</label>
                        <div class="tiket-harga-group flex items-center rounded-xl overflow-hidden">
                            <span class="inline-flex items-center bg-slate-50 px-3.5 py-2.5 text-sm font-medium text-slate-500 select-none"
                                  style="border-right: 1px solid #e2e8f0;">Rp</span>
                            <input type="number" id="harga" name="harga" min="0" step="1" value="{{ old('harga', 0) }}" required
                                   class="tiket-harga-input w-full px-3.5 py-2.5 text-sm text-slate-800">
                        </div>
                    </div>
                    <div>
                        <label for="stok_total" class="block text-xs font-semibold text-slate-700 mb-1.5">Jumlah Stok</label>
                        <input type="number" id="stok_total" name="stok_total" min="0" step="1" value="{{ old('stok_total', 0) }}" placeholder="Contoh: 500" required
                               class="tiket-form-control tiket-number-clean {{ $errors->has('stok_total') ? 'tiket-form-control-error' : '' }} w-full rounded-xl px-3.5 py-2.5 text-sm text-slate-800 placeholder:text-slate-400">
                    </div>
                </div>

                <div>
                    <label for="deskripsi_singkat" class="block text-xs font-semibold text-slate-700 mb-1.5">Deskripsi</label>
                    <textarea id="deskripsi_singkat" name="deskripsi_singkat" rows="2" required placeholder="Tulis deskripsi singkat tiket..."
                              class="tiket-form-control w-full rounded-xl px-3.5 py-2.5 text-sm text-slate-800 placeholder:text-slate-400">{{ old('deskripsi_singkat') }}</textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="fasilitas_termasuk" class="block text-xs font-semibold text-slate-700 mb-1.5">Fasilitas</label>
                        <textarea id="fasilitas_termasuk" name="fasilitas_termasuk" rows="3" required placeholder="Satu fasilitas per baris"
                                  class="tiket-form-control w-full rounded-xl px-3.5 py-2.5 text-sm text-slate-800 placeholder:text-slate-400">{{ old('fasilitas_termasuk') }}</textarea>
                    </div>
                    <div>
                        <label for="ketentuan_tiket" class="block text-xs font-semibold text-slate-700 mb-1.5">Ketentuan Tiket</label>
                        <textarea id="ketentuan_tiket" name="ketentuan_tiket" rows="3" placeholder="Contoh: berlaku 1 hari pada tanggal kunjungan"
                                  class="tiket-form-control w-full rounded-xl px-3.5 py-2.5 text-sm text-slate-800 placeholder:text-slate-400">{{ old('ketentuan_tiket') }}</textarea>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Upload Gambar</label>
                    <label for="gambar" id="dropzoneGambar"
                           class="flex flex-col items-center justify-center rounded-xl border border-dashed border-[#F3C6B3] bg-[#FFF8F5] px-4 py-7 text-center cursor-pointer hover:bg-[#FFF3ED] transition">
                        <img id="createPreviewImg" src="" alt="Preview" class="hidden mb-3 h-28 w-44 rounded-lg object-cover border border-slate-200">
                        <svg id="createUploadIcon" class="w-5 h-5 text-[#D9531E] mb-2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                            <polyline points="17 8 12 3 7 8" />
                            <line x1="12" y1="3" x2="12" y2="15" />
                        </svg>
                        <span id="createGambarLabel" class="text-xs font-medium text-slate-600">Klik atau seret gambar, PNG/JPG maks. 2 MB</span>
                        <input type="file" id="gambar" name="gambar" accept=".jpg,.jpeg,.png,.webp" required class="sr-only" onchange="previewCreateGambar(this)">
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
                        Simpan Tiket
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function previewCreateGambar(input) {
            if (!input.files || !input.files[0]) return;
            const file = input.files[0];
            document.getElementById('createGambarLabel').textContent = file.name;
            const icon = document.getElementById('createUploadIcon');
            if (icon) icon.classList.add('hidden');
            const reader = new FileReader();
            reader.onload = (e) => {
                const img = document.getElementById('createPreviewImg');
                img.src = e.target.result;
                img.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        }
    </script>
@endsection