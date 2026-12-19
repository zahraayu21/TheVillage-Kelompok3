<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Tiket Saya - The Village Purwokerto</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/the-village.css') }}">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
</head>
<body>
    <nav class="user-navbar">
        <a href="{{ route('home') }}" style="display: flex; align-items: center; gap: 12px; text-decoration: none; color: inherit;">
            <img src="{{ asset('images/logo-the-village.jpeg') }}" alt="Logo The Village" style="height: 38px; width: auto; border-radius: 50%; object-fit: cover;">
            <div>
                <div class="brand-title" style="font-size: 16px;">THE VILLAGE</div>
                <div class="brand-sub">Purwokerto</div>
            </div>
        </a>
        <div style="display: flex; align-items: center; gap: 14px;">
            <a href="{{ route('home') }}" class="btn-outline">Beranda</a>
        </div>
    </nav>

    <main class="user-container">
        <h1 class="page-title">E-Tiket Kunjungan Saya</h1>
        <p class="page-subtitle">Tunjukkan QR Code di bawah ini kepada petugas pintu masuk The Village Purwokerto.</p>

        @if ($tickets->isEmpty())
            <div class="card" style="text-align: center; padding: 48px 24px;">
                <p style="font-weight: 700; margin-bottom: 6px;">Belum ada E-Tiket aktif</p>
                <p style="font-size: 13px; color: var(--text-muted); margin-bottom: 20px;">Pesan tiket masuk terlebih dahulu untuk mendapatkan QR Code kunjungan.</p>
                <a href="{{ route('tiket.index') }}" class="btn-primary">Pesan Tiket Sekarang</a>
            </div>
        @else
            @foreach ($tickets as $ticket)
                <div class="eticket-card">
                    <div style="flex: 1;">
                        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 10px;">
                            <strong style="font-size: 16px; color: var(--primary);">{{ $ticket->kode_tiket }}</strong>
                            @if ($ticket->status_tiket === 'belum_digunakan')
                                <span class="badge badge-belum">Belum digunakan</span>
                            @elseif ($ticket->status_tiket === 'sudah_digunakan')
                                <span class="badge badge-sudah">Sudah Digunakan</span>
                            @else
                                <span class="badge badge-kedaluwarsa">Kedaluwarsa</span>
                            @endif
                        </div>

                        <h2 style="font-size: 18px; font-weight: 800; margin-bottom: 12px;">
                            {{ $ticket->detail->tiket->nama_tiket ?? 'Tiket Masuk The Village' }}
                        </h2>

                        <div class="info-row" style="grid-template-columns: 140px 1fr; padding: 4px 0;">
                            <span>Nama Pengunjung</span>
                            <span>{{ $ticket->nama_pemilik }}</span>
                        </div>
                        <div class="info-row" style="grid-template-columns: 140px 1fr; padding: 4px 0;">
                            <span>Tanggal Berlaku</span>
                            <span>{{ \Carbon\Carbon::parse($ticket->tanggal_berlaku)->translatedFormat('d M Y') }}</span>
                        </div>
                        <div class="info-row" style="grid-template-columns: 140px 1fr; padding: 4px 0;">
                            <span>ID Transaksi</span>
                            <span>{{ $ticket->detail->pesanan->kode_transaksi ?? '-' }}</span>
                        </div>
                    </div>

                    <div class="eticket-qr-box">
                        <div class="user-qr-code" data-qr="{{ $ticket->kode_tiket }}|{{ $ticket->qr_code_token }}"></div>
                        <span style="font-size: 11px; color: var(--text-muted); margin-top: 8px; font-weight: 600;">Scan di Pintu Masuk</span>
                    </div>
                </div>
            @endforeach
        @endif
    </main>

    <script>
        document.querySelectorAll('.user-qr-code').forEach(function (el) {
            new QRCode(el, {
                text: el.getAttribute('data-qr'),
                width: 120,
                height: 120,
                colorDark: '#111827',
                colorLight: '#ffffff',
                correctLevel: QRCode.CorrectLevel.H
            });
        });
    </script>
</body>
</html>