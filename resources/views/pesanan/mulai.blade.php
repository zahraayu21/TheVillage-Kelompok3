<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Tiket - The Village</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; color: #333; font-family: Arial, Helvetica, sans-serif; background: #fff; }
        a { color: inherit; text-decoration: none; }
        .navbar { display: flex; align-items: center; justify-content: space-between; gap: 20px; padding: 16px 7%; border-bottom: 1px solid #eee; }
        .logo { color: #e94e0b; font-size: 17px; font-weight: 800; }
        .nav-links { display: flex; flex-wrap: wrap; gap: 22px; font-size: 13px; }
        .container { width: min(100% - 40px, 1120px); margin: 32px auto 64px; }
        .breadcrumb { margin-bottom: 32px; color: #777; font-size: 12px; }
        .eyebrow { color: #e94e0b; font-size: 12px; font-weight: 800; letter-spacing: 1px; text-transform: uppercase; }
        h1 { margin: 8px 0; font-size: clamp(27px, 4vw, 38px); }
        .intro { color: #777; font-size: 14px; line-height: 1.6; }
        .ticket { display: grid; grid-template-columns: minmax(220px, .9fr) 1.1fr; gap: 24px; margin-top: 26px; padding: 22px; border: 1px solid #e8e8e8; border-radius: 14px; }
        .photo { display: grid; min-height: 250px; place-items: center; border-radius: 10px; background: linear-gradient(135deg, #e8c4a6, #a8ba83); font-size: 54px; }
        .details { display: flex; flex-direction: column; justify-content: center; }
        .details h2 { margin: 8px 0; font-size: 25px; }
        .price { margin: 4px 0 16px; color: #e94e0b; font-size: 24px; font-weight: 800; }
        .details p { color: #666; line-height: 1.6; }
        .notice { margin-top: 20px; padding: 14px; border-radius: 8px; background: #fff3ed; color: #9b4825; font-size: 13px; line-height: 1.5; }
        .actions { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 22px; }
        .button { display: inline-block; padding: 12px 18px; border: 1px solid #e94e0b; border-radius: 8px; color: #e94e0b; font-weight: 700; }
        .button.primary { background: #e94e0b; color: #fff; }
        footer { padding: 24px 7%; border-top: 1px solid #eee; color: #777; font-size: 12px; }
        @media (max-width: 700px) { .navbar { align-items: flex-start; flex-direction: column; } .ticket { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <header class="navbar">
        <a class="logo" href="{{ route('home') }}">THE VILLAGE</a>
        <nav class="nav-links" aria-label="Navigasi utama">
            <a href="{{ route('home') }}">Beranda</a>
            <a href="{{ route('home') }}#tiket">Tiket</a>
            <a href="{{ route('tentang-kami.index') }}">Tentang Kami</a>
            <a href="{{ route('area-wisata.index') }}">Area Wisata</a>
            <a href="{{ route('faq.index') }}">Bantuan</a>
        </nav>
        <a href="{{ route('profile.edit') }}">Profil</a>
    </header>

    <main class="container">
        <div class="breadcrumb"><a href="{{ route('home') }}">Beranda</a> / Tiket / Pemesanan</div>
        <div class="eyebrow">Rencanakan kunjungan</div>
        <h1>Tiket pilihanmu</h1>
        <p class="intro">Kamu sudah masuk. Pilihan tiket yang tadi kamu pilih tetap tersimpan.</p>

        <section class="ticket" aria-label="Tiket terpilih">
            <div class="photo" aria-hidden="true">🎟️</div>
            <div class="details">
                <div class="eyebrow">Tiket The Village</div>
                <h2>{{ $tiket->nama_tiket }}</h2>
                <div class="price">Rp {{ number_format((float) $tiket->harga, 0, ',', '.') }} <span style="font-size: 14px; font-weight: 400; color: #666;">/ orang</span></div>
                <p>{{ $tiket->deskripsi_singkat }}</p>
                <div class="notice">Ini langkah awal pemesanan. Selanjutnya pengunjung mengisi tanggal kunjungan dan jumlah tiket.</div>
                <div class="actions">
                    <a class="button primary" href="{{ route('home') }}#tiket">Pilih tiket lain</a>
                    <a class="button" href="{{ route('home') }}">Kembali ke Beranda</a>
                </div>
            </div>
        </section>
    </main>

    <footer>© {{ date('Y') }} The Village Purwokerto</footer>
</body>
</html>
