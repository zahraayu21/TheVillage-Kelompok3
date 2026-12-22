<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FaqController extends Controller
{
    public function index(Request $request): View
    {
        $kategoriAktif = $request->query('kategori', 'Semua');
        $kategoriTersedia = [
            'Semua',
            'Tiket',
            'Jam Operasional',
            'Lokasi',
            'Kunjungan',
            'Informasi Umum',
        ];
        $kataKunci = $request->query('q', '');

        if (! is_string($kategoriAktif) || ! in_array($kategoriAktif, $kategoriTersedia, true)) {
            $kategoriAktif = 'Semua';
        }

        if (! is_string($kataKunci)) {
            $kataKunci = '';
        }

        $kataKunci = trim($kataKunci);

        $faqs = Faq::query()
            ->when(
                $kategoriAktif !== 'Semua',
                function (Builder $query) use ($kategoriAktif): void {
                    $query->where('kategori', $kategoriAktif);
                },
            )
            ->when(
                $kataKunci !== '',
                function (Builder $query) use ($kataKunci): void {
                    $query->where(function (Builder $query) use ($kataKunci): void {
                        $query->where('pertanyaan', 'like', '%'.$kataKunci.'%')
                            ->orWhere('jawaban', 'like', '%'.$kataKunci.'%');
                    });
                },
            )
            ->orderBy('urutan')
            ->get();

        return view('faq.public', [
            'faqs' => $faqs,
            'kategoriAktif' => $kategoriAktif,
            'kategoriTersedia' => $kategoriTersedia,
            'kataKunci' => $kataKunci,
        ]);
        
    }
}
