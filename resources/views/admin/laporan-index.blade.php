@extends('layouts.admin')

@section('title', 'Laporan - The Village')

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

<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <form method="GET" action="{{ route('admin.laporan.index') }}" id="filterLaporanForm" class="flex flex-wrap items-center gap-2">
            <span class="mr-1 text-sm font-medium text-slate-600">Periode</span>

            <button type="submit" name="periode" value="today"
                    class="rounded-full border px-4 py-1.5 text-xs font-medium transition {{ $periode === 'today' ? 'border-[#D94E1F] bg-[#D94E1F] text-white' : 'border-slate-200 bg-white text-slate-600 hover:bg-slate-50' }}">Hari ini</button>
            <button type="submit" name="periode" value="7d"
                    class="rounded-full border px-4 py-1.5 text-xs font-medium transition {{ $periode === '7d' ? 'border-[#D94E1F] bg-[#D94E1F] text-white' : 'border-slate-200 bg-white text-slate-600 hover:bg-slate-50' }}">7 hari</button>
            <button type="submit" name="periode" value="30d"
                    class="rounded-full border px-4 py-1.5 text-xs font-medium transition {{ $periode === '30d' ? 'border-[#D94E1F] bg-[#D94E1F] text-white' : 'border-slate-200 bg-white text-slate-600 hover:bg-slate-50' }}">30 hari</button>

            <div class="flex items-center gap-1.5 rounded-full border border-slate-200 bg-white px-3 py-1 text-xs text-slate-600">
                <input type="date" name="dari" value="{{ $dari }}" aria-label="Dari tanggal" class="border-0 bg-transparent p-0 text-xs text-slate-700 focus:ring-0">
                <span class="text-slate-400">–</span>
                <input type="date" name="sampai" value="{{ $sampai }}" aria-label="Sampai tanggal" class="border-0 bg-transparent p-0 text-xs text-slate-700 focus:ring-0">
                <button type="submit" name="periode" value="custom" class="ml-1 rounded-full bg-slate-900 px-2.5 py-0.5 text-[11px] font-medium text-white hover:bg-slate-800">Terapkan</button>
            </div>
        </form>

        <a href="{{ route('admin.laporan.export', $exportParams) }}"
           class="rounded-full border border-[#D94E1F] bg-white px-5 py-2 text-sm font-medium text-[#D94E1F] transition hover:bg-orange-50">Ekspor CSV</a>
    </div>

    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
        <div class="rounded-2xl bg-gradient-to-br from-[#E25822] to-[#C84312] p-6 text-white shadow-sm">
            <p class="text-xs font-medium text-orange-100">Pendapatan terverifikasi</p>
            <p class="mt-3 text-3xl font-bold tracking-tight">Rp{{ number_format((float) ($pendapatanTerverifikasi ?? 0), 0, ',', '.') }}</p>
            <p class="mt-4 text-xs text-orange-100/90">Hanya transaksi SUCCESS</p>
        </div>

        <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm">
            <p class="text-xs font-medium text-slate-500">Transaksi SUCCESS</p>
            <p class="mt-3 text-3xl font-bold tracking-tight text-slate-900">{{ number_format((int) ($transaksiSuccess ?? 0), 0, ',', '.') }}</p>
            <p class="mt-4 text-xs text-slate-400">Pada periode</p>
        </div>

        <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm">
            <p class="text-xs font-medium text-slate-500">Tiket terjual</p>
            <p class="mt-3 text-3xl font-bold tracking-tight text-slate-900">{{ number_format((int) ($tiketTerjual ?? 0), 0, ',', '.') }}</p>
            <p class="mt-4 text-xs text-slate-400">Dari transaksi SUCCESS</p>
        </div>
    </div>

    <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm">
        <h2 class="text-base font-semibold text-slate-900">Penjualan per hari (tiket terverifikasi)</h2>
        @if ($grafikHarian->isNotEmpty())
            <div class="mt-8 flex h-44 items-end justify-around gap-3 px-2 sm:px-8">
                @foreach ($grafikHarian as $bar)
                    @php
                        $total = (int) ($bar['total'] ?? 0);
                        $heightPct = $total > 0 ? max(18, (int) round(($total / $maxBar) * 100)) : 6;
                    @endphp
                    <div class="flex h-full flex-1 max-w-[72px] flex-col items-center justify-end">
                        <span class="mb-2 text-xs font-medium text-slate-600">{{ $total }}</span>
                        <div class="w-full rounded-xl bg-gradient-to-t from-[#D94E1F] to-[#F28C52]" style="height: {{ $heightPct }}%;"></div>
                        <span class="mt-3 text-xs text-slate-500">{{ $bar['label'] ?? '-' }}</span>
                    </div>
                @endforeach
            </div>
        @else
            <div class="mt-6 rounded-xl bg-slate-50 py-10 text-center text-sm text-slate-400">Belum ada data penjualan harian pada periode ini.</div>
        @endif
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-sm">
                <thead class="bg-slate-50/70 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                    <tr>
                        <th class="px-6 py-4">Jenis Tiket</th>
                        <th class="px-6 py-4">Tiket Terjual</th>
                        <th class="px-6 py-4">Pendapatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($rekapJenis as $item)
                        <tr class="hover:bg-slate-50/60">
                            <td class="px-6 py-4 font-semibold text-slate-900">{{ $item->nama_tiket }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ number_format((int) ($item->total_terjual ?? 0), 0, ',', '.') }}</td>
                            <td class="px-6 py-4 text-slate-700">Rp{{ number_format((float) ($item->total_pendapatan ?? 0), 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="px-6 py-8 text-center text-slate-400">Belum ada rekap penjualan untuk periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection