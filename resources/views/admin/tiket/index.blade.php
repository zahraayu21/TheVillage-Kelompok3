@extends('layouts.admin')

@section('title', 'Kelola Tiket')
@section('page_title', 'Tiket')

@section('content')
    @php
        $totalJenis = (int) ($kpi['total_jenis'] ?? ($stats['total_jenis'] ?? $tikets->total()));
        $totalStok = (int) ($kpi['total_stok'] ?? 0);
        $tiketTerjualGlobal = (int) ($kpi['tiket_terjual'] ?? 0);
        $tiketTersediaGlobal = (int) ($kpi['tiket_tersedia'] ?? max(0, $totalStok - $tiketTerjualGlobal));
        $persenTerjual = $totalStok > 0 ? number_format(($tiketTerjualGlobal / $totalStok) * 100, 1, ',', '.') : '0,0';

        $firstItem = $tikets->firstItem() ?? 0;
        $lastItem = $tikets->lastItem() ?? 0;
        $totalItems = $tikets->total();
    @endphp

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-5">
        <div>
            <h2 class="text-[22px] leading-7 font-bold text-slate-900">Kelola Tiket</h2>
            <p class="text-xs sm:text-[13px] text-slate-500 mt-1">Kelola jenis tiket, harga, dan ketersediaan tiket THE VILLAGE.</p>
        </div>
        <a href="{{ route('admin.tiket.create') }}"
           class="inline-flex items-center justify-center gap-1.5 bg-[#D9531E] hover:bg-[#b84315] text-white text-[13px] font-semibold px-4 py-2 rounded-lg shadow-xs transition">
            <span>+</span>
            <span>Tambah Tiket</span>
        </a>
    </div>

    @if (session('success'))
        <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-2.5 text-xs sm:text-sm text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-2.5 text-xs sm:text-sm text-red-800">
            {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-3.5 mb-5">
        <div class="bg-white rounded-xl border border-slate-200/80 px-4 py-3.5 flex items-start justify-between gap-3">
            <div>
                <p class="text-[11px] font-medium text-slate-500">Total Jenis Tiket</p>
                <p class="text-2xl font-bold text-[#D9531E] mt-1.5 leading-none tabular-nums">{{ number_format($totalJenis, 0, ',', '.') }}</p>
                <p class="text-[11px] text-slate-400 mt-2">Jenis tiket terdaftar</p>
            </div>
            <div class="w-8 h-8 flex items-center justify-center shrink-0">
                <img src="{{ asset('images/admin/totaljenistiket.png') }}?v={{ filemtime(public_path('images/admin/totaljenistiket.png')) }}"
                     alt="Total Jenis Tiket"
                     class="w-8 h-8 object-contain">
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200/80 px-4 py-3.5 flex items-start justify-between gap-3">
            <div>
                <p class="text-[11px] font-medium text-slate-500">Total Stok Tiket</p>
                <p class="text-2xl font-bold text-[#D9531E] mt-1.5 leading-none tabular-nums">{{ number_format($totalStok, 0, ',', '.') }}</p>
                <p class="text-[11px] text-slate-400 mt-2">Akumulasi seluruh jenis</p>
            </div>
            <div class="w-8 h-8 flex items-center justify-center shrink-0">
                <img src="{{ asset('images/admin/TotalStokTiket.png') }}?v={{ filemtime(public_path('images/admin/TotalStokTiket.png')) }}"
                     alt="Total Stok Tiket"
                     class="w-7 h-7 object-contain">
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200/80 px-4 py-3.5 flex items-start justify-between gap-3">
            <div>
                <p class="text-[11px] font-medium text-slate-500">Tiket Terjual</p>
                <p class="text-2xl font-bold text-[#D9531E] mt-1.5 leading-none tabular-nums">{{ number_format($tiketTerjualGlobal, 0, ',', '.') }}</p>
                <p class="text-[11px] text-slate-400 mt-2 tabular-nums">{{ $persenTerjual }}% dari total stok</p>
            </div>
            <div class="w-8 h-8 flex items-center justify-center shrink-0">
                <img src="{{ asset('images/admin/TiketTerjual.png') }}?v={{ filemtime(public_path('images/admin/TiketTerjual.png')) }}"
                     alt="Tiket Terjual"
                     class="w-8 h-8 object-contain">
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200/80 px-4 py-3.5 flex items-start justify-between gap-3">
            <div>
                <p class="text-[11px] font-medium text-slate-500">Tiket Tersedia</p>
                <p class="text-2xl font-bold text-[#D9531E] mt-1.5 leading-none tabular-nums">{{ number_format($tiketTersediaGlobal, 0, ',', '.') }}</p>
                <p class="text-[11px] text-slate-400 mt-2">Total stok - tiket terjual</p>
            </div>
            <div class="w-8 h-8 flex items-center justify-center shrink-0">
                <img src="{{ asset('images/admin/TiketTersedia.png') }}?v={{ filemtime(public_path('images/admin/TiketTersedia.png')) }}"
                     alt="Tiket Tersedia"
                     class="w-8 h-8 object-contain">
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200/80 overflow-hidden">
        <form id="tiketFilterForm"
              method="GET"
              action="{{ route('admin.tiket.index') }}"
              class="flex flex-col sm:flex-row gap-2.5 sm:items-center justify-between px-5 py-3.5 border-b border-slate-100">
            <div class="flex flex-col sm:flex-row gap-2.5 w-full sm:w-auto flex-1 items-stretch sm:items-center">
                <div class="relative w-full sm:w-64">
                    <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-slate-400">
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8" />
                            <path d="m21 21-4.3-4.3" />
                        </svg>
                    </span>
                    <input id="tiketSearchInput"
                           type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Cari nama tiket..."
                           autocomplete="off"
                           style="border: 1px solid #e2e8f0; outline: none; box-shadow: none;"
                           onfocus="this.style.borderColor='#cbd5e1'; this.style.backgroundColor='#ffffff';"
                           onblur="this.style.borderColor='#e2e8f0'; this.style.backgroundColor='#ffffff';"
                           class="w-full h-9 rounded-lg bg-white pl-9 {{ request()->filled('search') ? 'pr-8' : 'pr-3' }} text-[13px] text-slate-700 placeholder:text-slate-400 transition">
                    @if (request()->filled('search'))
                        <button type="button"
                                onclick="clearTiketSearch()"
                                title="Hapus pencarian"
                                aria-label="Hapus pencarian"
                                style="border: none; background: transparent; padding: 0; cursor: pointer;"
                                class="absolute inset-y-0 right-2 flex items-center text-slate-400 hover:text-slate-600 text-xs">
                            ✕
                        </button>
                    @endif
                </div>

                <select name="status"
                        onchange="this.form.submit()"
                        style="border: 1px solid #e2e8f0; outline: none; box-shadow: none;"
                        onfocus="this.style.borderColor='#cbd5e1';"
                        onblur="this.style.borderColor='#e2e8f0';"
                        class="h-9 rounded-lg bg-white px-3 text-[13px] text-slate-700 transition">
                    <option value="">Semua Status</option>
                    <option value="aktif" {{ request('status') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="nonaktif" {{ request('status') === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>

                @if(request()->filled('search') || request()->filled('status'))
                    <a href="{{ route('admin.tiket.index') }}"
                       class="px-2.5 py-1.5 text-xs font-medium text-slate-500 hover:text-slate-700 self-center transition">
                        Reset
                    </a>
                @endif
            </div>
            <div class="text-xs text-slate-400 font-medium whitespace-nowrap tabular-nums">{{ $totalItems }} jenis tiket</div>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-100 bg-slate-50/40 text-[10px] font-semibold uppercase tracking-wider text-slate-400">
                        <th class="py-3 px-5 w-14">No.</th>
                        <th class="py-3 px-5">Nama Tiket</th>
                        <th class="py-3 px-5">Harga</th>
                        <th class="py-3 px-5">Total Stok</th>
                        <th class="py-3 px-5">Tiket Terjual</th>
                        <th class="py-3 px-5">Stok Tersedia</th>
                        <th class="py-3 px-5">Status</th>
                        <th class="py-3 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-[13px]">
                    @forelse ($tikets as $index => $tiket)
                        @php
                            $no = $tikets->firstItem() ? $tikets->firstItem() + $index : $index + 1;
                            $stokTotal = (int) ($tiket->stok_total ?? $tiket->kuota ?? $tiket->stok ?? 0);
                            $terjual = (int) ($tiket->terjual_count ?? $tiket->tiket_terjual ?? 0);
                            $tersedia = max(0, $stokTotal - $terjual);
                            $persenBaris = $stokTotal > 0 ? round(($terjual / $stokTotal) * 100, 1) : 0.0;

                            $imgSrc = $tiket->gambar_url
                                ? (str_starts_with($tiket->gambar_url, 'http') ? $tiket->gambar_url : asset('storage/' . $tiket->gambar_url))
                                : null;

                            $fasilitasLines = collect(preg_split('/\r\n|\r|\n/', (string) ($tiket->fasilitas_termasuk ?? '')))
                                ->map(fn ($line) => trim($line))->filter()->values()->all();
                            $ketentuanLines = collect(preg_split('/\r\n|\r|\n/', (string) ($tiket->ketentuan_tiket ?? '')))
                                ->map(fn ($line) => trim($line))->filter()->values()->all();

                            $detailPayload = [
                                'nama_tiket' => $tiket->nama_tiket,
                                'harga_label' => 'Rp' . number_format((float) $tiket->harga, 0, ',', '.') . ' / orang',
                                'deskripsi' => $tiket->deskripsi_singkat ?: '-',
                                'fasilitas_items' => $fasilitasLines,
                                'ketentuan_items' => $ketentuanLines,
                                'stok_total' => $stokTotal,
                                'terjual' => $terjual,
                                'tersedia' => $tersedia,
                                'persen_label' => number_format($persenBaris, 1, ',', '.') . '%',
                                'persen_width' => min(100, max(0, $persenBaris)),
                                'is_active' => (bool) $tiket->is_active,
                                'gambar' => $imgSrc,
                                'edit_url' => route('admin.tiket.edit', $tiket),
                            ];
                        @endphp
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="py-3.5 px-5 text-slate-500 tabular-nums">{{ $no }}</td>
                            <td class="py-3.5 px-5">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-md bg-[#FFF3ED] text-[#D9531E] flex items-center justify-center shrink-0">
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z" />
                                            <path d="M13 5v2" stroke-dasharray="2 2" />
                                            <path d="M13 17v2" stroke-dasharray="2 2" />
                                            <path d="M13 11v2" stroke-dasharray="2 2" />
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="font-semibold text-slate-900 leading-tight">{{ $tiket->nama_tiket }}</div>
                                        <div class="text-[11px] text-slate-400 mt-0.5">Per orang</div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-5 font-semibold text-slate-900 whitespace-nowrap tabular-nums">Rp{{ number_format((float) $tiket->harga, 0, ',', '.') }}</td>
                            <td class="py-3.5 px-5 text-slate-600 tabular-nums">{{ $stokTotal > 0 ? number_format($stokTotal, 0, ',', '.') : '-' }}</td>
                            <td class="py-3.5 px-5 text-slate-600 tabular-nums">{{ number_format($terjual, 0, ',', '.') }}</td>
                            <td class="py-3.5 px-5 font-semibold text-[#D9531E] tabular-nums">{{ $stokTotal > 0 ? number_format($tersedia, 0, ',', '.') : '-' }}</td>
                            <td class="py-3.5 px-5 whitespace-nowrap">
                                @if ($tiket->is_active)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-600">
                                        <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1">
                                    <button type="button"
                                            data-detail="{{ base64_encode(json_encode($detailPayload)) }}"
                                            onclick="openDetailModalFromBtn(this)"
                                            title="Detail"
                                            aria-label="Detail {{ $tiket->nama_tiket }}"
                                            style="border: none; background: transparent; padding: 0; cursor: pointer;"
                                            class="inline-flex h-7 w-7 items-center justify-center rounded-md overflow-hidden hover:opacity-85 transition">
                                        <img src="{{ asset('images/admin/Tombol Detail.png') }}?v={{ filemtime(public_path('images/admin/Tombol Detail.png')) }}"
                                             alt="Detail"
                                             class="h-7 w-7 object-contain block">
                                    </button>
                                    <a href="{{ route('admin.tiket.edit', $tiket) }}"
                                       title="Edit"
                                       aria-label="Edit {{ $tiket->nama_tiket }}"
                                       style="border: none; background: transparent; padding: 0;"
                                       class="inline-flex h-7 w-7 items-center justify-center rounded-md overflow-hidden hover:opacity-85 transition">
                                        <img src="{{ asset('images/admin/Tombol Edit.png') }}?v={{ filemtime(public_path('images/admin/Tombol Edit.png')) }}"
                                             alt="Edit"
                                             class="h-7 w-7 object-contain block">
                                    </a>
                                    <button type="button"
                                            data-action="{{ route('admin.tiket.destroy', $tiket) }}"
                                            data-name="{{ $tiket->nama_tiket }}"
                                            data-sold="{{ $terjual }}"
                                            data-active="{{ $tiket->is_active ? '1' : '0' }}"
                                            onclick="openDeleteModalFromBtn(this)"
                                            title="Hapus"
                                            aria-label="Hapus {{ $tiket->nama_tiket }}"
                                            style="border: none; background: transparent; padding: 0; cursor: pointer;"
                                            class="inline-flex h-7 w-7 items-center justify-center rounded-md overflow-hidden hover:opacity-85 transition">
                                        <img src="{{ asset('images/admin/Tombol Hapus.png') }}?v={{ filemtime(public_path('images/admin/Tombol Hapus.png')) }}"
                                             alt="Hapus"
                                             class="h-7 w-7 object-contain block">
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="py-10 text-center text-slate-400">Belum ada data jenis tiket yang sesuai.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-4 px-5 py-3.5 border-t border-slate-100 text-xs text-slate-500">
            <div class="tabular-nums">Menampilkan {{ $firstItem }}–{{ $lastItem }} dari {{ $totalItems }} tiket</div>
            @if ($tikets->hasPages())
                <div class="flex items-center gap-1">
                    @foreach ($tikets->getUrlRange(1, $tikets->lastPage()) as $page => $url)
                        @if ($page == $tikets->currentPage())
                            <span class="inline-flex w-7 h-7 items-center justify-center rounded-md bg-[#D9531E] font-semibold text-white">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="inline-flex w-7 h-7 items-center justify-center rounded-md border border-slate-200 text-slate-600 hover:bg-slate-50">{{ $page }}</a>
                        @endif
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <div id="detailModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/45 p-4" onclick="if (event.target === this) closeDetailModal()">
        <div class="bg-white rounded-2xl max-w-xl w-full max-h-[90vh] overflow-y-auto p-6 shadow-2xl border border-slate-100">
            <div class="flex items-start justify-between gap-4 mb-4">
                <div>
                    <h3 class="text-lg font-bold text-slate-900">Detail Tiket</h3>
                    <p id="detailSubtitle" class="text-xs text-slate-500 mt-0.5">Informasi lengkap tiket.</p>
                </div>
                <button type="button"
                        onclick="closeDetailModal()"
                        style="border: none; background: transparent; padding: 0; cursor: pointer;"
                        class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-600">
                    ✕
                </button>
            </div>

            <div class="mb-4 rounded-2xl overflow-hidden bg-[#FFF4EE] border border-[#F8DFD2] h-40 flex flex-col items-center justify-center">
                <div id="detailPlaceholder" class="flex flex-col items-center justify-center text-[#D9531E] px-4 text-center">
                    <svg class="w-8 h-8 mb-1.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z" />
                        <path d="M13 5v2" stroke-dasharray="2 2" />
                        <path d="M13 17v2" stroke-dasharray="2 2" />
                        <path d="M13 11v2" stroke-dasharray="2 2" />
                    </svg>
                    <span class="text-xs font-medium">Gambar tiket</span>
                </div>
            </div>

            <div class="flex items-center gap-2.5 flex-wrap">
                <h4 id="detailNama" class="text-xl font-bold text-slate-900"></h4>
                <span id="detailStatus" class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold"></span>
            </div>
            <p id="detailHarga" class="text-base font-bold text-[#D9531E] mt-1 mb-4"></p>

            <div class="grid grid-cols-3 gap-3 mb-4">
                <div class="rounded-xl border border-slate-200 bg-white px-4 py-3">
                    <p class="text-[11px] font-medium text-slate-500">Total Stok</p>
                    <p id="detailTotalStok" class="text-2xl font-bold text-slate-900 mt-1">0</p>
                </div>
                <div class="rounded-xl border border-slate-200 bg-white px-4 py-3">
                    <p class="text-[11px] font-medium text-slate-500">Terjual</p>
                    <p id="detailTerjual" class="text-2xl font-bold text-[#D9531E] mt-1">0</p>
                </div>
                <div class="rounded-xl border border-slate-200 bg-white px-4 py-3">
                    <p class="text-[11px] font-medium text-slate-500">Tersedia</p>
                    <p id="detailTersedia" class="text-2xl font-bold text-emerald-600 mt-1">0</p>
                </div>
            </div>

            <div class="mb-5">
                <div class="flex items-center justify-between text-xs mb-1.5">
                    <span class="font-semibold text-slate-700">Tiket terjual</span>
                    <span id="detailProgressText" class="font-semibold text-[#D9531E]">0 dari 0 (0,0%)</span>
                </div>
                <div class="h-2 w-full rounded-full bg-slate-100 overflow-hidden">
                    <div id="detailProgressBar" class="h-full rounded-full bg-gradient-to-r from-[#D9531E] to-[#F28C52]" style="width: 0%;"></div>
                </div>
            </div>

            <div class="mb-4">
                <div class="text-xs font-semibold text-slate-800 mb-1">Deskripsi</div>
                <p id="detailDeskripsi" class="text-sm text-slate-600 leading-relaxed"></p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-3 border-t border-slate-100 text-sm">
                <div>
                    <div class="text-xs font-semibold text-slate-800 mb-2">Fasilitas</div>
                    <ul id="detailFasilitasList" class="space-y-1.5 text-xs text-slate-600"></ul>
                </div>
                <div>
                    <div class="text-xs font-semibold text-slate-800 mb-2">Ketentuan</div>
                    <ul id="detailKetentuanList" class="space-y-1.5 text-xs text-slate-600"></ul>
                </div>
            </div>

            <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-end gap-2.5">
                <button type="button" onclick="closeDetailModal()" class="px-4 py-2 rounded-xl border border-slate-200 bg-white text-sm font-medium text-slate-700 hover:bg-slate-50">Tutup</button>
                <a id="detailEditLink" href="#" class="px-4 py-2 rounded-xl bg-[#D9531E] hover:bg-[#b84315] text-white text-sm font-semibold">Edit Tiket</a>
            </div>
        </div>
    </div>

    <div id="deleteModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/45 p-4" onclick="if (event.target === this) closeDeleteModal()">
        <div class="bg-white rounded-2xl max-w-[460px] w-full p-6 shadow-2xl border border-slate-100 text-center">
            <div class="w-12 h-12 rounded-full bg-red-50 border border-red-100 text-red-600 flex items-center justify-center mx-auto mb-3">
                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 9v4" />
                    <path d="M12 17h.01" />
                    <path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z" />
                </svg>
            </div>

            <h3 class="text-lg font-bold text-slate-900">Hapus Tiket?</h3>
            <p class="text-sm text-slate-600 mt-1.5 leading-relaxed">
                <span id="deleteTicketName" class="font-semibold text-slate-900"></span> akan dihapus secara permanen dan tindakan ini tidak dapat dibatalkan.
            </p>

            <div id="deleteTxWarning" class="hidden mt-4 rounded-xl border border-amber-200 bg-amber-50 px-3.5 py-2.5 text-left text-xs text-amber-800 flex items-start gap-2">
                <span class="font-bold shrink-0 mt-0.5">⚠</span>
                <span id="deleteTxWarningText">Tiket ini sudah memiliki transaksi. Disarankan menonaktifkan tiket agar riwayat transaksi tetap tersimpan.</span>
            </div>

            <div class="mt-5 flex flex-wrap items-center justify-center gap-2.5">
                <button type="button"
                        onclick="closeDeleteModal()"
                        class="px-4 py-2 rounded-xl border border-slate-200 bg-white text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
                    Batal
                </button>

                <form id="deactivateForm" method="POST" action="" class="hidden m-0">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="is_active" value="0">
                    <button type="submit"
                            class="px-4 py-2 rounded-xl border border-amber-300 bg-amber-50 hover:bg-amber-100 text-sm font-semibold text-amber-800 transition">
                        Nonaktifkan Saja
                    </button>
                </form>

                <form id="deleteForm" method="POST" action="" class="m-0">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            style="border: none !important; outline: none !important; box-shadow: none !important; cursor: pointer;"
                            class="px-4 py-2 rounded-xl bg-red-600 hover:bg-red-700 text-white text-sm font-semibold transition">
                        Hapus Permanen
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const form = document.getElementById('tiketFilterForm');
            const input = document.getElementById('tiketSearchInput');
            if (!form || !input) return;

            let debounceTimer = null;
            input.addEventListener('input', function () {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(() => {
                    form.submit();
                }, 400);
            });
        })();

        function clearTiketSearch() {
            const form = document.getElementById('tiketFilterForm');
            const input = document.getElementById('tiketSearchInput');
            if (!form || !input) return;
            input.value = '';
            form.submit();
        }

        function formatIdNumber(val) { return Number(val || 0).toLocaleString('id-ID'); }
        function renderDetailList(ulId, items, type) {
            const ul = document.getElementById(ulId);
            ul.innerHTML = '';
            const list = Array.isArray(items) && items.length > 0 ? items : (type === 'fasilitas' ? ['Belum ada fasilitas tercatat.'] : ['Berlaku 1 hari pada tanggal kunjungan.']);
            list.forEach((text) => {
                const li = document.createElement('li');
                li.className = 'flex items-start gap-2';
                const icon = document.createElement('span');
                icon.className = type === 'fasilitas' ? 'text-[#D9531E] font-bold shrink-0' : 'text-slate-400 font-semibold shrink-0';
                icon.textContent = type === 'fasilitas' ? '✓' : 'ⓘ';
                const span = document.createElement('span');
                span.textContent = text;
                li.appendChild(icon); li.appendChild(span); ul.appendChild(li);
            });
        }
        function openDetailModalFromBtn(btn) {
            const data = JSON.parse(atob(btn.getAttribute('data-detail')));
            document.getElementById('detailNama').textContent = data.nama_tiket;
            document.getElementById('detailSubtitle').textContent = 'Informasi lengkap ' + data.nama_tiket + '.';
            document.getElementById('detailHarga').textContent = data.harga_label;
            document.getElementById('detailDeskripsi').textContent = data.deskripsi;
            document.getElementById('detailEditLink').href = data.edit_url;
            document.getElementById('detailTotalStok').textContent = formatIdNumber(data.stok_total);
            document.getElementById('detailTerjual').textContent = formatIdNumber(data.terjual);
            document.getElementById('detailTersedia').textContent = formatIdNumber(data.tersedia);
            document.getElementById('detailProgressText').textContent = `${formatIdNumber(data.terjual)} dari ${formatIdNumber(data.stok_total)} (${data.persen_label})`;
            document.getElementById('detailProgressBar').style.width = `${Number(data.persen_width || 0)}%`;
            const statusEl = document.getElementById('detailStatus');
            statusEl.innerHTML = data.is_active ? '<span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Aktif' : '<span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>Nonaktif';
            statusEl.className = data.is_active ? 'inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700' : 'inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-600';
            renderDetailList('detailFasilitasList', data.fasilitas_items, 'fasilitas');
            renderDetailList('detailKetentuanList', data.ketentuan_items, 'ketentuan');
            const modal = document.getElementById('detailModal');
            modal.classList.remove('hidden'); modal.classList.add('flex');
        }
        function closeDetailModal() { const m = document.getElementById('detailModal'); m.classList.add('hidden'); m.classList.remove('flex'); }
        function openDeleteModalFromBtn(btn) {
            const action = btn.getAttribute('data-action');
            const name = btn.getAttribute('data-name');
            const sold = Number(btn.getAttribute('data-sold') || 0);
            const isActive = btn.getAttribute('data-active') === '1';

            document.getElementById('deleteForm').action = action;
            document.getElementById('deleteTicketName').textContent = name;

            const warnEl = document.getElementById('deleteTxWarning');
            const warnTextEl = document.getElementById('deleteTxWarningText');
            const deactivateForm = document.getElementById('deactivateForm');

            const showWarning = sold > 0 || isActive;

            if (showWarning) {
                if (sold > 0 && isActive) {
                    warnTextEl.textContent = `Tiket ini sudah memiliki ${sold.toLocaleString('id-ID')} transaksi. Disarankan menonaktifkan tiket agar riwayat transaksi tetap tersimpan.`;
                } else if (sold > 0) {
                    warnTextEl.textContent = `Tiket ini sudah memiliki ${sold.toLocaleString('id-ID')} transaksi dan sudah nonaktif. Pertimbangkan tetap menyimpannya agar riwayat transaksi aman.`;
                } else {
                    warnTextEl.textContent = 'Tiket ini masih aktif. Disarankan menonaktifkan tiket jika ingin menyembunyikannya sementara tanpa menghapus data.';
                }
                warnEl.classList.remove('hidden');
            } else {
                warnEl.classList.add('hidden');
            }

            if (isActive) {
                deactivateForm.action = action.replace(/\/?$/, '/toggle-status');
                deactivateForm.classList.remove('hidden');
            } else {
                deactivateForm.classList.add('hidden');
            }

            const m = document.getElementById('deleteModal');
            m.classList.remove('hidden');
            m.classList.add('flex');
        }
        function closeDeleteModal() { const m = document.getElementById('deleteModal'); m.classList.add('hidden'); m.classList.remove('flex'); }
        document.addEventListener('keydown', (e) => { if (e.key === 'Escape') { closeDetailModal(); closeDeleteModal(); } });
    </script>
@endsection