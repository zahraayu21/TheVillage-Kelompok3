<?php

namespace App\Http\Controllers;

use App\Models\Tiket;
use Illuminate\View\View;

class PemesananController extends Controller
{
    public function create(Tiket $tiket): View
    {
        abort_unless($tiket->is_active, 404);

        return view('pesanan.mulai', [
            'tiket' => $tiket,
        ]);
    }
}
