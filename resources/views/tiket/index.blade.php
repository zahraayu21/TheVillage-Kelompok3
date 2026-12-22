<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tiket - The Village Purwokerto</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            color: #333;
            background: #fff;
            font-family: Arial, Helvetica, sans-serif;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        /* Navbar */
        .navbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 22px;
            padding: 14px max(5%, calc((100% - 1200px) / 2));
            border-bottom: 1px solid #f0f0f0;
            background: #fff;
        }

        .logo {
            display: block;
            width: 50px;
            flex: 0 0 50px;
        }

        .logo img {
            display: block;
            width: 100%;
            height: auto;
        }

        .nav-links,
        .account-links {
            display: flex;
            align-items: center;
            gap: 24px;
            font-size: 13px;
        }

        .nav-links a.active {
            color: #e94e0b;
            font-weight: 700;
            text-decoration: underline;
            text-underline-offset: 5px;
        }

        .account-links {
            gap: 8px;
        }

        /* Button */
        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 16px;
            border: 1px solid #df4b0b;
            border-radius: 7px;
            background: #df4b0b;
            color: #fff;
            font-size: 12px;
            font-weight: 700;
        }

        .button.outline {
            background: #fff;
            color: #df4b0b;
        }

        a.profile-button {
            display: inline-flex;
            min-width: 82px;
            min-height: 40px;
            align-items: center;
            justify-content: center;
            padding: 6px 14px;
            border: 1px solid #e94e0b;
            border-radius: 10px;
            background: #fff;
            color: #e94e0b;
            font-size: 15px;
            font-weight: 600;
            text-decoration: none;
            transition: background .2s ease;
        }

        a.profile-button:hover {
            background: #fff3ed;
            color: #e94e0b;
        }

        /* Konten Utama */
        .container {
            width: min(100% - 40px, 1150px);
            margin: 30px auto 62px;
        }

        .breadcrumb {
            margin-bottom: 30px;
            color: #777;
            font-size: 12px;
        }

        .eyebrow {
            color: #e94e0b;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .5px;
            text-transform: uppercase;
        }

        h1 {
            margin: 9px 0 7px;
            font-size: clamp(28px, 4vw, 38px);
        }

        .intro {
            margin: 0;
            color: #777;
            font-size: 13px;
            line-height: 1.6;
        }

        .section-title {
            margin: 28px 0 6px;
            font-size: 20px;
        }

        .section-note {
            margin: 0 0 17px;
            color: #777;
            font-size: 12px;
        }

        /* Daftar Tiket */
        .ticket-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }

        .ticket-card {
            overflow: hidden;
            border: 1px solid #e8e8e8;
            border-radius: 12px;
            background: #fff;
        }

        .ticket-card > img {
            display: block;
            width: 100%;
            height: 170px;
            object-fit: cover;
        }

        .ticket-photo {
            display: grid;
            min-height: 155px;
            place-items: center;
            background: linear-gradient(135deg, #edd7c6, #98b09a);
            color: #fff;
            font-size: 13px;
        }

        .ticket-card:nth-child(2) .ticket-photo {
            background: linear-gradient(135deg, #d5e4d2, #7e9a82);
        }

        .ticket-card:nth-child(3) .ticket-photo {
            background: linear-gradient(135deg, #e9d1c7, #ae775f);
        }

        .ticket-body {
            padding: 16px;
        }

        .ticket-body h2 {
            margin: 0 0 5px;
            font-size: 15px;
        }

        .ticket-body p {
            min-height: 32px;
            margin: 0 0 8px;
            color: #777;
            font-size: 11px;
            line-height: 1.5;
        }

        .ticket-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .detail-link {
            color: #777;
            font-size: 11px;
        }

        .detail-link.button-link {
            padding: 0;
            border: 0;
            background: transparent;
            cursor: pointer;
            font: inherit;
        }

        /* Detail Tiket */
        .ticket-detail {
            width: min(600px, calc(100% - 32px));
            padding: 0;
            border: 0;
            border-radius: 14px;
            box-shadow: 0 20px 70px #0003;
        }

        .ticket-detail::backdrop {
            background: #17171799;
        }

        .ticket-detail-photo {
            display: block;
            width: 100%;
            height: 220px;
            object-fit: cover;
        }

        .ticket-detail-body {
            padding: 22px;
        }

        .ticket-detail-body h2 {
            margin: 0 0 8px;
        }

        .ticket-detail-body p {
            color: #777;
            line-height: 1.6;
        }

        .detail-close {
            float: right;
            padding: 8px 12px;
            border: 1px solid #df4b0b;
            border-radius: 7px;
            background: #fff;
            color: #df4b0b;
            cursor: pointer;
        }

        .price {
            color: #e94e0b;
            font-size: 13px;
            font-weight: 800;
        }

        /* Panduan Pemesanan */
        .guide {
            display: grid;
            grid-template-columns: .9fr 1.1fr;
            gap: 24px;
            margin-top: 30px;
            padding: 25px;
            border-radius: 12px;
            background: #292929;
            color: #fff;
        }

        .guide .eyebrow {
            color: #ff7441;
        }

        .guide h2 {
            margin: 7px 0;
            font-size: 22px;
            font-weight: 500;
        }

        .guide p {
            margin: 0;
            color: #ccc;
            font-size: 12px;
            line-height: 1.6;
        }

        .steps {
            display: grid;
            gap: 8px;
            align-content: center;
        }

        .step {
            padding: 10px 12px;
            border: 1px solid #484848;
            border-radius: 7px;
            color: #eee;
            font-size: 12px;
        }

        /* Footer */
        footer {
            display: grid;
            grid-template-columns: 1.1fr .8fr .9fr 1fr;
            gap: 28px;
            padding: 26px max(5%, calc((100% - 1200px) / 2));
            border-top: 1px solid rgba(255, 255, 255, .25);
            background: #DF520E;
            color: #fff;
            font-size: 11px;
        }

        footer strong {
            display: block;
            margin-bottom: 9px;
            color: #fff;
        }

        footer a {
            display: block;
            margin: 6px 0;
            color: #fff;
        }

        .footer-logo {
            display: block;
            width: 66px;
            height: auto;
        }

        .footer-description {
            max-width: 190px;
            line-height: 1.6;
        }

        .footer-copyright {
            grid-column: 1 / -1;
            padding-top: 12px;
            border-top: 1px solid rgba(255, 255, 255, .25);
        }

        /* Responsive */
        @media (max-width: 760px) {
            .navbar {
                align-items: flex-start;
                flex-wrap: wrap;
            }

            .nav-links {
                order: 3;
                width: 100%;
                flex-wrap: wrap;
                gap: 14px;
            }

            .ticket-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .guide {
                grid-template-columns: 1fr;
            }

            footer {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 520px) {
            .ticket-grid {
                grid-template-columns: 1fr;
            }

            footer {
                grid-template-columns: 1fr;
            }

            .footer-copyright {
                grid-column: auto;
            }
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <header class="navbar">

        <a class="logo"
           href="{{ route('home') }}"
           aria-label="Beranda The Village">

            <img
                src="{{ asset('images/logo-the-village.jpeg') }}"
                alt="Logo The Village"
            >
        </a>

        <nav class="nav-links" aria-label="Navigasi utama">
            <a href="{{ route('home') }}">Beranda</a>

            <a class="active" href="{{ route('tiket.index') }}">
                Tiket
            </a>

            <a href="{{ route('tentang-kami.index') }}">
                Tentang Kami
            </a>

            <a href="{{ route('area-wisata.index') }}">
                Area Wisata
            </a>

            <a href="{{ route('faq.index') }}">Bantuan</a>
        </nav>

        <div class="account-links">
            @auth
                <!-- DIPERBAIKI: profile.index menjadi profile.edit -->
                <a class="profile-button" href="{{ route('profile.edit') }}">
                    Profil
                </a>
            @else
                <a class="button outline" href="{{ route('login') }}">
                    Masuk
                </a>

                <a class="button" href="{{ route('register') }}">
                    Daftar
                </a>
            @endauth
        </div>

    </header>

    <!-- Konten Utama -->
    <main class="container">

        <div class="breadcrumb">
            <a href="{{ route('home') }}">Beranda</a> / Tiket
        </div>

        <div class="eyebrow">Rencanakan kunjungan</div>

        <h1>Tiket The Village</h1>

        <p class="intro">
            Pilih tiket yang paling sesuai untuk rencana kunjunganmu.
        </p>

        <h2 class="section-title">Pilih Jenis Tiket</h2>

        <p class="section-note">
            Tentukan tiket sesuai kebutuhan berkunjung.
        </p>

        <!-- Daftar Tiket -->
        <section class="ticket-grid" aria-label="Daftar tiket">

            @forelse ($tikets as $tiket)

                @php
                    $namaTiket = strtolower($tiket->nama_tiket);

                    $fotoTiket = str_contains($namaTiket, 'reguler')
                        ? 'gambar1.jpeg'
                        : (str_contains($namaTiket, 'terusan')
                            ? 'gambar2.jpeg'
                            : (str_contains($namaTiket, 'outing')
                                ? 'outingclass.jpeg'
                                : 'gambar2.jpeg'));
                @endphp

                <article class="ticket-card">

                    <img
                        src="{{ asset('images/' . $fotoTiket) }}"
                        alt="Foto tiket {{ $tiket->nama_tiket }}"
                    >

                    <div class="ticket-body">

                        <h2>Tiket {{ $tiket->nama_tiket }}</h2>

                        <p>{{ $tiket->deskripsi_singkat }}</p>

                        <div class="ticket-actions">

                            <span class="price">
                                Rp {{ number_format((float) $tiket->harga, 0, ',', '.') }} / orang
                            </span>

                            <button
                                class="detail-link button-link"
                                type="button"
                                onclick="document.getElementById('tiket-{{ $tiket->tiket_id }}').showModal()"
                            >
                                Lihat Detail →
                            </button>

                        </div>

                    </div>

                </article>

                <!-- Detail Tiket -->
                <dialog
                    class="ticket-detail"
                    id="tiket-{{ $tiket->tiket_id }}"
                >

                    <img
                        class="ticket-detail-photo"
                        src="{{ asset('images/' . $fotoTiket) }}"
                        alt="Foto tiket {{ $tiket->nama_tiket }}"
                    >

                    <div class="ticket-detail-body">

                        <button
                            class="detail-close"
                            type="button"
                            onclick="this.closest('dialog').close()"
                        >
                            Tutup
                        </button>

                        <h2>Tiket {{ $tiket->nama_tiket }}</h2>

                        <p>{{ $tiket->deskripsi_singkat }}</p>

                        <p class="price">
                            Rp {{ number_format((float) $tiket->harga, 0, ',', '.') }} / orang
                        </p>

                        <a
                            class="button"
                            href="{{ route('pesanan.create', $tiket) }}"
                        >
                            Beli Sekarang
                        </a>

                    </div>

                </dialog>

            @empty

                <p>Belum ada tiket yang tersedia.</p>

            @endforelse

        </section>

        <!-- Panduan Pemesanan Tiket -->
        <section class="guide" aria-label="Panduan pemesanan tiket">

            <div>
                <div class="eyebrow">Alur pemesanan tiket</div>

                <h2>
                    Liburan keluarga jadi lebih praktis.<br>
                    Pesan tiket online di sini!
                </h2>

                <p>
                    Pilih tiket dan tanggal kunjungan, lengkapi data
                    pemesan, lalu ikuti langkah pembayaran.
                    Tiket dapat dilihat setelah pesanan selesai.
                </p>
            </div>

            <div class="steps">

                <div class="step">
                    01 &nbsp; Pilih jenis tiket dan periksa detailnya
                </div>

                <div class="step">
                    02 &nbsp; Lengkapi data pemesan dan tanggal kunjungan
                </div>

                <div class="step">
                    03 &nbsp; Lakukan pembayaran dengan metode yang tersedia
                </div>

                <div class="step">
                    04 &nbsp; Tunjukkan e-tiket saat berkunjung
                </div>

            </div>

        </section>

    </main>

    <!-- Footer -->
    <footer class="site-footer">

        <div>

            <a href="{{ route('home') }}" aria-label="Beranda The Village">
                <img
                    class="footer-logo"
                    src="{{ asset('images/logo-the-village.jpeg') }}"
                    alt="Logo The Village"
                >
            </a>

            <p class="footer-description">
                Destinasi wisata keluarga dengan suasana yang hangat
                dan berkesan.
            </p>

        </div>

        <div>
            <strong>Navigasi</strong>

            <a href="{{ route('home') }}">Beranda</a>
            <a href="{{ route('tiket.index') }}">Tiket</a>
            <a href="{{ route('tentang-kami.index') }}">Tentang Kami</a>
            <a href="{{ route('area-wisata.index') }}">Area Wisata</a>
            <a href="{{ route('faq.index') }}">Bantuan</a>
        </div>

        <div>
            <strong>Kontak</strong>

            <span>+62 812-9063-8000</span><br>
            <span>thevillage@gmail.com</span>
        </div>

        <div>
            <strong>Media Sosial</strong>

            <span>Instagram: @thevillagepurwokerto</span><br>
            <span>Facebook: officethevillage</span>
        </div>

        <div class="footer-copyright">
            © {{ date('Y') }} The Village Purwokerto.
        </div>

    </footer>

</body>
</html>
