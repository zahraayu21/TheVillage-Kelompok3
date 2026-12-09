<?php

namespace App\Http\Controllers;

use App\Models\Tiket;
use Illuminate\View\View;

class TiketController extends Controller
{
    public function index(): View
    {
        return view('tiket.index', [
            'tikets' => Tiket::query()
                ->where('is_active', true)
                ->orderBy('tiket_id')
                ->get(),
        ]);
    }
}
