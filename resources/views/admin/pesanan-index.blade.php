@extends('layouts.admin')

@section('title', 'Pesanan - The Village')
@section('page_title', 'Pesanan')

@section('content')
    <style>
        .pesanan-control {
            border: 1px solid #e2e8f0 !important;
            outline: none !important;
            box-shadow: none !important;
        }
        .pesanan-control:focus {
            border-color: #cbd5e1 !important;
        }
    </style>

    <div class="space-y-5">
        <div>
            <h2 class="text-[22px] leading-7 font-bold text-slate-900">Data pesanan</h2>
            <p class="mt-1 text-xs sm:text-[13px] text-slate-500">
                Kelola dan pantau seluruh transaksi pelanggan, periksa status pembayaran, serta lihat detail pesanan.
            </p>
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
            <form id="pesananFilterForm"
                  method="GET"
                  action="{{ route('admin.pesanan.index') }}"
                  class="flex flex-col lg:flex-row lg:items-center gap-2.5 px-5 py-4 border-b border-slate-100">
                <div class="relative min-w-0 flex-1">
                    <svg class="pointer-events-none absolute left-3 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-slate-400"
                         viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="7" />
                        <path d="m20 20-3.5-3.5" stroke-linecap="round" />
                    </svg>
                    <input id="pesananSearchInput"
                           type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Cari Kode transaksi, nama, email, atau No. HP"
                           autocomplete="off"
                           class="pesanan-control h-9 w-full rounded-lg bg-white pl-9 {{ request()->filled('search') ? 'pr-8' : 'pr-3.5' }} text-[13px] text-slate-700 placeholder:text-slate-400 transition">
                    @if (request()->filled('search'))
                        <button type="button"
                                onclick="clearPesananSearch()"
                                title="Hapus pencarian"
                                aria-label="Hapus pencarian"
                                style="border: none; background: transparent; padding: 0; cursor: pointer;"
                                class="absolute right-2.5 top-1/2 -translate-y-1/2 text-xs text-slate-400 hover:text-slate-600">
                            ✕
                        </button>
                    @endif
                </div>

                <div class="flex flex-wrap items-center gap-2 shrink-0">
                    <select name="status"
                            onchange="this.form.submit()"
                            aria-label="Status"
                            class="pesanan-control h-9 rounded-lg bg-white px-3 text-xs font-medium text-slate-700 transition cursor-pointer">
                        <option value="">Status</option>
                        <option value="menunggu" @selected(request('status') === 'menunggu')>Menunggu Pembayaran</option>
                        <option value="berhasil" @selected(request('status') === 'berhasil')>Pembayaran Berhasil</option>
                    </select>

                    <select name="jenis_tiket"
                            onchange="this.form.submit()"
                            aria-label="Jenis tiket"
                            class="pesanan-control h-9 rounded-lg bg-white px-3 text-xs font-medium text-slate-700 transition cursor-pointer">
                        <option value="">Jenis tiket</option>
                        @foreach ($jenisTikets ?? collect() as $jt)
                            @php $jtId = $jt->tiket_id ?? $jt->getKey(); @endphp
                            <option value="{{ $jtId }}" @selected((string) request('jenis_tiket') === (string) $jtId)>
                                {{ $jt->nama_tiket }}
                            </option>
                        @endforeach
                    </select>

                    <div class="relative">
                        <input type="date"
                               id="filter-kunjungan"
                               name="kunjungan"
                               value="{{ request('kunjungan') }}"
                               onchange="this.form.submit()"
                               class="peer sr-only"
                               aria-label="Kunjungan">

                        <button type="button"
                                onclick="const el = document.getElementById('filter-kunjungan'); if (el.showPicker) { el.showPicker(); } else { el.click(); }"
                                style="{{ request('kunjungan') ? 'border: 1px solid rgba(217, 83, 30, 0.45); color: #D9531E;' : 'border: 1px solid #e2e8f0; color: #334155;' }}"
                                class="inline-flex h-9 items-center gap-1.5 rounded-lg bg-white px-3 text-xs font-medium hover:bg-slate-50 transition cursor-pointer">
                            <span>
                                {{ request('kunjungan')
                                    ? \Carbon\Carbon::parse(request('kunjungan'))->locale('id')->translatedFormat('d M Y')
                                    : 'Kunjungan' }}
                            </span>
                            <svg class="h-3.5 w-3.5 text-slate-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.168l3.71-3.938a.75.75 0 1 1 1.08 1.04l-4.25 4.5a.75.75 0 0 1-1.08 0l-4.25-4.5a.75.75 0 0 1 .02-1.06Z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </div>

                    @if (request()->anyFilled(['search', 'status', 'jenis_tiket', 'kunjungan']))
                        <a href="{{ route('admin.pesanan.index') }}"
                           class="px-2 py-1.5 text-xs font-medium text-slate-500 hover:text-slate-800 transition">
                            Reset
                        </a>
                    @endif
                </div>
            </form>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-left">
                    <thead class="bg-slate-50/40 text-[10px] font-semibold uppercase tracking-wider text-slate-400">
                        <tr>
                            <th class="px-5 py-3">Kode Transaksi</th>
                            <th class="px-5 py-3">Pemesan</th>
                            <th class="px-5 py-3">Item</th>
                            <th class="px-5 py-3">Total</th>
                            <th class="px-5 py-3">Kunjungan</th>
                            <th class="px-5 py-3">Dibuat</th>
                            <th class="px-5 py-3">Status Pembayaran</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white text-[13px]">
                        @forelse ($pesanans as $pesanan)
                            @php
                                $details = $pesanan->relationLoaded('detailPesanans')
                                    ? ($pesanan->detailPesanans ?? collect())
                                    : ($pesanan->relationLoaded('details') ? ($pesanan->details ?? collect()) : collect());
                                $firstDetail = $details->first();
                                $jumlahItem = (int) ($details->sum('jumlah_tiket') ?: $details->sum('jumlah') ?: $details->sum('qty') ?: 0);
                                $namaItem = $firstDetail?->tiket?->nama_tiket ?? $firstDetail?->nama_tiket ?? 'Tiket';
                                $extraCount = max(0, $details->count() - 1);
                                $isLunas = $pesanan->status_pesanan === 'pembayaran_berhasil';
                                $pesananKey = $pesanan->pesanan_id ?? $pesanan->getKey();
                            @endphp
                            <tr class="transition hover:bg-slate-50/60">
                                <td class="px-5 py-3.5 font-semibold text-slate-900 whitespace-nowrap tabular-nums">
                                    {{ $pesanan->kode_transaksi }}
                                </td>
                                <td class="px-5 py-3.5 text-slate-600 whitespace-nowrap">
                                    {{ $pesanan->nama_pemesan ?? $pesanan->user->nama_lengkap ?? $pesanan->user->name ?? $pesanan->user->nama ?? '-' }}
                                </td>
                                <td class="px-5 py-3.5 text-slate-600 whitespace-nowrap">
                                    {{ $jumlahItem }} &times; {{ $namaItem }}
                                    @if ($extraCount > 0)
                                        <span class="text-xs text-slate-400">(+{{ $extraCount }})</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-slate-800 whitespace-nowrap tabular-nums">
                                    Rp{{ number_format((float) ($pesanan->total_pembayaran ?? 0), 0, ',', '.') }}
                                </td>
                                <td class="px-5 py-3.5 text-slate-600 whitespace-nowrap tabular-nums">
                                    {{ $pesanan->tanggal_kunjungan ? \Carbon\Carbon::parse($pesanan->tanggal_kunjungan)->locale('id')->translatedFormat('d M Y') : '-' }}
                                </td>
                                <td class="px-5 py-3.5 text-slate-600 whitespace-nowrap tabular-nums">
                                    {{ $pesanan->created_at ? \Carbon\Carbon::parse($pesanan->created_at)->locale('id')->translatedFormat('d M Y') : '-' }}
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    @if ($isLunas)
                                        <span class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-700">
                                            Pembayaran Berhasil
                                        </span>
                                    @else
                                        <span class="inline-flex items-center rounded-full bg-[#FFF3ED] px-2.5 py-0.5 text-[11px] font-semibold text-[#D9531E]">
                                            Menunggu Pembayaran
                                        </span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                    <a href="{{ route('admin.pesanan.show', $pesananKey) }}"
                                       class="text-xs font-semibold text-[#D9531E] hover:text-[#b84315] no-underline transition">
                                        Lihat
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-5 py-10 text-center text-xs text-slate-400">
                                    Belum ada data pesanan yang sesuai.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($pesanans->hasPages())
                <div class="border-t border-slate-100 px-5 py-3.5">
                    {{ $pesanans->links() }}
                </div>
            @endif
        </div>
    </div>

    <script>
        (function () {
            const form = document.getElementById('pesananFilterForm');
            const input = document.getElementById('pesananSearchInput');
            if (!form || !input) return;

            let debounceTimer = null;
            input.addEventListener('input', function () {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(() => form.submit(), 400);
            });
        })();

        function clearPesananSearch() {
            const form = document.getElementById('pesananFilterForm');
            const input = document.getElementById('pesananSearchInput');
            if (!form || !input) return;
            input.value = '';
            form.submit();
        }
    </script>
@endsection