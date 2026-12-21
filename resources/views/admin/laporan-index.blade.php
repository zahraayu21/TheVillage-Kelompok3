@extends('layouts.admin')

@section('title', 'Laporan - The Village')
@section('page_title', 'Laporan')

@section('content')
@php
    $periode = request('periode', '7d');
    $dari = request('dari');
    $sampai = request('sampai');

    $grafikHarian = collect($grafikHarian ?? []);
    $maxBar = max(1, (int) ($grafikHarian->max('total') ?? 1));

    $exportParams = array_filter([
        'periode' => $periode,
        'dari' => $dari,
        'sampai' => $sampai,
    ], fn ($v) => filled($v));
@endphp

<style>
    .laporan-date-input {
        border: 0 !important;
        outline: none !important;
        box-shadow: none !important;
        background: transparent !important;
        font-family: inherit !important;
        font-size: 11px !important;
        font-weight: 500 !important;
        line-height: 1 !important;
        color: #334155 !important;
        font-variant-numeric: tabular-nums;
        -webkit-appearance: none;
        appearance: none;
    }
    .laporan-date-input::-webkit-datetime-edit,
    .laporan-date-input::-webkit-datetime-edit-fields-wrapper,
    .laporan-date-input::-webkit-datetime-edit-text,
    .laporan-date-input::-webkit-datetime-edit-month-field,
    .laporan-date-input::-webkit-datetime-edit-day-field,
    .laporan-date-input::-webkit-datetime-edit-year-field {
        font-family: inherit !important;
        font-size: 11px !important;
        font-weight: 500 !important;
        line-height: 1 !important;
        color: #334155 !important;
        padding: 0 !important;
    }
    .laporan-date-input::-webkit-calendar-picker-indicator {
        opacity: 0.55;
        cursor: pointer;
        width: 12px;
        height: 12px;
        margin-left: 2px;
        padding: 0;
    }
    .laporan-btn-reset {
        outline: none !important;
        box-shadow: none !important;
        -webkit-appearance: none;
        appearance: none;
    }
</style>

