<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Barryvdh\DomPDF\Facade\Pdf;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;

class ETiketController extends Controller
{
    public function index(Request $request, int $pesanan): View
    {
        $pesanan = $this->ambilPesanan($request, $pesanan);

        $this->buatQRCode($pesanan);

        return view('pesanan.e-tiket', compact('pesanan'));
    }

    public function download(Request $request, int $pesanan)
    {
        $pesanan = $this->ambilPesanan($request, $pesanan);

        $this->buatQRCode($pesanan);

        $pdf = Pdf::loadView(
            'pesanan.e-tiket-pdf',
            compact('pesanan')
        )->setPaper('a4', 'portrait');

        return $pdf->download(
            'E-Tiket-' . $pesanan->kode_transaksi . '.pdf'
        );
    }

    private function ambilPesanan(Request $request, int $pesanan): Pesanan
    {
        $pesanan = Pesanan::with([
            'pembayaran',
            'detailPesanans.tiket',
            'detailPesanans.eTikets',
        ])
        ->where('pesanan_id', $pesanan)
        ->where('user_id', $request->user()->user_id)
        ->where('status_pesanan', 'pembayaran_berhasil')
        ->firstOrFail();

        abort_unless(
            $pesanan->pembayaran?->status_pembayaran === 'pembayaran_berhasil',
            403
        );

        return $pesanan;
    }

    private function buatQRCode(Pesanan $pesanan): void
    {
        $writer = new Writer(
            new ImageRenderer(
                new RendererStyle(250),
                new SvgImageBackEnd()
            )
        );

        foreach ($pesanan->detailPesanans as $detail) {
            foreach ($detail->eTikets as $eticket) {
                $eticket->qr_svg = $writer->writeString(
                    $eticket->qr_code_token
                );
            }
        }
    }
}
