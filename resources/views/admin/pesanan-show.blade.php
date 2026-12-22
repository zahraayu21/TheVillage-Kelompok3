@extends('layouts.admin')

@section('title', 'Detail Pesanan - The Village')
@section('page_title', 'Detail Pesanan')

@section('content')
    @php
        $user = $pesanan->user;
        $pembayaran = $pesanan->relationLoaded('pembayaran') ? $pesanan->pembayaran : null;
        $details = $pesanan->relationLoaded('detailPesanans')
            ? ($pesanan->detailPesanans ?? collect())
            : ($pesanan->relationLoaded('details') ? ($pesanan->details ?? collect()) : collect());

        $namaPemesan = $pesanan->nama_pemesan ?? $user->nama_lengkap ?? $user->name ?? $user->nama ?? '-';
        $emailPemesan = $pesanan->email_pemesan ?? $user->email ?? '-';
        $hpPemesan = $pesanan->no_hp_pemesan ?? $user->no_telepon ?? $user->no_hp ?? $user->telepon ?? $user->phone ?? '-';
        $alamatPemesan = $pesanan->alamat_pemesan ?? $user->alamat ?? $user->address ?? '-';

        $isLunas = $pesanan->status_pesanan === 'pembayaran_berhasil';
        $statusLabel = $isLunas ? 'Pembayaran Berhasil' : 'Menunggu Pembayaran';

        $metodeBayar = $pembayaran->metode_pembayaran
            ?? $pembayaran->metode
            ?? $pembayaran->payment_type
            ?? $pesanan->metode_pembayaran
            ?? null;

        $statusBayar = $pembayaran->status_pembayaran
            ?? $pembayaran->status
            ?? null;

        $totalBayar = (float) ($pembayaran->jumlah_bayar ?? $pembayaran->total_bayar ?? $pesanan->total_pembayaran ?? 0);

        $tanggalDibuat = $pesanan->created_at
            ? \Carbon\Carbon::parse($pesanan->created_at)->locale('id')->translatedFormat('d M Y (l)')
            : '-';

        $tanggalKunjungan = $pesanan->tanggal_kunjungan
            ? \Carbon\Carbon::parse($pesanan->tanggal_kunjungan)->locale('id')->translatedFormat('d M Y (l)')
            : '-';

        $firstETiket = $details
            ->map(function ($d) {
                if ($d->relationLoaded('eTikets')) {
                    return $d->eTikets;
                }
                if ($d->relationLoaded('eTiket')) {
                    return $d->eTiket;
                }
                return null;
            })
            ->flatten()
            ->filter()
            ->first()
            ?? ($pesanan->relationLoaded('eTikets') ? $pesanan->eTikets->first() : null);

        $tiketUrl = $firstETiket && \Illuminate\Support\Facades\Route::has('tiket.show')
            ? route('tiket.show', $firstETiket->getKey())
            : (\Illuminate\Support\Facades\Route::has('admin.pesanan.index')
                ? route('admin.pesanan.index', ['search' => $pesanan->kode_transaksi])
                : '#');
    @endphp

    <div class="space-y-6">
        <div class="flex items-center gap-2 text-xs font-medium">
            <a href="{{ route('admin.pesanan.index') }}" class="text-[#D9531E] hover:underline">
                &larr; Pesanan
            </a>
            <span class="text-slate-300">/</span>
            <span class="font-semibold text-slate-800">{{ $pesanan->kode_transaksi }}</span>
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12 items-start">
            <div class="space-y-6 lg:col-span-7">
                <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm">
                    <h2 class="text-base font-bold text-slate-900 mb-4">Informasi pemesan</h2>

                    <dl class="space-y-3 text-sm">
                        <div class="grid grid-cols-3 gap-4">
                            <dt class="text-slate-400">Nama lengkap</dt>
                            <dd class="col-span-2 font-semibold text-slate-900">{{ $namaPemesan }}</dd>
                        </div>
                        <div class="grid grid-cols-3 gap-4">
                            <dt class="text-slate-400">Email</dt>
                            <dd class="col-span-2 font-medium text-slate-800">{{ $emailPemesan }}</dd>
                        </div>
                        <div class="grid grid-cols-3 gap-4">
                            <dt class="text-slate-400">No. HP / WA</dt>
                            <dd class="col-span-2 font-medium text-slate-800">{{ $hpPemesan }}</dd>
                        </div>
                        <div class="grid grid-cols-3 gap-4">
                            <dt class="text-slate-400">Alamat</dt>
                            <dd class="col-span-2 font-medium text-slate-800">{{ $alamatPemesan }}</dd>
                        </div>
                    </dl>
                </div>

                <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm">
                    <h2 class="text-base font-bold text-slate-900 mb-4">Rincian pesanan</h2>

                    <div class="space-y-3 text-sm">
                        @forelse ($details as $detail)
                            @php
                                $namaTiket = $detail->tiket->nama_tiket ?? $detail->nama_tiket ?? 'Tiket';
                                $jumlah = (int) ($detail->jumlah_tiket ?? $detail->jumlah ?? $detail->qty ?? 1);
                                $subtotal = (float) ($detail->subtotal ?? (($detail->tiket->harga ?? 0) * $jumlah));
                            @endphp
                            <div class="flex items-center justify-between gap-4">
                                <span class="text-slate-500">{{ $namaTiket }} &middot; {{ $jumlah }} orang</span>
                                <span class="font-semibold text-slate-900">
                                    Rp{{ number_format($subtotal, 0, ',', '.') }}
                                </span>
                            </div>
                        @empty
                            <div class="flex items-center justify-between gap-4">
                                <span class="text-slate-400">Rincian item belum tersedia</span>
                                <span class="font-semibold text-slate-900">
                                    Rp{{ number_format($totalBayar, 0, ',', '.') }}
                                </span>
                            </div>
                        @endforelse

                        <div class="flex items-center justify-between gap-4 pt-1">
                            <span class="text-slate-400">Tanggal Dibuat</span>
                            <span class="font-semibold text-slate-800">{{ $tanggalDibuat }}</span>
                        </div>

                        <div class="flex items-center justify-between gap-4">
                            <span class="text-slate-400">Tanggal kunjungan</span>
                            <span class="font-semibold text-slate-800">{{ $tanggalKunjungan }}</span>
                        </div>

                        <div class="flex items-center justify-between gap-4 border-t border-slate-100 pt-4 mt-2">
                            <span class="font-bold text-slate-900">Total pembayaran</span>
                            <span class="text-lg font-bold text-[#D9531E]">
                                Rp{{ number_format($totalBayar, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-5">
                <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm">
                    <div class="flex items-center justify-between gap-3 mb-5">
                        <h2 class="text-base font-bold text-slate-900">Pembayaran</h2>

                        @if ($isLunas)
                            <span class="inline-flex items-center rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                                {{ $statusLabel }}
                            </span>
                        @else
                            <span class="inline-flex items-center rounded-full bg-orange-50 px-3 py-1 text-xs font-semibold text-[#D9531E]">
                                {{ $statusLabel }}
                            </span>
                        @endif
                    </div>

                    <dl class="space-y-3 text-sm">
                        <div class="grid grid-cols-3 gap-2">
                            <dt class="text-slate-400">Metode</dt>
                            <dd class="col-span-2 font-medium text-slate-700">
                                : {{ $metodeBayar ? strtoupper((string) $metodeBayar) : '' }}
                            </dd>
                        </div>
                        <div class="grid grid-cols-3 gap-2">
                            <dt class="text-slate-400">Total</dt>
                            <dd class="col-span-2 font-medium text-slate-700">
                                : {{ $totalBayar > 0 ? 'Rp' . number_format($totalBayar, 0, ',', '.') : '' }}
                            </dd>
                        </div>
                        <div class="grid grid-cols-3 gap-2">
                            <dt class="text-slate-400">Pembayaran</dt>
                            <dd class="col-span-2 font-medium text-slate-700">
                                : {{ $statusBayar ? ucwords(str_replace('_', ' ', (string) $statusBayar)) : '' }}
                            </dd>
                        </div>
                    </dl>

                    <div class="mt-6">
                        <a href="{{ $tiketUrl }}"
                           class="block w-full rounded-xl bg-[#E87A4D] hover:bg-[#D9531E] px-4 py-3 text-center text-sm font-semibold text-white transition">
                            Buka halaman Tiket
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection