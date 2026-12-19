{{-- Sesuaikan nama layout dengan layout yang dipakai di admin.tiket.index --}}
@extends('layouts.admin')

@section('title', 'Pesanan - The Village')

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Daftar Pesanan</h1>
            <p class="text-sm text-gray-500">Pantau transaksi, status pembayaran, dan detail tiket pengunjung.</p>
        </div>
    </div>

    {{-- Filter --}}
    <form method="GET" action="{{ route('admin.pesanan.index') }}"
          class="grid grid-cols-1 gap-3 rounded-xl border border-gray-200 bg-white p-4 md:grid-cols-4">
        <input type="text" name="search" value="{{ request('search') }}"
               placeholder="Cari kode transaksi..."
               class="rounded-lg border-gray-300 text-sm">

        <select name="status" class="rounded-lg border-gray-300 text-sm">
            <option value="">Semua Status</option>
            <option value="berhasil" @selected(request('status') === 'berhasil')>Pembayaran Berhasil</option>
            <option value="pending" @selected(request('status') === 'pending')>Belum / Pending</option>
        </select>

        <input type="date" name="kunjungan" value="{{ request('kunjungan') }}"
               class="rounded-lg border-gray-300 text-sm">

        <div class="flex gap-2">
            <button type="submit"
                    class="flex-1 rounded-lg bg-orange-600 px-3 py-2 text-sm font-medium text-white hover:bg-orange-700">
                Filter
            </button>
            <a href="{{ route('admin.pesanan.index') }}"
               class="rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">
                Reset
            </a>
        </div>
    </form>

    {{-- Tabel Pesanan --}}
    <div class="overflow-x-auto rounded-xl border border-gray-200 bg-white">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-left text-xs font-semibold uppercase text-gray-500">
                <tr>
                    <th class="px-4 py-3">Kode Transaksi</th>
                    <th class="px-4 py-3">Pemesan</th>
                    <th class="px-4 py-3">Tgl Kunjungan</th>
                    <th class="px-4 py-3">Total Bayar</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($pesanans as $pesanan)
                    @php
                        $isLunas = ($pesanan->status_pesanan ?? '') === 'pembayaran_berhasil';
                        $pesananKey = $pesanan->pesanan_id ?? $pesanan->getKey();
                    @endphp
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 font-medium text-gray-900">
                            {{ $pesanan->kode_transaksi ?? '-' }}
                        </td>
                        <td class="px-4 py-3 text-gray-700">
                            {{ $pesanan->user->name ?? $pesanan->nama_pemesan ?? '-' }}
                        </td>
                        <td class="px-4 py-3 text-gray-600">
                            {{ $pesanan->tanggal_kunjungan ?? '-' }}
                        </td>
                        <td class="px-4 py-3 font-medium text-gray-900">
                            Rp{{ number_format((float) ($pesanan->total_pembayaran ?? 0), 0, ',', '.') }}
                        </td>
                        <td class="px-4 py-3">
                            @if ($isLunas)
                                <span class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-medium text-emerald-700">
                                    Berhasil
                                </span>
                            @else
                                <span class="rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-medium text-amber-700">
                                    {{ $pesanan->status_pesanan ?? 'Pending' }}
                                </span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.pesanan.show', $pesananKey) }}"
                               class="rounded-md border border-gray-300 px-2.5 py-1 text-xs font-medium text-gray-700 hover:bg-gray-50">
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                            Belum ada data pesanan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection