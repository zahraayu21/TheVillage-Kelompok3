
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bantuan - The Village</title>

    <style>
        /* ==================== GLOBAL ==================== */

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

        /* ==================== NAVBAR ==================== */

        .navbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 16px 7%;
            border-bottom: 1px solid #eee;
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
            flex-wrap: wrap;
            align-items: center;
            gap: 20px;
            font-size: 13px;
        }

        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 11px 15px;
            border-radius: 7px;
            background: #e94e0b;
            color: #fff;
            font-size: 12px;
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

        /* ==================== KONTEN UTAMA ==================== */

        .container {
            width: min(100% - 40px, 1120px);
            margin: 28px auto 60px;
        }

        .breadcrumb {
            margin-bottom: 30px;
            color: #777;
            font-size: 12px;
        }

        .eyebrow {
            color: #e94e0b;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        h1 {
            margin: 8px 0;
            font-size: clamp(28px, 4vw, 38px);
        }

        h2 {
            margin: 0 0 16px;
            font-size: 21px;
        }

        .intro {
            color: #777;
            font-size: 14px;
        }

        /* ==================== PENCARIAN ==================== */

        .search {
            width: min(100%, 760px);
            margin: 24px 0 18px;
        }

        .search input {
            width: 100%;
            padding: 14px 16px;
            border: 1px solid #e5e5e5;
            border-radius: 9px;
            font-size: 14px;
        }

        /* ==================== FILTER KATEGORI ==================== */

        .filters {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 30px;
        }

        .filter {
            padding: 9px 15px;
            border: 1px solid #ddd;
            border-radius: 24px;
            color: #666;
            font-size: 12px;
        }

        .filter.active {
            border-color: #e94e0b;
            background: #e94e0b;
            color: #fff;
        }

        /* ==================== DAFTAR FAQ ==================== */

        .content {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: 30px;
            align-items: start;
        }

        .faq-item {
            margin-bottom: 10px;
            padding: 15px 18px;
            border: 1px solid #e8e8e8;
            border-radius: 9px;
        }

        summary {
            position: relative;
            cursor: pointer;
            font-weight: 700;
            list-style: none;
            padding-right: 30px;
        }

        /* Menghilangkan tanda panah bawaan browser */

        summary::-webkit-details-marker {
            display: none;
        }

        /* Membuat tanda panah di sebelah kanan */

        summary::after {
            content: '';
            position: absolute;
            right: 5px;
            top: 50%;
            width: 9px;
            height: 9px;
            border-right: 2px solid #e94e0b;
            border-bottom: 2px solid #e94e0b;
            transform: translateY(-50%) rotate(45deg);
            transition: transform 0.2s ease;
        }

        /* Mengubah arah panah ketika jawaban dibuka */

        .faq-item[open] summary::after {
            transform: translateY(-50%) rotate(225deg);
        }

        .category {
            display: block;
            margin-bottom: 7px;
            color: #e94e0b;
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
        }

        .answer {
            margin: 12px 0 0;
            color: #666;
            font-size: 13px;
            line-height: 1.6;
        }

        .empty {
            padding: 24px;
            border: 1px dashed #ddd;
            border-radius: 9px;
            color: #777;
        }

        /* ==================== FOOTER ==================== */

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

        .footer-brand img,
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

        /* ==================== RESPONSIVE ==================== */

        @media (max-width: 760px) {
            .navbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .content {
                grid-template-columns: 1fr;
            }

            footer {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 520px) {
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

    <!-- ==================== NAVBAR ==================== -->

    <header class="navbar">

        <a class="logo" href="{{ route('home') }}"
           aria-label="Beranda The Village">
            <img src="{{ asset('images/logo-the-village.jpeg') }}"
                 alt="Logo The Village">
        </a>

        <nav class="nav-links" aria-label="Navigasi utama">
            <a href="{{ route('home') }}">Beranda</a>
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

    <!-- ==================== KONTEN UTAMA ==================== -->

    <main class="container">

        <div class="breadcrumb">
            <a href="{{ route('home') }}">Beranda</a> / Bantuan
        </div>

        <div class="eyebrow">Kami siap membantu</div>

        <h1>Pusat Bantuan</h1>

        <p class="intro">
            Temukan jawaban seputar tiket, lokasi, jadwal,
            dan persiapan kunjungan.
        </p>

        <!-- Form pencarian FAQ -->

        <form class="search" method="GET"
              action="{{ route('faq.index') }}">

            @if ($kategoriAktif !== 'Semua')
                <input type="hidden"
                       name="kategori"
                       value="{{ $kategoriAktif }}">
            @endif

            <input type="search"
                   name="q"
                   value="{{ $kataKunci }}"
                   placeholder="Cari informasi yang kamu butuhkan"
                   aria-label="Cari pertanyaan FAQ">

        </form>

        <!-- Filter kategori FAQ -->

        <nav class="filters" aria-label="Filter kategori FAQ">

            @foreach ($kategoriTersedia as $kategori)

                <a class="filter {{ $kategoriAktif === $kategori ? 'active' : '' }}"
                   href="{{ route('faq.index', array_filter([
                       'kategori' => $kategori,
                       'q' => $kataKunci
                   ])) }}">

                    {{ $kategori }}

                </a>

            @endforeach

        </nav>

        <!-- Daftar pertanyaan dan jawaban -->

        <div class="content">

            <section>

                <h2>Pertanyaan yang sering diajukan</h2>

                @forelse ($faqs as $faq)

                    <details class="faq-item">

                        <summary>

                            <span class="category">
                                {{ $faq->kategori }}
                            </span>

                            {{ $faq->pertanyaan }}

                        </summary>

                        <p class="answer">
                            {{ $faq->jawaban }}
                        </p>

                    </details>

                @empty

                    <div class="empty">
                        Belum ada jawaban untuk pencarian ini.
                    </div>

                @endforelse

            </section>
        </div>

    </main>

    <!-- ==================== FOOTER ==================== -->

    <footer class="site-footer">

        <div>

            <a href="{{ route('home') }}"
               aria-label="Beranda The Village">

                <img class="footer-logo"
                     src="{{ asset('images/logo-the-village.jpeg') }}"
                     alt="Logo The Village">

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

            <span>+62 812-9063-8000</span><br>
            <span>thevillage@gmail.com</span>

        </div>

        <div>

            <strong>Media Sosial</strong>

            <span>Instagram: @thevillagepurwokerto</span><br>
            <span>Facebook: officethevillage</span>

        </div>

        <div class="footer-copyright">
            {{ date('Y') }} The Village Purwokerto.
        </div>

    </footer>

</body>
</html>