<div class="space-y-5">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <form method="GET" action="{{ route('admin.laporan.index') }}" id="filterLaporanForm" class="flex flex-wrap items-center gap-2">
            <span class="mr-1 text-xs font-medium text-slate-500">Periode</span>

            @php
                $presets = [
                    'today' => 'Hari ini',
                    '7d' => '7 hari',
                    '30d' => '30 hari',
                ];
            @endphp

            @foreach ($presets as $key => $label)
                @php $active = $periode === $key; @endphp
                <button type="submit"
                        name="periode"
                        value="{{ $key }}"
                        style="{{ $active ? 'border: 1px solid #D9531E; background-color: #D9531E; color: #ffffff;' : 'border: 1px solid #e2e8f0; background-color: #ffffff; color: #475569;' }}"
                        class="laporan-btn-reset h-8 rounded-full px-3.5 text-xs font-semibold transition cursor-pointer">
                    {{ $label }}
                </button>
            @endforeach

            <div style="border: 1px solid #e2e8f0; background-color: #ffffff;"
                 class="inline-flex h-8 items-center gap-1 rounded-full pl-3 pr-1 text-xs text-slate-600">
                <input type="date"
                       name="dari"
                       value="{{ $dari }}"
                       aria-label="Dari tanggal"
                       class="laporan-date-input w-[114px] px-0 py-0">
                <span class="text-slate-300">-</span>
                <input type="date"
                       name="sampai"
                       value="{{ $sampai }}"
                       aria-label="Sampai tanggal"
                       class="laporan-date-input w-[114px] px-0 py-0">
                <button type="submit"
                        name="periode"
                        value="custom"
                        style="border: none; background-color: #D9531E; color: #ffffff;"
                        class="laporan-btn-reset ml-0.5 h-6 rounded-full px-2.5 text-[11px] font-semibold transition hover:opacity-90 cursor-pointer">
                    Terapkan
                </button>
            </div>
        </form>

        <a href="{{ route('admin.laporan.export', $exportParams) }}"
           style="border: 1px solid rgba(217, 83, 30, 0.45); background-color: #ffffff; color: #D9531E;"
           class="inline-flex h-9 items-center justify-center rounded-xl px-4 text-xs font-semibold transition hover:bg-[#FFF4EE]">
            Ekspor CSV
        </a>
    </div>

    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
        <div class="flex min-h-[124px] flex-col justify-between rounded-2xl bg-[#D9531E] p-5 text-white shadow-sm">
            <p class="text-xs font-medium text-white/90">Pendapatan terverifikasi</p>
            <p class="mt-2 text-3xl font-bold tracking-tight tabular-nums">Rp{{ number_format((float) ($pendapatanTerverifikasi ?? 0), 0, ',', '.') }}</p>
            <p class="mt-3 text-[11px] text-white/80">Hanya transaksi SUCCESS</p>
        </div>

        <div class="flex min-h-[124px] flex-col justify-between rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
            <p class="text-xs font-medium text-slate-500">Transaksi SUCCESS</p>
            <p class="mt-2 text-3xl font-bold tracking-tight text-slate-900 tabular-nums">{{ number_format((int) ($transaksiSuccess ?? 0), 0, ',', '.') }}</p>
            <p class="mt-3 text-[11px] text-slate-400">Pada periode</p>
        </div>

        <div class="flex min-h-[124px] flex-col justify-between rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
            <p class="text-xs font-medium text-slate-500">Tiket terjual</p>
            <p class="mt-2 text-3xl font-bold tracking-tight text-slate-900 tabular-nums">{{ number_format((int) ($tiketTerjual ?? 0), 0, ',', '.') }}</p>
            <p class="mt-3 text-[11px] text-slate-400">Dari transaksi SUCCESS</p>
        </div>
    </div>

    <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
        <h2 class="text-sm font-bold text-slate-900">Penjualan per hari (tiket terverifikasi)</h2>
        @if ($grafikHarian->isNotEmpty())
            <div class="mt-6 flex h-44 items-end justify-around gap-3 px-2 sm:px-6">
                @foreach ($grafikHarian as $bar)
                    @php
                        $total = (int) ($bar['total'] ?? 0);
                        $heightPct = $total > 0 ? max(18, (int) round(($total / $maxBar) * 100)) : 8;
                    @endphp
                    <div class="flex h-full max-w-[64px] flex-1 flex-col items-center justify-end">
                        <span class="mb-1.5 text-[11px] font-semibold text-[#D9531E] tabular-nums">{{ number_format($total, 0, ',', '.') }}</span>
                        <div class="w-7 sm:w-9 rounded-md bg-gradient-to-t from-[#D9531E] to-[#F28C52] transition-all {{ $total === 0 ? 'opacity-70' : '' }}" style="height: {{ $heightPct }}%;"></div>
                        <span class="mt-2.5 text-[11px] text-slate-500">{{ $bar['label'] ?? '-' }}</span>
                    </div>
                @endforeach
            </div>
        @else
            <div class="mt-5 rounded-xl bg-slate-50 py-10 text-center text-xs text-slate-400">Belum ada data penjualan harian pada periode ini.</div>
        @endif
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-left text-xs sm:text-sm">
                <thead class="bg-slate-50/50 text-[10px] font-semibold uppercase tracking-wider text-slate-400">
                    <tr>
                        <th class="px-6 py-3.5">Jenis Tiket</th>
                        <th class="px-6 py-3.5">Tiket Terjual</th>
                        <th class="px-6 py-3.5">Pendapatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($rekapJenis as $item)
                        <tr class="transition hover:bg-slate-50/60">
                            <td class="px-6 py-3.5 font-semibold text-slate-900">{{ $item->nama_tiket }}</td>
                            <td class="px-6 py-3.5 text-slate-600 tabular-nums">{{ number_format((int) ($item->total_terjual ?? 0), 0, ',', '.') }}</td>
                            <td class="px-6 py-3.5 text-slate-700 tabular-nums">Rp{{ number_format((float) ($item->total_pendapatan ?? 0), 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="px-6 py-9 text-center text-xs text-slate-400">Belum ada rekap penjualan untuk periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection