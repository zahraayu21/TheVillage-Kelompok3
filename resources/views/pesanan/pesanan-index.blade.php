@extends('layouts.admin')

@section('title', 'Pesanan')
@section('page_title', 'Pesanan')

@section('content')
    <div class="space-y-6">
        <div>
            <h2 class="text-2xl font-bold text-slate-900">Data pesanan</h2>
            <p class="mt-0.5 text-sm text-slate-500">
                Kelola dan pantau seluruh transaksi pelanggan, periksa status pembayaran, serta lihat detail pesanan.
            </p>
        </div>

        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
            <form method="GET" action="{{ route('admin.pesanan.index') }}"
                  class="mb-5 flex flex-wrap items-center gap-2.5">
                <div class="relative min-w-[260px] flex-1">
                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Cari Kode transaksi, nama, email, atau No. HP"
                           class="w-full rounded-full border border-slate-200 bg-white py-2 pl-4 pr-4 text-sm text-slate-700 placeholder:text-slate-400 focus:border-[#D9531E] focus:outline-none">
                </div>

                <select name="status"
                        onchange="this.form.submit()"
                        class="rounded-full border border-slate-200 bg-white px-4 py-2 text-xs font-medium text-slate-700 focus:border-[#D9531E] focus:outline-none">
                    <option value="">Status</option>
                    <option value="menunggu" @selected(request('status') === 'menunggu')>Menunggu Pembayaran</option>
                    <option value="berhasil" @selected(request('status') === 'berhasil')>Pembayaran Berhasil</option>
                </select>

                <select name="jenis_tiket"
                        onchange="this.form.submit()"
                        class="rounded-full border border-slate-200 bg-white px-4 py-2 text-xs font-medium text-slate-700 focus:border-[#D9531E] focus:outline-none">
                    <option value="">Jenis tiket</option>
                    @foreach ($jenisTikets as $jt)
                        <option value="{{ $jt->tiket_id ?? $jt->getKey() }}"
                                @selected((string) request('jenis_tiket') === (string) ($jt->tiket_id ?? $jt->getKey()))>
                            {{ $jt->nama_tiket }}
                        </option>
                    @endforeach
                </select>

                <input type="date"
                       name="kunjungan"
                       value="{{ request('kunjungan') }}"
                       onchange="this.form.submit()"
                       aria-label="Kunjungan"
                       class="rounded-full border border-slate-200 bg-white px-4 py-2 text-xs font-medium text-slate-700 focus:border-[#D9531E] focus:outline-none">

                @if (request()->anyFilled(['search', 'status', 'jenis_tiket', 'kunjungan']))
                    <a href="{{ route('admin.pesanan.index') }}"
                       class="px-3 py-2 text-xs font-medium text-slate-500 hover:text-slate-800">
                        Reset
                    </a>
                @endif
            </form>

            <div class="overflow-x-auto rounded-xl border border-slate-100">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50/70 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                        <tr>
                            <th class="px-5 py-3.5">Kode Transaksi</th>
                            <th class="px-5 py-3.5">Pemesan</th>
                            <th class="px-5 py-3.5">Item</th>
                            <th class="px-5 py-3.5">Total</th>
                            <th class="px-5 py-3.5">Kunjungan</th>
                            <th class="px-5 py-3.5">Dibuat</th>
                            <th class="px-5 py-3.5">Status Pembayaran</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($pesanans as $pesanan)
                            @php
                                $details = $pesanan->details ?? collect();
                                $firstDetail = $details->first();
                                $jumlahItem = (int) ($firstDetail->jumlah_tiket ?? $details->sum('jumlah_tiket') ?? 0);
                                $namaItem = $firstDetail?->tiket?->nama_tiket ?? 'Tiket';
                                $extraCount = max(0, $details->count() - 1);
                                $isLunas = $pesanan->status_pesanan === 'pembayaran_berhasil';
                                $pesananKey = $pesanan->pesanan_id ?? $pesanan->getKey();
                            @endphp
                            <tr class="hover:bg-slate-50/60">
                                <td class="px-5 py-4 font-semibold text-slate-900 whitespace-nowrap">
                                    {{ $pesanan->kode_transaksi }}
                                </td>
                                <td class="px-5 py-4 text-slate-600 whitespace-nowrap">
                                    {{ $pesanan->user->name ?? $pesanan->user->nama ?? '-' }}
                                </td>
                                <td class="px-5 py-4 text-slate-600 whitespace-nowrap">
                                    {{ $jumlahItem }} × {{ $namaItem }}
                                    @if ($extraCount > 0)
                                        <span class="text-xs text-slate-400">(+{{ $extraCount }})</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-slate-800 whitespace-nowrap">
                                    Rp{{ number_format((float) ($pesanan->total_pembayaran ?? 0), 0, ',', '.') }}
                                </td>
                                <td class="px-5 py-4 text-slate-600 whitespace-nowrap">
                                    {{ $pesanan->tanggal_kunjungan ? \Carbon\Carbon::parse($pesanan->tanggal_kunjungan)->translatedFormat('d M Y') : '-' }}
                                </td>
                                <td class="px-5 py-4 text-slate-600 whitespace-nowrap">
                                    {{ $pesanan->created_at ? \Carbon\Carbon::parse($pesanan->created_at)->translatedFormat('d M Y') : '-' }}
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap">
                                    @if ($isLunas)
                                        <span class="inline-flex items-center rounded-full bg-emerald-50 px-3 py-1 text-xs font-medium text-emerald-700">
                                            Pembayaran Berhasil
                                        </span>
                                    @else
                                        <span class="inline-flex items-center rounded-full bg-orange-50 px-3 py-1 text-xs font-medium text-[#D9531E]">
                                            Menunggu Pembayaran
                                        </span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-right whitespace-nowrap">
                                    <a href="{{ route('admin.pesanan.show', $pesananKey) }}"
                                       class="font-semibold text-[#D9531E] hover:underline">
                                        Lihat
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-5 py-10 text-center text-slate-400">
                                    Belum ada data pesanan yang sesuai.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($pesanans->hasPages())
                <div class="mt-4">
                    {{ $pesanans->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection