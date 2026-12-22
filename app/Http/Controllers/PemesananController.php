<?php

namespace App\Http\Controllers;

use App\Models\Tiket;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Midtrans\Config;
use Midtrans\Snap;

class PemesananController extends Controller
{
    /**
     * Menampilkan detail tiket yang dipilih pengunjung.
     */
    public function create(Tiket $tiket): View
    {
        abort_unless($tiket->is_active, 404);

        return view('pesanan.mulai', [
            'tiket' => $tiket,
        ]);
    }

    /**
     * Menampilkan halaman checkout pesanan.
     */
    public function checkout(Pesanan $pesanan): View
    {
        abort_unless(
            (int) $pesanan->user_id === (int) auth()->id(),
            404
        );

        $pesanan->load('detailPesanans.tiket', 'pembayaran');

        return view('pesanan.checkout', [
            'pesanan' => $pesanan,
        ]);
    }

    /**
     * Membuat transaksi pembayaran melalui Midtrans.
     */
    public function bayar(Pesanan $pesanan): RedirectResponse
    {
        // Pastikan pesanan milik pengguna yang sedang login.
        abort_unless(
            (int) $pesanan->user_id === (int) auth()->id(),
            404
        );

        $pesanan->load(
            'pembayaran',
            'detailPesanans.tiket'
        );

        // Cegah pembayaran ulang jika sudah berhasil.
        if (
            $pesanan->status_pesanan === 'pembayaran_berhasil' ||
            $pesanan->pembayaran?->status_pembayaran === 'pembayaran_berhasil'
        ) {
            return redirect()
                ->route('pesanan.checkout', $pesanan->pesanan_id)
                ->with('error', 'Pesanan ini sudah dibayar.');
        }

        // Pastikan konfigurasi Midtrans tersedia.
        $serverKey = config('services.midtrans.server_key');
        $clientKey = config('services.midtrans.client_key');

        if (!$serverKey || !$clientKey) {
            return redirect()
                ->route('pesanan.checkout', $pesanan->pesanan_id)
                ->with('error', 'Konfigurasi pembayaran belum tersedia.');
        }

        // Konfigurasi Midtrans Sandbox.
        Config::$serverKey = $serverKey;
        Config::$clientKey = $clientKey;
        Config::$isProduction = (bool) config(
            'services.midtrans.is_production',
            false
        );
        Config::$isSanitized = true;
        Config::$is3ds = true;

        // Hitung total pembayaran.
        $grossAmount = (int) round(
            (float) $pesanan->total_pembayaran
        );

        if ($grossAmount < 1) {
            return redirect()
                ->route('pesanan.checkout', $pesanan->pesanan_id)
                ->with('error', 'Total pembayaran tidak valid.');
        }

        // Buat kode transaksi baru setiap percobaan pembayaran.
        // Panjang kode 24 karakter, mengikuti format kode awal.
        $orderId = 'TV-' .
            now()->format('YmdHis') .
            '-' .
            Str::upper(Str::random(6));

        // Siapkan item transaksi.
        $itemDetails = $pesanan->detailPesanans->map(
            function ($detail) {
                return [
                    'id' => (string) $detail->tiket_id,
                    'price' => (int) round(
                        (float) $detail->harga_satuan
                    ),
                    'quantity' => (int) $detail->jumlah_tiket,
                    'name' => $detail->tiket->nama_tiket
                        ?? 'Tiket The Village',
                ];
            }
        )->values()->all();

        $params = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => $grossAmount,
            ],

            'callbacks' => [
                'finish' => route('pesanan.berhasil', [
                    'pesanan' => $pesanan->pesanan_id,
                ]),
            ],

            // Aktifkan metode pembayaran QRIS.
            'enabled_payments' => [
                'other_qris',
            ],

            'customer_details' => [
                'first_name' => $pesanan->nama_pemesan,
                'email' => $pesanan->email_pemesan,
                'phone' => $pesanan->no_hp_pemesan,
            ],

            'item_details' => $itemDetails,
        ];

        try {
            // Buat transaksi Snap Midtrans.
            $transaction = Snap::createTransaction($params);

            // Pastikan respons Midtrans memiliki token dan URL.
            if (
                empty($transaction->token) ||
                empty($transaction->redirect_url)
            ) {
                throw new \Exception(
                    'Respons transaksi Midtrans tidak lengkap.'
                );
            }

            // Simpan kode transaksi terbaru.
            $pesanan->kode_transaksi = $orderId;
            $pesanan->save();

            // Simpan informasi pembayaran.
            $pesanan->pembayaran()->updateOrCreate(
                [],
                [
                    'metode_pembayaran' => 'QRIS',
                    'jumlah_bayar' => $grossAmount,
                    'status_pembayaran' => 'menunggu_pembayaran',
                    'snap_token' => $transaction->token,
                    'snap_redirect_url' => $transaction->redirect_url,
                ]
            );

            // Arahkan pengunjung ke halaman pembayaran Midtrans.
            return redirect()->away(
                $transaction->redirect_url
            );

        } catch (\Throwable $e) {
            // Simpan detail error ke laravel.log.
            report($e);

            return redirect()
                ->route('pesanan.checkout', $pesanan->pesanan_id)
                ->with(
                    'error',
                    'Gagal membuat transaksi. Silakan coba lagi.'
                );
        }
    }

    /**
     * Menangani callback Midtrans dan mengarahkan pengguna sesuai status pesanan.
     */
    public function berhasil(Pesanan $pesanan): RedirectResponse
    {
        abort_unless(
            (int) $pesanan->user_id === (int) auth()->id(),
            404
        );

        $pesanan->load('pembayaran');

        // Pastikan pembayaran sudah dikonfirmasi oleh Midtrans.
        if (
            $pesanan->status_pesanan !== 'pembayaran_berhasil' ||
            !$pesanan->pembayaran ||
            $pesanan->pembayaran->status_pembayaran !== 'pembayaran_berhasil'
        ) {
            return redirect()
                ->route('pesanan.checkout', $pesanan->pesanan_id)
                ->with(
                    'error',
                    'Pembayaran belum terkonfirmasi oleh Midtrans. Silakan tunggu beberapa saat lalu muat ulang.'
                );
        }

        return redirect()->route('pesanan.e-tiket', [
            'pesanan' => $pesanan->pesanan_id,
        ]);
    }

    /**
     * Menyimpan pilihan tiket sementara ke session.
     */
    public function simpanPilihan(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal_kunjungan' => [
                'required',
                'date',
                'after_or_equal:today',
            ],
            'items' => [
                'required',
                'array',
                'min:1',
            ],
            'items.*.dipilih' => [
                'nullable',
                'in:1',
            ],
            'items.*.jumlah' => [
                'nullable',
                'integer',
                'min:1',
            ],
        ], [
            'tanggal_kunjungan.required' =>
                'Tanggal kunjungan wajib dipilih.',
            'tanggal_kunjungan.after_or_equal' =>
                'Tanggal kunjungan tidak boleh sebelum hari ini.',
            'items.required' =>
                'Pilih tiket yang ingin dipesan.',
        ]);

        $newItems = [];

        foreach ($validated['items'] as $tiketId => $item) {
            if (($item['dipilih'] ?? null) !== '1') {
                continue;
            }

            $jumlah = $item['jumlah'] ?? null;

            if (!is_numeric($jumlah) || (int) $jumlah < 1) {
                return back()
                    ->withErrors([
                        'items' => 'Jumlah tiket minimal satu.',
                    ])
                    ->withInput();
            }

            $newItems[(int) $tiketId] = [
                'jumlah' => (int) $jumlah,
            ];
        }

        if (empty($newItems)) {
            return back()
                ->withErrors([
                    'items' => 'Pilih tiket yang ingin dipesan.',
                ])
                ->withInput();
        }

        // Gabungkan tiket baru dengan pilihan sebelumnya.
        $oldItems = session('pesanan_draft.items', []);
        $mergedItems = array_replace($oldItems, $newItems);

        // Periksa ketersediaan tiket.
        $ticketIds = array_map(
            'intval',
            array_keys($mergedItems)
        );

        $activeTicketIds = Tiket::query()
            ->where('is_active', true)
            ->whereIn('tiket_id', $ticketIds)
            ->pluck('tiket_id')
            ->map(fn ($id) => (int) $id)
            ->all();

        if (count($activeTicketIds) !== count($ticketIds)) {
            return back()
                ->withErrors([
                    'items' => 'Ada tiket yang sudah tidak tersedia.',
                ])
                ->withInput();
        }

        // Simpan pilihan sementara.
        session([
            'pesanan_draft' => [
                'tanggal_kunjungan' => $validated['tanggal_kunjungan'],
                'items' => $mergedItems,
            ],
        ]);

        return redirect()->route('pesanan.data');
    }

    /**
     * Menampilkan halaman Data Pesanan.
     */
    public function data(): View|RedirectResponse
    {
        $draft = session('pesanan_draft');

        if (!$draft || empty($draft['items'])) {
            return redirect()
                ->route('home')
                ->with('error', 'Silakan pilih tiket terlebih dahulu.');
        }

        $ticketIds = array_map(
            'intval',
            array_keys($draft['items'])
        );

        $selectedTickets = Tiket::query()
            ->where('is_active', true)
            ->whereIn('tiket_id', $ticketIds)
            ->get()
            ->keyBy('tiket_id');

        if ($selectedTickets->count() !== count($ticketIds)) {
            session()->forget('pesanan_draft');

            return redirect()
                ->route('home')
                ->with('error', 'Tiket yang dipilih sudah tidak tersedia.');
        }

        // Ambil tiket lain yang belum dipilih.
        $availableTickets = Tiket::query()
            ->where('is_active', true)
            ->whereNotIn('tiket_id', $ticketIds)
            ->orderBy('tiket_id')
            ->get();

        $user = auth()->user();

        return view('pesanan.data', [
            'pesananDraft' => $draft,
            'selectedTickets' => $selectedTickets,
            'availableTickets' => $availableTickets,
            'user' => $user,
        ]);
    }

    /**
     * Memvalidasi dan menyimpan pesanan ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        $draft = session('pesanan_draft');

        if (!$draft || empty($draft['items'])) {
            return redirect()
                ->route('home')
                ->with(
                    'error',
                    'Data pesanan tidak ditemukan. Silakan pilih tiket kembali.'
                );
        }

        // Validasi informasi pemesan.
        $validated = $request->validate([
            'nama_pemesan' => [
                'bail',
                'required',
                'string',
                'min:3',
                'max:255',
                'regex:/^[\pL\s]+$/u',
            ],
            'email_pemesan' => [
                'required',
                'email',
                'max:255',
            ],
            'no_hp_pemesan' => [
                'bail',
                'required',
                'string',
                'regex:/^[0-9]{10,15}$/',
            ],
            'alamat_pemesan' => [
                'bail',
                'required',
                'string',
                'min:10',
                'max:1000',
                'regex:/.*[\pL].*/u',
            ],
        ], [
            'nama_pemesan.required' =>
                'Nama lengkap wajib diisi.',
            'nama_pemesan.min' =>
                'Nama lengkap minimal 3 karakter.',
            'nama_pemesan.regex' =>
                'Nama hanya boleh berisi huruf dan spasi.',
            'email_pemesan.required' =>
                'Email wajib diisi.',
            'email_pemesan.email' =>
                'Format email tidak valid.',
            'no_hp_pemesan.required' =>
                'Nomor HP wajib diisi.',
            'no_hp_pemesan.regex' =>
                'Nomor HP harus berupa 10–15 digit angka.',
            'alamat_pemesan.required' =>
                'Alamat wajib diisi.',
            'alamat_pemesan.min' =>
                'Alamat minimal 10 karakter.',
            'alamat_pemesan.regex' =>
                'Alamat harus memuat keterangan berupa huruf.',
        ]);

        // Validasi ulang tanggal kunjungan dari session.
        $tanggalKunjungan = $draft['tanggal_kunjungan'] ?? null;

        $tanggalValidator = Validator::make(
            ['tanggal_kunjungan' => $tanggalKunjungan],
            [
                'tanggal_kunjungan' => [
                    'required',
                    'date',
                    'after_or_equal:today',
                ],
            ],
            [
                'tanggal_kunjungan.required' =>
                    'Tanggal kunjungan wajib dipilih.',
                'tanggal_kunjungan.after_or_equal' =>
                    'Tanggal kunjungan tidak boleh sebelum hari ini.',
            ]
        );

        if ($tanggalValidator->fails()) {
            return redirect()
                ->route('pesanan.data')
                ->withErrors($tanggalValidator)
                ->withInput();
        }

        // Ambil ulang data tiket dari database.
        $ticketIds = array_map(
            'intval',
            array_keys($draft['items'])
        );

        $selectedTickets = Tiket::query()
            ->where('is_active', true)
            ->whereIn('tiket_id', $ticketIds)
            ->get()
            ->keyBy('tiket_id');

        if ($selectedTickets->count() !== count($ticketIds)) {
            return redirect()
                ->route('home')
                ->with('error', 'Ada tiket yang sudah tidak tersedia.');
        }

        // Hitung subtotal setiap tiket.
        $details = [];
        $totalPembayaran = 0;

        foreach ($draft['items'] as $tiketId => $item) {
            $tiket = $selectedTickets->get((int) $tiketId);

            $jumlah = filter_var(
                $item['jumlah'] ?? null,
                FILTER_VALIDATE_INT
            );

            if ($jumlah === false || $jumlah < 1) {
                return redirect()
                    ->route('pesanan.data')
                    ->with('error', 'Jumlah tiket tidak valid.');
            }

            $harga = (float) $tiket->harga;
            $subtotal = round($harga * $jumlah, 2);

            $details[] = [
                'tiket_id' => $tiket->tiket_id,
                'jumlah_tiket' => $jumlah,
                'harga_satuan' => $harga,
                'subtotal' => $subtotal,
            ];

            $totalPembayaran += $subtotal;
        }

        // Simpan pesanan, detail, dan record pembayaran awal dalam satu transaksi.
        $pesanan = DB::transaction(function () use (
            $validated,
            $tanggalKunjungan,
            $details,
            $totalPembayaran
        ) {
            $pesanan = Pesanan::create([
                'kode_transaksi' =>
                    'TV-' .
                    now()->format('YmdHis') .
                    '-' .
                    Str::upper(Str::random(6)),

                'user_id' => auth()->id(),
                'nama_pemesan' => $validated['nama_pemesan'],
                'email_pemesan' => $validated['email_pemesan'],
                'no_hp_pemesan' => $validated['no_hp_pemesan'],
                'alamat_pemesan' => $validated['alamat_pemesan'],
                'tanggal_kunjungan' => $tanggalKunjungan,
                'total_pembayaran' => $totalPembayaran,
                'status_pesanan' => 'menunggu_pembayaran',
            ]);

            foreach ($details as $detail) {
                $pesanan->detailPesanans()->create($detail);
            }

            $pesanan->pembayaran()->create([
                'metode_pembayaran' => 'QRIS',
                'jumlah_bayar' => (int) round($totalPembayaran),
                'status_pembayaran' => 'menunggu_pembayaran',
            ]);

            return $pesanan;
        });

        // Muat relasi untuk halaman checkout.
        $pesanan->load('detailPesanans.tiket', 'pembayaran');

        // Hapus data draft setelah berhasil disimpan.
        session()->forget('pesanan_draft');

        return redirect()->route('pesanan.checkout', [
            'pesanan' => $pesanan->pesanan_id,
        ]);
    }
}