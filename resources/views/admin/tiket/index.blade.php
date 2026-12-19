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

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-bold text-slate-900">Kelola Tiket</h2>
            <p class="text-sm text-slate-500 mt-0.5">Kelola jenis tiket, harga, dan ketersediaan tiket THE VILLAGE.</p>
        </div>
        <a href="{{ route('admin.tiket.create') }}"
           class="inline-flex items-center justify-center gap-2 bg-[#D9531E] hover:bg-[#b84315] text-white text-sm font-semibold px-4 py-2.5 rounded-xl shadow-sm transition">
            <span>+</span>
            <span>Tambah Tiket</span>
        </a>
    </div>

    @if (session('success'))
        <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 flex items-start justify-between gap-3 shadow-sm">
            <div>
                <p class="text-xs font-medium text-slate-500">Total Jenis Tiket</p>
                <p class="text-3xl font-bold text-slate-900 mt-2">{{ number_format($totalJenis, 0, ',', '.') }}</p>
                <p class="text-xs text-slate-400 mt-2">Jenis tiket terdaftar</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-[#FFF3ED] text-[#D9531E] flex items-center justify-center shrink-0">🎟️</div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 flex items-start justify-between gap-3 shadow-sm">
            <div>
                <p class="text-xs font-medium text-slate-500">Total Stok Tiket</p>
                <p class="text-3xl font-bold text-slate-900 mt-2">{{ number_format($totalStok, 0, ',', '.') }}</p>
                <p class="text-xs text-slate-400 mt-2">Akumulasi seluruh jenis</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-[#FFF3ED] text-[#D9531E] flex items-center justify-center shrink-0">📚</div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 flex items-start justify-between gap-3 shadow-sm">
            <div>
                <p class="text-xs font-medium text-slate-500">Tiket Terjual</p>
                <p class="text-3xl font-bold text-slate-900 mt-2">{{ number_format($tiketTerjualGlobal, 0, ',', '.') }}</p>
                <p class="text-xs text-slate-400 mt-2">{{ $persenTerjual }}% dari total stok</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-[#FFF3ED] text-[#D9531E] flex items-center justify-center shrink-0">🛒</div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 flex items-start justify-between gap-3 shadow-sm">
            <div>
                <p class="text-xs font-medium text-slate-500">Tiket Tersedia</p>
                <p class="text-3xl font-bold text-[#D9531E] mt-2">{{ number_format($tiketTersediaGlobal, 0, ',', '.') }}</p>
                <p class="text-xs text-slate-400 mt-2">Total stok - tiket terjual</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-[#FFF3ED] text-[#D9531E] flex items-center justify-center shrink-0">✓</div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
        <form method="GET" action="{{ route('admin.tiket.index') }}"
              class="flex flex-col sm:flex-row gap-3 sm:items-center justify-between px-6 py-4 border-b border-slate-100">
            <div class="flex flex-col sm:flex-row gap-3 w-full sm:w-auto flex-1">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama tiket..."
                       class="w-full sm:w-72 rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2 text-sm text-slate-700 focus:outline-none focus:border-[#D9531E] focus:bg-white">

                <select name="status" onchange="this.form.submit()"
                        class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm text-slate-700 focus:outline-none focus:border-[#D9531E]">
                    <option value="">Semua Status</option>
                    <option value="aktif" {{ request('status') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="nonaktif" {{ request('status') === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>

                @if(request()->filled('search') || request()->filled('status'))
                    <a href="{{ route('admin.tiket.index') }}" class="px-3 py-2 text-sm text-slate-500 hover:text-slate-700 self-center">Reset</a>
                @endif
            </div>
            <div class="text-xs text-slate-400 font-medium whitespace-nowrap">{{ $totalItems }} jenis tiket</div>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-100 bg-slate-50/60 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                        <th class="py-3.5 px-6 w-14">No.</th>
                        <th class="py-3.5 px-6">Nama Tiket</th>
                        <th class="py-3.5 px-6">Harga</th>
                        <th class="py-3.5 px-6">Total Stok</th>
                        <th class="py-3.5 px-6">Tiket Terjual</th>
                        <th class="py-3.5 px-6">Stok Tersedia</th>
                        <th class="py-3.5 px-6">Status</th>
                        <th class="py-3.5 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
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
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-4 px-6 text-slate-500">{{ $no }}</td>
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-lg bg-[#FFF3ED] text-[#D9531E] flex items-center justify-center shrink-0">🎟️</div>
                                    <div>
                                        <div class="font-semibold text-slate-900">{{ $tiket->nama_tiket }}</div>
                                        <div class="text-xs text-slate-400">Per orang</div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6 font-semibold text-slate-900 whitespace-nowrap">Rp{{ number_format((float) $tiket->harga, 0, ',', '.') }}</td>
                            <td class="py-4 px-6 text-slate-600">{{ $stokTotal > 0 ? number_format($stokTotal, 0, ',', '.') : '-' }}</td>
                            <td class="py-4 px-6 text-slate-600">{{ number_format($terjual, 0, ',', '.') }}</td>
                            <td class="py-4 px-6 font-semibold text-[#D9531E]">{{ $stokTotal > 0 ? number_format($tersedia, 0, ',', '.') : '-' }}</td>
                            <td class="py-4 px-6 whitespace-nowrap">
                                @if ($tiket->is_active)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-600">
                                        <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <button type="button" data-detail="{{ base64_encode(json_encode($detailPayload)) }}" onclick="openDetailModalFromBtn(this)" title="Detail"
                                            class="inline-flex w-8 h-8 items-center justify-center rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-100">👁️</button>
                                    <a href="{{ route('admin.tiket.edit', $tiket) }}" title="Edit"
                                       class="inline-flex w-8 h-8 items-center justify-center rounded-lg border border-slate-200 text-[#D9531E] hover:bg-[#FFF3ED]">✏️</a>
                                    <button type="button" data-action="{{ route('admin.tiket.destroy', $tiket) }}" data-name="{{ $tiket->nama_tiket }}" onclick="openDeleteModalFromBtn(this)" title="Hapus"
                                            class="inline-flex w-8 h-8 items-center justify-center rounded-lg border border-slate-200 text-red-600 hover:bg-red-50">🗑️</button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="py-12 text-center text-slate-400">Belum ada data jenis tiket yang sesuai.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-4 px-6 py-4 border-t border-slate-100 text-xs text-slate-500">
            <div>Menampilkan {{ $firstItem }}–{{ $lastItem }} dari {{ $totalItems }} tiket</div>
            @if ($tikets->hasPages())
                <div class="flex items-center gap-1">
                    @foreach ($tikets->getUrlRange(1, $tikets->lastPage()) as $page => $url)
                        @if ($page == $tikets->currentPage())
                            <span class="inline-flex w-8 h-8 items-center justify-center rounded-lg bg-[#D9531E] font-semibold text-white">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="inline-flex w-8 h-8 items-center justify-center rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50">{{ $page }}</a>
                        @endif
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <div id="detailModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/45 p-4" onclick="if (event.target === this) closeDetailModal()">
        <div class="bg-white rounded-2xl max-w-xl w-full max-h-[90vh] overflow-y-auto p-6 shadow-2xl">
            <div class="flex items-start justify-between gap-4 mb-4">
                <div>
                    <h3 class="text-lg font-bold text-slate-900">Detail Tiket</h3>
                    <p id="detailSubtitle" class="text-xs text-slate-500 mt-0.5">Informasi lengkap tiket.</p>
                </div>
                <button type="button" onclick="closeDetailModal()" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-400 hover:bg-slate-100">✕</button>
            </div>

            <div class="mb-4 rounded-2xl overflow-hidden bg-[#FFF4EE] border border-[#F8DFD2] h-40 flex flex-col items-center justify-center">
                <img id="detailImage" src="" alt="" class="w-full h-full object-cover hidden">
                <div id="detailPlaceholder" class="flex flex-col items-center justify-center text-[#D9531E]">
                    <span class="text-3xl mb-1">🎟️</span>
                    <span class="text-xs font-medium">Gambar tiket</span>
                </div>
            </div>

            <div class="flex items-center gap-2.5 flex-wrap">
                <h4 id="detailNama" class="text-xl font-bold text-slate-900"></h4>
                <span id="detailStatus" class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold"></span>
            </div>
            <p id="detailHarga" class="text-base font-bold text-[#D9531E] mt-1 mb-4"></p>

            <div class="grid grid-cols-3 gap-3 mb-4">
                <div class="rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-3">
                    <p class="text-[11px] font-medium text-slate-500">Total Stok</p>
                    <p id="detailTotalStok" class="text-2xl font-bold text-slate-900 mt-1">0</p>
                </div>
                <div class="rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-3">
                    <p class="text-[11px] font-medium text-slate-500">Terjual</p>
                    <p id="detailTerjual" class="text-2xl font-bold text-[#D9531E] mt-1">0</p>
                </div>
                <div class="rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-3">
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
                <button type="button" onclick="closeDetailModal()" class="px-4 py-2 rounded-xl border border-slate-200 text-sm font-medium text-slate-700 hover:bg-slate-50">Tutup</button>
                <a id="detailEditLink" href="#" class="px-4 py-2 rounded-xl bg-[#D9531E] hover:bg-[#b84315] text-white text-sm font-semibold">Edit Tiket</a>
            </div>
        </div>
    </div>

    <div id="deleteModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/45 p-4" onclick="if (event.target === this) closeDeleteModal()">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl text-center">
            <div class="w-12 h-12 rounded-full bg-red-50 text-red-600 flex items-center justify-center mx-auto mb-3 text-xl">⚠️</div>
            <h3 class="text-lg font-bold text-slate-900">Hapus Tiket?</h3>
            <p class="text-sm text-slate-600 mt-2"><span id="deleteTicketName" class="font-semibold text-slate-900"></span> akan dihapus secara permanen.</p>
            <form id="deleteForm" method="POST" action="" class="mt-6 flex items-center justify-center gap-3">
                @csrf @method('DELETE')
                <button type="button" onclick="closeDeleteModal()" class="px-4 py-2 rounded-xl border border-slate-200 text-sm font-medium text-slate-700">Batal</button>
                <button type="submit" class="px-4 py-2 rounded-xl bg-red-600 hover:bg-red-700 text-white text-sm font-semibold">Hapus Permanen</button>
            </form>
        </div>
    </div>

    <script>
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
            const imgEl = document.getElementById('detailImage');
            const phEl = document.getElementById('detailPlaceholder');
            if (data.gambar) { imgEl.src = data.gambar; imgEl.classList.remove('hidden'); phEl.classList.add('hidden'); }
            else { imgEl.classList.add('hidden'); phEl.classList.remove('hidden'); }
            renderDetailList('detailFasilitasList', data.fasilitas_items, 'fasilitas');
            renderDetailList('detailKetentuanList', data.ketentuan_items, 'ketentuan');
            const modal = document.getElementById('detailModal');
            modal.classList.remove('hidden'); modal.classList.add('flex');
        }
        function closeDetailModal() { const m = document.getElementById('detailModal'); m.classList.add('hidden'); m.classList.remove('flex'); }
        function openDeleteModalFromBtn(btn) {
            document.getElementById('deleteForm').action = btn.getAttribute('data-action');
            document.getElementById('deleteTicketName').textContent = btn.getAttribute('data-name');
            const m = document.getElementById('deleteModal'); m.classList.remove('hidden'); m.classList.add('flex');
        }
        function closeDeleteModal() { const m = document.getElementById('deleteModal'); m.classList.add('hidden'); m.classList.remove('flex'); }
        document.addEventListener('keydown', (e) => { if (e.key === 'Escape') { closeDetailModal(); closeDeleteModal(); } });
    </script>
@endsection