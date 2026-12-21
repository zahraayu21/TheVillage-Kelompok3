<?php

namespace App\Http\Controllers;

use App\Models\AreaWisata;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicAreaWisataController extends Controller
{
    public function index(Request $request): View
    {
        $kategoriAktif = $request->query('kategori', 'Semua');
        $kategoriTersedia = ['Semua', 'Aktivitas', 'Edukasi', 'Rekreasi'];

        if (! is_string($kategoriAktif) || ! in_array($kategoriAktif, $kategoriTersedia, true)) {
            $kategoriAktif = 'Semua';
        }

        $areas = AreaWisata::query()
            ->where('status_operasional', 'tersedia')
            ->when(
                $kategoriAktif !== 'Semua',
                function (Builder $query) use ($kategoriAktif): void {
                    $query->where('kategori', $kategoriAktif);
                },
            )
            ->orderBy('area_id')
            ->get();

        return view('areawisata.public', [
            'areas' => $areas,
            'kategoriAktif' => $kategoriAktif,
            'kategoriTersedia' => $kategoriTersedia,
        ]);
    }
}
