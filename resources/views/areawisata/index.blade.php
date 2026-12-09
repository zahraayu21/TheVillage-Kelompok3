<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Area Wisata - The Village</title>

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
            border-bottom: 1px solid #eee;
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
            gap: 20px;
            font-size: 13px;
        }

        .nav-links a:hover,
        .account-links a:hover {
            color: #e94e0b;
        }

        .button {
            padding: 10px 16px;
            border: 0;
            border-radius: 7px;
            background: #e94e0b;
            color: #fff;
            font-weight: 700;
        }

        .container {
            width: min(100% - 40px, 1120px);
            margin: 28px auto 60px;
        }

        .breadcrumb {
            margin-bottom: 34px;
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
            margin: 9px 0;
            font-size: clamp(28px, 4vw, 38px);
        }

        .description {
            max-width: 650px;
            margin: 0;
            color: #777;
            font-size: 14px;
            line-height: 1.6;
        }

        .filters {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin: 24px 0;
        }

        .filter {
            padding: 8px 15px;
            border: 1px solid #ddd;
            border-radius: 20px;
            color: #666;
            font-size: 12px;
        }

        .filter.active {
            border-color: #e94e0b;
            background: #e94e0b;
            color: #fff;
        }

        .area-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }

        .area-card {
            overflow: hidden;
            border: 1px solid #eee;
            border-radius: 12px;
            background: #fff;
        }

        .area-image {
            display: grid;
            min-height: 190px;
            place-items: center;
            background: linear-gradient(135deg, #c7d9b8, #53875c);
            color: #fff;
            font-size: 44px;
        }

        .area-card:nth-child(3n + 2) .area-image {
            background: linear-gradient(135deg, #f0c79f, #c87545);
        }

        .area-card:nth-child(3n) .area-image {
            background: linear-gradient(135deg, #b8d3df, #54808b);
        }

        .area-content {
            padding: 16px;
        }

        .category {
            display: inline-block;
            margin-bottom: 9px;
            padding: 5px 9px;
            border-radius: 20px;
            background: #fff0e8;
            color: #e94e0b;
            font-size: 11px;
        }

        .area-content h2 {
            margin: 0 0 8px;
            font-size: 16px;
        }

        .area-content p {
            min-height: 38px;
            margin: 0 0 12px;
            color: #777;
            font-size: 12px;
            line-height: 1.5;
        }

        .status {
            color: #47824b;
            font-size: 11px;
        }

        .area-content button {
            margin-top: 12px;
            padding: 0;
            border: 0;
            background: transparent;
            color: #e94e0b;
            cursor: pointer;
            font: inherit;
            font-size: 12px;
        }

        .area-detail {
            width: min(680px, calc(100% - 32px));
            padding: 0;
            border: 0;
            border-radius: 14px;
            box-shadow: 0 20px 70px #0003;
        }

        .area-detail::backdrop {
            background: #17171799;
        }

        .detail-photo {
            display: grid;
            min-height: 220px;
            place-items: center;
            background: linear-gradient(135deg, #c7d9b8, #53875c);
            color: white;
            font-size: 14px;
        }

        .detail-copy {
            padding: 22px;
        }

        .detail-copy h2 {
            margin: 8px 0;
        }

        .detail-copy p {
            color: #777;
            line-height: 1.6;
        }

        .detail-close {
            float: right;
            border: 1px solid #e94e0b;
            border-radius: 7px;
            padding: 8px 12px;
            background: white;
            color: #e94e0b;
            cursor: pointer;
        }

        .empty {
            grid-column: 1 / -1;
            padding: 36px 20px;
            border: 1px dashed #ddd;
            border-radius: 12px;
            color: #777;
            text-align: center;
        }

        footer {
            display: grid;
            grid-template-columns: 1.2fr .9fr 1.1fr 1.1fr;
            gap: 28px;
            padding: 28px max(5%, calc((100% - 1200px) / 2));
            border-top: 1px solid #eee;
            color: #777;
            font-size: 11px;
        }

        footer strong {
            display: block;
            margin-bottom: 9px;
            color: #333;
        }

        footer a:not(.footer-brand) {
            display: block;
            margin: 6px 0;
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
            border-top: 1px solid #eee;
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

            .area-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            footer {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 520px) {
            .area-grid {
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
            <a href="{{ route('home') }}#tentang">Tentang Kami</a>
            <a href="{{ route('area-wisata.index') }}">Area Wisata</a>
            <a href="{{ route('faq.index') }}">Bantuan</a>
        </nav>

        <div class="account-links">
            @auth
                <a href="{{ route('profile.edit') }}">Profil</a>
            @else
                <a href="{{ route('login') }}">Masuk</a>
                <a class="button" href="{{ route('register') }}">Daftar</a>
            @endauth
        </div>
    </header>

    <main class="container">
        <div class="breadcrumb">
            <a href="{{ route('home') }}">Beranda</a> / Area Wisata
        </div>

        <div class="eyebrow">Pilih pengalamanmu</div>
        <h1>Jelajahi Area Wisata</h1>
        <p class="description">
            Lihat beragam suasana dan aktivitas dari galeri The Village.
            Pilih area untuk melihat informasi lebih lanjut.
        </p>

        <nav class="filters" aria-label="Filter kategori area">
            @foreach ($kategoriTersedia as $kategori)
                <a
                    class="filter {{ $kategoriAktif === $kategori ? 'active' : '' }}"
                    href="{{ route('area-wisata.index', ['kategori' => $kategori]) }}"
                >
                    {{ $kategori }}
                </a>
            @endforeach
        </nav>

        <section class="area-grid">
            @forelse ($areas as $area)
                <article class="area-card">
                    <div class="area-image" aria-hidden="true">🌿</div>

                    <div class="area-content">
                        <span class="category">{{ $area->kategori }}</span>
                        <h2>{{ $area->nama_area }}</h2>
                        <p>{{ $area->deskripsi_singkat }}</p>
                        <span class="status">● Tersedia</span>
                        <br>
                        <button type="button" onclick="document.getElementById('area-{{ $area->area_id }}').showModal()">Jelajahi →</button>
                    </div>
                </article>

                <dialog class="area-detail" id="area-{{ $area->area_id }}">
                    <div class="detail-photo">Foto area wisata ditambahkan nanti</div>
                    <div class="detail-copy">
                        <button class="detail-close" type="button" onclick="this.closest('dialog').close()">Tutup</button>
                        <span class="category">{{ $area->kategori }}</span>
                        <h2>{{ $area->nama_area }}</h2>
                        <p>{{ $area->deskripsi_singkat }}</p>
                        <span class="status">● Tersedia untuk dikunjungi</span>
                    </div>
                </dialog>
            @empty
                <div class="empty">
                    Belum ada area wisata untuk kategori ini.
                </div>
            @endforelse
        </section>
    </main>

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
            Destinasi wisata keluarga dengan suasana yang hangat dan berkesan.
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
