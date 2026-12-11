<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\ETiket;

class ETiketUserController extends Controller
{
    public function index()
    {
        $tickets = ETiket::with(['detail.pesanan', 'detail.tiket'])
            ->orderByDesc('eticket_id')
            ->get();

        return view('user.etiket-list', compact('tickets'));
    }

    public function show($kode_tiket)
    {
        $ticket = ETiket::with(['detail.pesanan', 'detail.tiket'])
            ->where('kode_tiket', $kode_tiket)
            ->firstOrFail();

        return view('user.etiket-list', ['tickets' => collect([$ticket])]);
    }
}