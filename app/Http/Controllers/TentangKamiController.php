<?php

namespace App\Http\Controllers;

use App\Models\InformasiWisata;
use Illuminate\View\View;

class TentangKamiController extends Controller
{
    public function index(): View
    {
        return view('tentang-kami', [
            'informasi' => InformasiWisata::query()->first(),
        ]);
    }
}
