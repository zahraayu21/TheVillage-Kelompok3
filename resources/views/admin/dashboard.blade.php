@extends('layouts.admin')

@section('title', 'Dashboard')
@section('topbar_title', 'Dashboard')

@section('content')
    <div class="mb-6">
        <h2 class="text-xl font-bold text-slate-800">Dashboard</h2>
        <p class="text-sm text-slate-500">Ringkasan transaksi dan penjualan tiket The Village.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-white border border-slate-200 rounded-2xl p-5">
            <div class="text-sm text-slate-500">Pembayaran Berhasil</div>
            <div class="text-3xl font-extrabold text-[#D9531E] mt-2">{{ number_format($pembayaranBerhasil) }}</div>
        </div>
        <div class="bg-white border border-slate-200 rounded-2xl p-5">
            <div class="text-sm text-slate-500">Total Booking Tiket</div>
            <div class="text-3xl font-extrabold text-[#D9531E] mt-2">{{ number_format($totalBooking) }}</div>
        </div>
        <div class="bg-white border border-slate-200 rounded-2xl p-5">
            <div class="text-sm text-slate-500">Tiket Berlaku Hari Ini</div>
            <div class="text-3xl font-extrabold text-[#D9531E] mt-2">{{ number_format($tiketHariIni) }}</div>
        </div>
    </div>

    @php $maks = max($grafik->max('total'), 1); @endphp
    <div class="bg-white border border-slate-200 rounded-2xl p-6">
        <div class="font-semibold text-slate-800 mb-6">Tiket terjual, 7 hari terakhir</div>
        <div class="flex items-end justify-between gap-3" style="height: 180px;">
            @foreach ($grafik as $g)
                <div class="flex-1 flex flex-col items-center justify-end h-full">
                    <div class="text-xs font-semibold text-slate-600 mb-1">{{ $g['total'] }}</div>
                    <div class="w-full max-w-[48px] rounded-t-lg bg-[#D9531E]"
                         style="height: {{ max(($g['total'] / $maks) * 140, 4) }}px;"></div>
                    <div class="text-xs text-slate-500 mt-2">{{ $g['label'] }}</div>
                </div>
            @endforeach
        </div>
    </div>
@endsection