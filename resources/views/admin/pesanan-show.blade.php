{{-- Sesuaikan nama layout agar sama dengan admin.tiket.index / admin.pesanan-index --}}
@extends('layouts.admin')

@section('title', 'Detail Pesanan - The Village')

@section('content')
@php
    $status = (string) ($pesanan->status_pesanan ?? 'pending');
    $isLunas = $status === 'pembayaran_berhasil';
    $details = $pesanan->details ?? collect();
    $eTikets = $pesanan->eTikets ?? ($pesanan->etikets ?? ($pesanan->e_tikets ?? collect()));
@endphp

<div class="space-y-6">
    {{-- Header --}}
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-3">
                <h1 class="text-2xl font-semibold text-gray-900">
                    Detail Pesanan {{ $pesanan->kode_transaksi ?? ('#' . ($pesanan->pesanan_id ?? $pesanan->getKey())) }}
                </h1>
                @if ($isLunas)
                    <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">
                        Pembayaran Berhasil
                    </span>
                @else
                    <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-800">
                        {{ str_replace('_', ' ', ucfirst($status)) }}
                    </span>
                @endif
            </div>
            <p class="mt-1 text-sm text-gray-500">
                Dibuat pada {{ optional($pesanan->created_at)->format('d M Y H:i') ?? '-' }}
            </p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('admin.pesanan.index') }}"
               class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                Kembali ke Daftar
            </a>
            <a href="{{ route('admin.validasi.index') }}"
               class="rounded-lg bg-orange-600 px-4 py-2 text-sm font-medium text-white hover:bg-orange-700">
                Buka Validasi QR
            </a>
        </div>
    </div>

    {{-- Ringkasan Pemesan, Pembayaran & Kunjungan --}}
    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
        <div class="rounded-xl border border-gray-200 bg-white p-5">
            <h2 class="text-xs font-semibold uppercase tracking-wider text-gray-400">Informasi Pemesan</h2>
            <dl class="mt-3 space-y-2 text-sm">
                <div class="flex justify-between gap-2">
                    <dt class="text-gray-500">Nama</dt>
                    <dd class="font-medium text-gray-900 text-right">
                        {{ $pesanan->user->name ?? $pesanan->nama_pemesan ?? '-' }}
                    </dd>
                </div>
                <div class="flex justify-between gap-2">
                    <dt class="text-gray-500">Email</dt>
                    <dd class="text-gray-700 text-right">
                        {{ $pesanan->user->email ?? $pesanan->email_pemesan ?? '-' }}
                    </dd>
                </div>
                <div class="flex justify-between gap-2">
                    <dt class="text-gray-500">No. HP</dt>
                    <dd class="text-gray-700 text-right">
                        {{ $pesanan->no_hp ?? $pesanan->telepon ?? ($pesanan->user->phone ?? '-') }}
                    </dd>
                </div>
            </dl>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-5">
            <h2 class="text-xs font-semibold uppercase tracking-wider text-gray-400">Status Pembayaran</h2>
            <dl class="mt-3 space-y-2 text-sm">
                <div class="flex justify-between gap-2">
                    <dt class="text-gray-500">Kode Transaksi</dt>
                    <dd class="font-mono text-xs font-semibold text-gray-900">
                        {{ $pesanan->kode_transaksi ?? '-' }}
                    </dd>
                </div>
                <div class="flex justify-between gap-2">
                    <dt class="text-gray-500">Metode</dt>
                    <dd class="text-gray-700">
                        {{ strtoupper($pesanan->metode_pembayaran ?? $pesanan->payment_type ?? 'Midtrans / Manual') }}
                    </dd>
                </div>
                <div class="flex justify-between gap-2">
                    <dt class="text-gray-500">Total Bayar</dt>
                    <dd class="font-semibold text-gray-900">
                        Rp{{ number_format((float) ($pesanan->total_pembayaran ?? 0), 0, ',', '.') }}
                    </dd>
                </div>
            </dl>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-5">
            <h2 class="text-xs font-semibold uppercase tracking-wider text-gray-400">Jadwal Kunjungan</h2>
            <dl class="mt-3 space-y-2 text-sm">
                <div class="flex justify-between gap-2">
                    <dt class="text-gray-500">Tanggal</dt>
                    <dd class="font-medium text-gray-900">
                        {{ $pesanan->tanggal_kunjungan ? \Carbon\Carbon::parse($pesanan->tanggal_kunjungan)->format('d M Y') : '-' }}
                    </dd>
                </div>
                <div class="flex justify-between gap-2">
                    <dt class="text-gray-500">Jumlah Item</dt>
                    <dd class="text-gray-700">{{ $details->sum('jumlah_tiket') ?: $details->count() }} tiket</dd>
                </div>
                <div class="flex justify-between gap-2">
                    <dt class="text-gray-500">ID Pesanan</dt>
                    <dd class="text-gray-700">{{ $pesanan->pesanan_id ?? $pesanan->getKey() }}</dd>
                </div>
            </dl>
        </div>
    </div>

    {{-- Rincian Tiket --}}
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white">
        <div class="border-b border-gray-200 px-5 py-4">
            <h2 class="text-base font-semibold text-gray-900">Rincian Tiket</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50 text-left text-xs font-semibold uppercase text-gray-500">
                    <tr>
                        <th class="px-5 py-3">Jenis Tiket</th>
                        <th class="px-5 py-3 text-right">Harga Satuan</th>
                        <th class="px-5 py-3 text-center">Jumlah</th>
                        <th class="px-5 py-3 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($details as $detail)
                        @php
                            $qty = (int) ($detail->jumlah_tiket ?? $detail->jumlah ?? 1);
                            $subtotal = (float) ($detail->subtotal ?? 0);
                            $hargaSatuan = (float) ($detail->harga_satuan ?? ($qty > 0 ? $subtotal / $qty : 0));
                        @endphp
                        <tr>
                            <td class="px-5 py-3.5 font-medium text-gray-900">
                                {{ $detail->tiket->nama_tiket ?? $detail->nama_tiket ?? 'Tiket' }}
                            </td>
                            <td class="px-5 py-3.5 text-right text-gray-700">
                                Rp{{ number_format($hargaSatuan, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-3.5 text-center text-gray-700">{{ $qty }}</td>
                            <td class="px-5 py-3.5 text-right font-semibold text-gray-900">
                                Rp{{ number_format($subtotal, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-6 text-center text-gray-500">
                                Tidak ada rincian item tiket.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Status E-Tiket & Validasi QR (jika relasi tersedia di model Pesanan) --}}
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white">
        <div class="flex items-center justify-between border-b border-gray-200 px-5 py-4">
            <div>
                <h2 class="text-base font-semibold text-gray-900">Status E-Tiket & Validasi QR</h2>
                <p class="text-xs text-gray-500">Pantau kode tiket yang diterbitkan dan status masuk di pintu.</p>
            </div>
            @if (!empty($pesanan->kode_transaksi))
                <a href="{{ route('admin.validasi.index', ['search' => $pesanan->kode_transaksi]) }}"
                   class="text-xs font-medium text-orange-600 hover:underline">
                    Cari di Validasi
                </a>
            @endif
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50 text-left text-xs font-semibold uppercase text-gray-500">
                    <tr>
                        <th class="px-5 py-3">Kode E-Tiket</th>
                        <th class="px-5 py-3">Tanggal Berlaku</th>
                        <th class="px-5 py-3">Status QR</th>
                        <th class="px-5 py-3">Waktu Validasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($eTikets as $tiketItem)
                        @php
                            $statusQr = strtolower((string) ($tiketItem->status ?? $tiketItem->status_validasi ?? 'belum_digunakan'));
                            $sudahMasuk = in_array($statusQr, ['digunakan', 'used', 'valid', 'validated', 'checked_in'], true)
                                || !empty($tiketItem->validated_at)
                                || !empty($tiketItem->used_at);
                        @endphp
                        <tr>
                            <td class="px-5 py-3.5 font-mono text-xs font-semibold text-gray-900">
                                {{ $tiketItem->kode_tiket ?? $tiketItem->kode_qr ?? '-' }}
                            </td>
                            <td class="px-5 py-3.5 text-gray-700">
                                {{ $tiketItem->tanggal_berlaku ?? ($pesanan->tanggal_kunjungan ?? '-') }}
                            </td>
                            <td class="px-5 py-3.5">
                                @if ($sudahMasuk)
                                    <span class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-medium text-emerald-700">
                                        Sudah Divalidasi
                                    </span>
                                @else
                                    <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-700">
                                        Belum Digunakan
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-gray-600">
                                {{ $tiketItem->validated_at ?? ($tiketItem->used_at ?? '-') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-6 text-center text-gray-500">
                                Data E-Tiket belum dimuat atau belum terbit. Jika relasi `eTikets` sudah ada di model `Pesanan`, tambahkan `eTikets` ke `with([...])` di `pesananShow()`.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection