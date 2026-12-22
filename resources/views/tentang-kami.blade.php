<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami - The Village</title>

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

        .navbar { display: flex; align-items: center; justify-content: space-between; gap: 22px; 
        padding: 14px max(5%, calc((100% - 1200px) / 2)); border-bottom: 
            1px solid #f0f0f0; background: #fff; 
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
            gap: 20px;
            font-size: 13px;
        }

        .nav-links a:hover,
        .account-links a:hover {
            color: #e94e0b;
        }

        .button {
            display: inline-block;
            padding: 11px 16px;
            border-radius: 7px;
            background: #e94e0b;
            color: #fff;
            font-size: 13px;
            font-weight: 700;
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
            width: min(100% - 40px, 1120px);
            margin: 28px auto 60px;
        }

        .breadcrumb {
            margin-bottom: 26px;
            color: #777;
            font-size: 12px;
        }

        .intro {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 26px;
            align-items: stretch;
        }

        .intro > img {
            display: block;
            width: 100%;
            height: 100%;
            min-height: 330px;
            object-fit: cover;
            border-radius: 12px;
        }

        .photo-placeholder {
            display: grid;
            min-height: 330px;
            place-items: center;
            border-radius: 12px;
            background: linear-gradient(135deg, #a65d38, #e9b28b 55%, #6a854e);
            color: #fff;
            font-size: 54px;
        }

        .intro-text {
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 28px;
            border-radius: 12px;
            background: #f6f5f4;
        }

        .eyebrow {
            color: #e94e0b;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        h1 {
            margin: 9px 0;
            font-size: clamp(27px, 4vw, 38px);
        }

        .intro-text p,
        .section-description {
            color: #6f6f6f;
            font-size: 14px;
            line-height: 1.7;
        }

        .section {
            padding-top: 48px;
        }

        .section h2 {
            margin: 8px 0;
            font-size: 25px;
        }

        .section-description {
            margin: 0 0 20px;
        }

        .story-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
        }

        .story-image {
            display: grid;
            min-height: 190px;
            place-items: center;
            border-radius: 11px;
            background: linear-gradient(135deg, #b6d0a1, #5b8157);
            color: #fff;
            font-size: 38px;
        }

        .story-card > img {
            display: block;
            width: 100%;
            height: 190px;
            object-fit: cover;
            border-radius: 11px;
        }

        .story-card:nth-child(3n + 2) .story-image {
            background: linear-gradient(135deg, #efc39e, #bb7049);
        }

        .story-card:nth-child(3n) .story-image {
            background: linear-gradient(135deg, #b9d2dc, #658993);
        }

        .story-card h3 {
            margin: 10px 0 5px;
            font-size: 15px;
        }

        .story-card p {
            margin: 0;
            color: #777;
            font-size: 12px;
            line-height: 1.5;
        }

        .attraction-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            margin-top: 20px;
        }

        .attraction {
            padding: 18px;
            border: 1px solid #f07848;
            border-radius: 10px;
        }

        .attraction h3 {
            margin: 0 0 8px;
            color: #e94e0b;
            font-size: 15px;
        }

        .attraction p {
            margin: 0;
            color: #777;
            font-size: 12px;
            line-height: 1.6;
        }

        .location {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-top: 24px;
            padding: 22px;
            border-radius: 12px;
            background: #fff3ed;
        }

        .location h2 {
            margin: 7px 0;
            font-size: 21px;
        }

        .location p {
            margin: 5px 0;
            color: #777;
            font-size: 13px;
            line-height: 1.5;
        }

        footer {
            display: grid;
            grid-template-columns: 1.2fr .9fr 1.1fr 1.1fr;
            gap: 28px;
            padding: 28px max(5%, calc((100% - 1200px) / 2));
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

        footer a:not(.footer-brand) {
            display: block;
            margin: 6px 0;
            color: #fff;
        }

        .footer-logo,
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

            .intro {
                grid-template-columns: 1fr;
            }

            .intro > img {
                height: 330px;
                min-height: 0;
            }

            .story-grid,
            .attraction-grid {
                grid-template-columns: 1fr 1fr;
            }

            .location {
                align-items: flex-start;
                flex-direction: column;
            }

            footer {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 520px) {
            .intro > img {
                height: 240px;
            }

            .story-grid,
            .attraction-grid {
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
    <header class="navbar">
        <a class="logo" href="{{ route('home') }}" aria-label="Beranda The Village">
            <img src="{{ asset('images/logo-the-village.jpeg') }}" alt="Logo The Village">
        </a>
        <nav class="nav-links">
            <a href="{{ route('home') }}">Beranda</a>
            <a href="{{ route('home') }}#tiket">Tiket</a>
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

    <main class="container">
        <div class="breadcrumb">
            <a href="{{ route('home') }}">Beranda</a> / Tentang Kami
        </div>

        <section class="intro">
           <img class="card-image" src="{{ asset('images/gambar rumah.jpeg') }}" alt="Tentang Destinasi The Village Purwokerto">

            <div class="intro-text">
                <div class="eyebrow">Tentang destinasi</div>
                <h1>Tentang The Village</h1>
                <p>
                    The Village Purwokerto merupakan destinasi wisata yang menampilkan suasana arsitektur khas,
                     area rekreasi, serta beragam aktivitas keluarga pada galeri resminya.
                </p>
                <p>
                     Profil ini sengaja dibuat ringkas tanpa menambahkan sejarah, penghargaan, 
                    atau klaim yang belum terverifikasi. Konten dapat diperbarui dengan informasi resmi kapan saja.
                </p>
                <p>
                    Temukan area rekreasi, pengalaman edukasi, dan momen
                    menyenangkan dalam satu kunjungan.
                </p>
                <div>
                    <a class="button" href="{{ route('area-wisata.index') }}">
                        Jelajahi Area
                    </a>
                </div>
            </div>
        </section>

        <section class="section">
            <div class="eyebrow">Cerita dalam setiap sudut</div>
            <h2>Suasana The Village</h2>
            <p class="section-description">
                Nikmati berbagai pengalaman dan aktivitas untuk menemani
                kunjunganmu.
            </p>

            <div class="story-grid">
                <article class="story-card">
                  <img class="card-image" src="{{ asset('images/gambar12.jpeg') }}" alt="Foto tiket">
                    <h3>Suasana Ikonik</h3>
                    <p>Jelajahi sudut destinasi dengan suasana yang khas.</p>
                </article>

                <article class="story-card">
                  <img class="card-image" src="{{ asset('images/gambar13.jpeg') }}" alt="Foto kereta">
                    <h3>Momen Keluarga</h3>
                    <p>Ciptakan pengalaman menyenangkan bersama keluarga.</p>
                </article>

                <article class="story-card">
                  <img class="card-image" src="{{ asset('images/gambar7.jpeg') }}" alt="Foto taman">
                    <h3>Beragam Aktivitas</h3>
                    <p>Pilih aktivitas yang sesuai dengan rencana kunjungan.</p>
                </article>
            </div>
        </section>

        <section class="section">
            <div class="eyebrow">Daya tarik utama</div>
            <h2>Pengalaman untuk Semua</h2>
            <p class="section-description">
                Ada banyak hal menarik yang bisa dinikmati selama berkunjung.
            </p>

            <div class="attraction-grid">
                <article class="attraction">
                    <h3>Suasana Ikonik</h3>
                    <p>Temukan area dengan suasana menarik untuk dijelajahi.</p>
                </article>

                <article class="attraction">
                    <h3>Momen Keluarga</h3>
                    <p>Nikmati waktu bersama orang-orang terdekat.</p>
                </article>

                <article class="attraction">
                    <h3>Beragam Aktivitas</h3>
                    <p>Pilih pengalaman rekreasi dan edukasi untuk kunjunganmu.</p>
                </article>
            </div>
        </section>

        <section class="location">
            <div>
                <div class="eyebrow">Informasi lokasi</div>
                <h2>Temukan The Village Purwokerto</h2>

                <p>
                    {{ $informasi?->alamat ?? 'Jalan Raya Baturaden KM 7, Rempoah, Kecamatan Baturraden, Kabupaten Banyumas, Jawa Tengah.' }}
                </p>

                @if ($informasi)
                    <p>
                        Weekday: {{ $informasi->jam_operasional_weekday }}
                        · Weekend: {{ $informasi->jam_operasional_weekend }}
                    </p>
                @endif
            </div>

            <a class="button" href="{{ route('faq.index') }}">
                Cari Bantuan
            </a>
        </section>
    </main>

    <footer>
        <div>
            <a class="footer-brand" href="{{ route('home') }}" aria-label="Beranda The Village">
                <img src="{{ asset('images/logo-the-village.jpeg') }}" alt="Logo The Village">
            </a>
            <p class="footer-description">Destinasi wisata keluarga dengan suasana yang hangat dan berkesan.</p>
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
        <div class="footer-copyright">© {{ date('Y') }} The Village Purwokerto.</div>
    </footer>
</body>
</html>
