<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Village Purwokerto</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            color: #333;
            font-family: Arial, Helvetica, sans-serif;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .navbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 16px 7%;
            background: #fff;
        }

        .brand-logo {
            display: block;
            width: 66px;
            height: auto;
        }

        .nav-links,
        .account-links {
            display: flex;
            align-items: center;
            gap: 22px;
            font-size: 13px;
        }

        .nav-links a:hover,
        .account-links a:hover {
            color: #e94e0b;
        }

        .button {
            display: inline-block;
            padding: 11px 17px;
            border: 0;
            border-radius: 7px;
            background: #e94e0b;
            color: #fff;
            font-size: 13px;
            font-weight: 700;
        }

        .button-outline {
            padding: 10px 16px;
            border: 1px solid #e94e0b;
            border-radius: 7px;
            color: #e94e0b;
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

        .container {
            width: min(100% - 40px, 1150px);
            margin: 0 auto;
        }

        .hero {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            display: flex;
            min-height: 420px;
            align-items: center;
            margin: 10px auto 38px;
            padding: 48px;
            border-radius: 14px;
            background:
                linear-gradient(90deg, rgba(40, 25, 15, .72), rgba(40, 25, 15, .08)),
                linear-gradient(135deg, #a75d32, #e9a26c 50%, #658247);
            color: #fff;
        }

        .hero-photo {
            position: absolute;
            z-index: 0;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .hero::before {
            position: absolute;
            z-index: 1;
            inset: 0;
            background: linear-gradient(90deg, rgba(40, 25, 15, .72), rgba(40, 25, 15, .08));
            content: "";
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 520px;
        }

        .eyebrow {
            color: #e94e0b;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .hero .eyebrow {
            color: #ffd0b8;
        }

        .hero h1 {
            margin: 12px 0;
            font-size: clamp(32px, 5vw, 54px);
            line-height: 1.1;
        }

        .hero p {
            max-width: 430px;
            margin-bottom: 24px;
            line-height: 1.6;
        }

        .section {
            padding: 28px 0 45px;
        }

        .section-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 20px;
        }

        .section-heading h2 {
            margin: 6px 0;
            font-size: 23px;
        }

        .section-heading p {
            margin: 0;
            color: #777;
            font-size: 13px;
        }

        .card-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }

        .card {
            overflow: hidden;
            border: 1px solid #eee;
            border-radius: 12px;
            background: #fff;
        }

        .card-image {
            display: block;
            width: 100%;
            height: 170px;
            object-fit: cover;
        }

        .card:nth-child(2) .card-image {
            background: linear-gradient(135deg, #b6d3ad, #58855d);
        }

        .card:nth-child(3) .card-image {
            background: linear-gradient(135deg, #edc09a, #bc7149);
        }

        .card-body {
            padding: 16px;
        }

        .card-body h3 {
            margin: 0 0 7px;
            font-size: 16px;
        }

        .card-body p {
            min-height: 36px;
            margin: 0 0 12px;
            color: #777;
            font-size: 12px;
            line-height: 1.5;
        }

        .card-footer-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .card-link-detail {
            flex-shrink: 0;
            color: #555;
            font-size: 12px;
            font-weight: 500;
            white-space: nowrap;
        }

        .card-link-detail:hover {
            color: #e94e0b;
        }

        .price {
            color: #e94e0b;
            font-size: 14px;
            font-weight: 800;
        }

        .ticket-section-label {
            margin: 24px 0 14px;
        }

        .ticket-section-label h3 {
            margin: 0 0 5px;
            font-size: 18px;
        }

        .ticket-section-label p {
            margin: 0;
            color: #777;
            font-size: 12px;
        }

                .card-link {
            color: #e94e0b;
            font-size: 12px;
            font-weight: 700;
        }

        .fun-section .card-link {
            display: block;
            text-align: right;
        }

        .card-link.button {
            color: #fff;
        }

        .about {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 28px;
            align-items: center;
            padding: 28px;
            border-radius: 14px;
            background: #fff3ed;
        }

        .about-image {
            display: grid;
            width: 100%;
            object-fit: cover;
            place-items: center;
            border-radius: 10px;
            color: #fff;
            font-size: 42px;
        }

        .fun-section {
            padding: 24px;
            border-radius: 14px;
            background: #f5f5f5;
        }

        .fun-placeholder {
            min-height: 180px;
            background: linear-gradient(135deg, #e7e7e7, #cfcfcf);
        }

        .fun-section .card-image {
            display: grid;
            width: 100%;
            height: 180px;
            place-items: center;
            border-radius: 9px;
            color: #888;
            font-size: 13px;
        }

        .about p {
            color: #666;
            font-size: 14px;
            line-height: 1.7;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
        }

        .info-card {
            padding: 18px;
            border: 1px solid #f07848;
            border-radius: 10px;
        }

        .info-card h3 {
            margin: 0 0 8px;
            color: #e94e0b;
            font-size: 15px;
        }

        .info-card p {
            margin: 0;
            color: #666;
            font-size: 13px;
            line-height: 1.6;
        }

        footer {
            display: grid;
            grid-template-columns: 1.2fr .9fr 1.1fr 1.1fr;
            gap: 28px;
            margin-top: 25px;
            padding: 28px 7%;
            border-top: 1px solid rgba(255, 255, 255, .25);
            background: #DF520E;
            color: #fff;
            font-size: 12px;
        }

        footer strong {
            display: block;
            margin-bottom: 9px;
            color: #fff;
        }

        footer a:not(.footer-brand) {
            display: block;
            margin: 6px 0;
            color: #fff;
        }

        .footer-brand img {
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
            font-size: 11px;
        }

        @media (max-width: 760px) {
            .navbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .nav-links {
                flex-wrap: wrap;
                gap: 12px;
            }

            .hero {
                min-height: 340px;
                padding: 28px;
            }

            .card-grid,
            .info-grid,
            .about {
                grid-template-columns: 1fr;
            }

            footer {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .section-heading {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>

</head>
<body>

    <!-- NAVBAR -->
    <header class="navbar">
        <a class="logo" href="#beranda" aria-label="Beranda The Village">
            <img
                class="brand-logo"
                src="{{ asset('images/logo-the-village.jpeg') }}"
                alt="Logo The Village"
            >
        </a>

        <nav class="nav-links">
            <a href="#beranda">Beranda</a>
            <a href="{{ route('tiket.index') }}">Tiket</a>
            <a href="{{ route('tentang-kami.index') }}">Tentang Kami</a>
            <a href="{{ route('area-wisata.index') }}">Area Wisata</a>
            <a href="{{ route('faq.index') }}">Bantuan</a>
        </nav>

        <div class="account-links">
            @auth
                <a class="profile-button" href="{{ route('profile.index') }}">Profil</a>
            @else
                <a href="{{ route('login') }}">Masuk</a>
                <a class="button" href="{{ route('register') }}">Daftar</a>
            @endauth
        </div>
    </header>


    <!-- KONTEN UTAMA -->
    <main class="container">

        <!-- HERO -->
        <section class="hero" id="beranda">
            <img
                class="hero-photo"
                src="{{ asset('images/gambar rumah.jpeg') }}"
                alt="The Village Purwokerto"
            >

            <div class="hero-content">
                <div class="eyebrow">Wisata keluarga</div>

                <h1>
                    Liburan Seru<br>
                    Bersama Keluarga
                </h1>

                <p>
                    Nikmati suasana dan pengalaman menyenangkan bersama
                    keluarga di The Village Purwokerto.
                </p>

                <a class="button" href="#tiket">
                    Lihat Tiket
                </a>
            </div>
        </section>


        <!-- PILIHAN TIKET -->
        <section class="section" id="tiket">

            <div class="ticket-section-label">
                <h3>Pilih Jenis Tiket</h3>
                <p>
                    Tentukan tiket sesuai kebutuhan berkunjung.
                </p>
            </div>

            <div class="card-grid">

                @forelse ($tikets as $index => $tiket)

                    <article class="card">

                        @php
                            $fotoTiket = [
                                'gambar1.jpeg',
                                'gambar2.jpeg',
                                'outingclass.jpeg'
                            ][$index % 3];
                        @endphp

                        <img
                            class="card-image"
                            src="{{ asset('images/' . $fotoTiket) }}"
                            alt="Foto tiket {{ $tiket->nama_tiket }}"
                        >

                        <div class="card-body">

                            <h3>
                                {{ $tiket->nama_tiket }}
                            </h3>

                            <p>
                                {{ $tiket->deskripsi_singkat }}
                            </p>

                            <div class="card-footer-row">
                                <div class="price">
                                    Rp {{ number_format((float) $tiket->harga, 0, ',', '.') }}
                                    / orang
                                </div>

                                <a
                                    class="card-link-detail"
                                    href="{{ route('pesanan.create', ['tiket' => $tiket->tiket_id]) }}"
                                >
                                    Lihat Detail →
                                </a>
                            </div>

                        </div>
                    </article>

                @empty

                    <p>Belum ada tiket yang tersedia.</p>

                @endforelse

            </div>
        </section>


        <!-- AREA WISATA -->
        <section class="section" id="tentang">

            <div class="fun-section">

                <div class="section-heading">
                    <div>
                        <h2>Jelajahi Keseruan The Village</h2>

                        <p>
                            Temukan berbagai area dan pengalaman menarik
                            untuk menemani kunjunganmu.
                        </p>
                    </div>

                    <a
                        class="button"
                        href="{{ route('area-wisata.index') }}"
                    >
                        Lihat Semua Area
                    </a>
                </div>


                <div class="card-grid">

                    <article class="card">
                        <img
                            class="card-image"
                            src="{{ asset('images/gambar8.jpeg') }}"
                            alt="Area bermain"
                        >

                        <div class="card-body">
                            <h3>Area Bermain</h3>

                            <p>
                                Ruang aktivitas luar ruangan untuk
                                menambah keseruan kunjungan.
                            </p>

                            <a
                                class="card-link"
                                href="{{ route('area-wisata.index') }}"
                            >
                                Jelajahi →
                            </a>
                        </div>
                    </article>


                    <article class="card">
                        <img
                            class="card-image"
                            src="{{ asset('images/gambar4.jpeg') }}"
                            alt="Kereta Wisata"
                        >

                        <div class="card-body">
                            <h3>Kereta Wisata</h3>

                            <p>
                                Pengalaman berkeliling dengan kereta
                                warna-warni yang ikonik.
                            </p>

                            <a
                                class="card-link"
                                href="{{ route('area-wisata.index') }}"
                            >
                                Jelajahi →
                            </a>
                        </div>
                    </article>


                    <article class="card">
                        <img
                            class="card-image"
                            src="{{ asset('images/gambar5.jpeg') }}"
                            alt="Interaksi Satwa"
                        >

                        <div class="card-body">
                            <h3>Interaksi Satwa</h3>

                            <p>
                                Momen dekat dengan satwa dalam
                                suasana wisata keluarga.
                            </p>

                            <a
                                class="card-link"
                                href="{{ route('area-wisata.index') }}"
                            >
                                Jelajahi →
                            </a>
                        </div>
                    </article>

                </div>
            </div>
        </section>


        <!-- INFORMASI PENGUNJUNG -->
        <section class="section" id="informasi">

            <div class="section-heading">
                <div>
                    <div class="eyebrow">Informasi pengunjung</div>
                    <h2>Siapkan Kunjunganmu</h2>
                </div>
            </div>


            <div class="info-grid">

                <article class="info-card">
                    <h3>Lokasi Wisata</h3>

                    <p>
                        Jl. Raya Baturaden No.7 (KM 7), Dusun I,
                        Rempoah, Kecamatan Baturaden, Kabupaten
                        Banyumas, Jawa Tengah 53151
                    </p>
                </article>


                <article class="info-card">
                    <h3>Jam Operasional</h3>

                    <p>
                        Senin, Rabu, Jumat pukul 08.00–17.00 WIB.
                        Sabtu–Minggu pukul 08.00–17.30 WIB.
                    </p>
                </article>


                <article class="info-card">
                    <h3>Informasi Kunjungan</h3>

                    <p>
                        Tersedia di pertanyaan umum di Pusat Bantuan.
                    </p>
                </article>

            </div>

            <p>
                <a
                    class="card-link"
                    href="{{ route('faq.index') }}"
                >
                    Lihat pertanyaan umum →
                </a>
            </p>

        </section>

    </main>


    <!-- FOOTER -->
    <footer>

        <div>
            <a
                class="footer-brand"
                href="{{ route('home') }}"
                aria-label="Beranda The Village"
            >
                <img
                    src="{{ asset('images/logo-the-village.jpeg') }}"
                    alt="Logo The Village"
                >
            </a>

            <p class="footer-description">
                Destinasi wisata keluarga dengan suasana
                yang hangat dan berkesan.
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

            <span>+62 812-9063-8000</span>
            <br>
            <span>thevillage@gmail.com</span>
        </div>


        <div>
            <strong>Media Sosial</strong>

            <span>Instagram: @thevillagepurwokerto</span>
            <br>
            <span>Facebook: officethevillage</span>
        </div>


        <div class="footer-copyright">
            © {{ date('Y') }} The Village Purwokerto.
        </div>

    </footer>

</body>
</html>