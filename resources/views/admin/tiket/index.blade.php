@extends('layouts.admin')

@section('title', 'Kelola Tiket')
@section('page_title', 'Kelola Tiket')

@section('content')
    {{-- Header Halaman --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-bold text-slate-900">Kelola Tiket</h2>
            <p class="text-sm text-slate-500 mt-0.5">Kelola jenis tiket, harga, fasilitas, dan status ketersediaan tiket The Village.</p>
        </div>
        <a href="{{ route('admin.tiket.create') }}"
           class="inline-flex items-center justify-center gap-2 bg-[#D9531E] hover:bg-[#b84315] text-white text-sm font-semibold px-4 py-2.5 rounded-xl shadow-sm transition">
            <span>+</span>
            <span>Tambah Tiket</span>
        </a>
    </div>

    {{-- Kartu Statistik Ringkas --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500">Total Jenis Tiket</p>
                <p class="text-3xl font-bold text-[#D9531E] mt-1">{{ $stats['total_jenis'] ?? $tikets->total() }}</p>
                <p class="text-xs text-slate-400 mt-1">Semua kategori tiket terdaftar</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-[#FFF3ED] text-[#D9531E] flex items-center justify-center text-lg">🎟️</div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500">Tiket Aktif</p>
                <p class="text-3xl font-bold text-emerald-600 mt-1">{{ $stats['total_aktif'] ?? 0 }}</p>
                <p class="text-xs text-slate-400 mt-1">Tampil di halaman pembelian user</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg">✅</div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500">Tiket Nonaktif</p>
                <p class="text-3xl font-bold text-slate-700 mt-1">{{ $stats['total_nonaktif'] ?? 0 }}</p>
                <p class="text-xs text-slate-400 mt-1">Disembunyikan sementara</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center text-lg">⏸️</div>
        </div>
    </div>

    {{-- Filter & Pencarian --}}
    <div class="bg-white rounded-2xl border border-slate-200 p-4 mb-6">
        <form method="GET" action="{{ route('admin.tiket.index') }}" class="flex flex-col sm:flex-row gap-3 items-center justify-between">
            <div class="flex flex-col sm:flex-row gap-3 w-full sm:w-auto flex-1">
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Cari nama tiket, deskripsi, atau fasilitas..."
                       class="w-full sm:w-80 rounded-xl border border-slate-200 px-3.5 py-2 text-sm focus:outline-none focus:border-[#D9531E]">

                <select name="status"
                        onchange="this.form.submit()"
                        class="rounded-xl border border-slate-200 px-3.5 py-2 text-sm text-slate-700 focus:outline-none focus:border-[#D9531E]">
                    <option value="">Semua Status</option>
                    <option value="aktif" {{ request('status') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="nonaktif" {{ request('status') === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>

                <button type="submit"
                        class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium transition">
                    Filter
                </button>

                @if(request()->filled('search') || request()->filled('status'))
                    <a href="{{ route('admin.tiket.index') }}"
                       class="px-3 py-2 text-sm text-slate-500 hover:text-slate-700">
                        Reset
                    </a>
                @endif
            </div>

            <div class="text-xs text-slate-400 font-medium">
                {{ $tikets->total() }} jenis tiket
            </div>
        </form>
    </div>

    {{-- Tabel Daftar Jenis Tiket --}}
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50/70 text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <th class="py-3.5 px-5 w-14">No</th>
                        <th class="py-3.5 px-5">Nama Tiket</th>
                        <th class="py-3.5 px-5">Harga</th>
                        <th class="py-3.5 px-5">Fasilitas Termasuk</th>
                        <th class="py-3.5 px-5">Status</th>
                        <th class="py-3.5 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse ($tikets as $index => $tiket)
                        @php
                            $imgSrc = $tiket->gambar_url
                                ? (str_starts_with($tiket->gambar_url, 'http') ? $tiket->gambar_url : asset('storage/' . $tiket->gambar_url))
                                : null;
                            $detailPayload = [
                                'nama_tiket' => $tiket->nama_tiket,
                                'harga' => 'Rp' . number_format((float) $tiket->harga, 0, ',', '.'),
                                'deskripsi' => $tiket->deskripsi_singkat,
                                'fasilitas' => $tiket->fasilitas_termasuk,
                                'is_active' => (bool) $tiket->is_active,
                                'gambar' => $imgSrc,
                                'edit_url' => route('admin.tiket.edit', $tiket),
                            ];
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-4 px-5 text-slate-500">{{ $tikets->firstItem() + $index }}</td>
                            <td class="py-4 px-5">
                                <div class="flex items-center gap-3.5">
                                    @if ($imgSrc)
                                        <img src="{{ $imgSrc }}" alt="{{ $tiket->nama_tiket }}"
                                             class="w-12 h-12 rounded-xl object-cover border border-slate-200 shrink-0">
                                    @else
                                        <div class="w-12 h-12 rounded-xl bg-[#FFF3ED] text-[#D9531E] flex items-center justify-center font-bold shrink-0">
                                            🎟️
                                        </div>
                                    @endif
                                    <div>
                                        <div class="font-semibold text-slate-900">{{ $tiket->nama_tiket }}</div>
                                        <div class="text-xs text-slate-500 line-clamp-1 max-w-xs">{{ $tiket->deskripsi_singkat }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-5 font-semibold text-slate-800 whitespace-nowrap">
                                Rp{{ number_format((float) $tiket->harga, 0, ',', '.') }}
                                <span class="block text-[11px] font-normal text-slate-400">per orang</span>
                            </td>
                            <td class="py-4 px-5 text-xs text-slate-600 max-w-xs">
                                <p class="line-clamp-2">{{ $tiket->fasilitas_termasuk }}</p>
                            </td>
                            <td class="py-4 px-5 whitespace-nowrap">
                                @if ($tiket->is_active)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-600">
                                        <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                        Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <button type="button"
                                            data-detail="{{ base64_encode(json_encode($detailPayload)) }}"
                                            onclick="openDetailModalFromBtn(this)"
                                            title="Detail"
                                            class="p-2 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-100 transition">
                                        👁️
                                    </button>

                                    <a href="{{ route('admin.tiket.edit', $tiket) }}"
                                       title="Edit"
                                       class="p-2 rounded-lg border border-amber-200 bg-amber-50/60 text-amber-700 hover:bg-amber-100 transition">
                                        ✏️
                                    </a>

                                    <button type="button"
                                            data-action="{{ route('admin.tiket.destroy', $tiket) }}"
                                            data-name="{{ $tiket->nama_tiket }}"
                                            onclick="openDeleteModalFromBtn(this)"
                                            title="Hapus"
                                            class="p-2 rounded-lg border border-red-200 bg-red-50/60 text-red-600 hover:bg-red-100 transition">
                                        🗑️
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-slate-400">
                                Belum ada data jenis tiket yang sesuai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($tikets->hasPages())
            <div class="px-5 py-4 border-t border-slate-100">
                {{ $tikets->links() }}
            </div>
        @endif
    </div>

    {{-- Modal Detail Tiket --}}
    <div id="detailModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-4">
        <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-xl">
            <div class="flex items-start justify-between mb-4">
                <div>
                    <h3 class="text-lg font-bold text-slate-900">Detail Tiket</h3>
                    <p id="detailSubtitle" class="text-xs text-slate-500">Informasi lengkap jenis tiket</p>
                </div>
                <button type="button" onclick="closeDetailModal()" class="text-slate-400 hover:text-slate-600 text-lg">✕</button>
            </div>

            <div id="detailImageWrapper" class="mb-4 rounded-xl overflow-hidden bg-[#FFF3ED] h-44 flex items-center justify-center">
                <img id="detailImage" src="" alt="" class="w-full h-full object-cover hidden">
                <span id="detailPlaceholder" class="text-4xl">🎟️</span>
            </div>

            <div class="flex items-center justify-between mb-1">
                <h4 id="detailNama" class="text-lg font-bold text-slate-900"></h4>
                <span id="detailStatus" class="px-2.5 py-0.5 rounded-full text-xs font-semibold"></span>
            </div>
            <p id="detailHarga" class="text-base font-bold text-[#D9531E] mb-4"></p>

            <div class="space-y-3 text-sm border-t border-slate-100 pt-4">
                <div>
                    <div class="text-xs font-semibold text-slate-400 uppercase">Deskripsi</div>
                    <p id="detailDeskripsi" class="text-slate-700 mt-1"></p>
                </div>
                <div>
                    <div class="text-xs font-semibold text-slate-400 uppercase">Fasilitas Termasuk</div>
                    <p id="detailFasilitas" class="text-slate-700 mt-1 whitespace-pre-line"></p>
                </div>
            </div>

            <div class="mt-6 flex justify-end gap-2.5">
                <button type="button" onclick="closeDetailModal()"
                        class="px-4 py-2 rounded-xl border border-slate-200 text-sm font-medium text-slate-600 hover:bg-slate-50">
                    Tutup
                </button>
                <a id="detailEditLink" href="#"
                   class="px-4 py-2 rounded-xl bg-[#D9531E] hover:bg-[#b84315] text-white text-sm font-semibold">
                    Edit Tiket
                </a>
            </div>
        </div>
    </div>

    {{-- Modal Konfirmasi Hapus Tiket --}}
    <div id="deleteModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-4">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl text-center">
            <div class="w-12 h-12 rounded-full bg-red-50 text-red-600 flex items-center justify-center mx-auto mb-3 text-xl">
                ⚠️
            </div>
            <h3 class="text-lg font-bold text-slate-900">Hapus Tiket?</h3>
            <p class="text-sm text-slate-600 mt-2">
                <span id="deleteTicketName" class="font-semibold text-slate-900"></span> akan dihapus secara permanen dan tindakan ini tidak dapat dibatalkan.
            </p>

            <form id="deleteForm" method="POST" action="" class="mt-6 flex items-center justify-center gap-3">
                @csrf
                @method('DELETE')
                <button type="button" onclick="closeDeleteModal()"
                        class="px-4 py-2 rounded-xl border border-slate-200 text-sm font-medium text-slate-600 hover:bg-slate-50">
                    Batal
                </button>
                <button type="submit"
                        class="px-4 py-2 rounded-xl bg-red-600 hover:bg-red-700 text-white text-sm font-semibold">
                    Hapus Permanen
                </button>
            </form>
        </div>
    </div>

    <script>
        function openDetailModalFromBtn(btn) {
            const raw = atob(btn.getAttribute('data-detail'));
            const data = JSON.parse(raw);

            document.getElementById('detailNama').textContent = data.nama_tiket;
            document.getElementById('detailSubtitle').textContent = 'Informasi lengkap ' + data.nama_tiket;
            document.getElementById('detailHarga').textContent = data.harga + ' / orang';
            document.getElementById('detailDeskripsi').textContent = data.deskripsi;
            document.getElementById('detailFasilitas').textContent = data.fasilitas;
            document.getElementById('detailEditLink').href = data.edit_url;

            const statusEl = document.getElementById('detailStatus');
            if (data.is_active) {
                statusEl.textContent = 'AKTIF';
                statusEl.className = 'px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700';
            } else {
                statusEl.textContent = 'NONAKTIF';
                statusEl.className = 'px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-600';
            }

            const imgEl = document.getElementById('detailImage');
            const phEl = document.getElementById('detailPlaceholder');
            if (data.gambar) {
                imgEl.src = data.gambar;
                imgEl.classList.remove('hidden');
                phEl.classList.add('hidden');
            } else {
                imgEl.classList.add('hidden');
                phEl.classList.remove('hidden');
            }

            const modal = document.getElementById('detailModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeDetailModal() {
            const modal = document.getElementById('detailModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function openDeleteModalFromBtn(btn) {
            document.getElementById('deleteForm').action = btn.getAttribute('data-action');
            document.getElementById('deleteTicketName').textContent = btn.getAttribute('data-name');
            const modal = document.getElementById('deleteModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeDeleteModal() {
            const modal = document.getElementById('deleteModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>
@endsection
