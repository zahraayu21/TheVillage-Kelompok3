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
            font-family: 'Poppins', sans-serif;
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
    width: 100%;
    height: 200px;
    overflow: hidden;
    border-radius: 10px;
    }

    .area-image img {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: cover;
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
    width: min(500px, calc(100% - 32px));
    max-height: 85vh;
    padding: 0;
    border: 0;
    border-radius: 14px;
    box-shadow: 0 20px 70px #0003;
    overflow-x: hidden;
    overflow-y: auto;
}

        .area-detail::backdrop {
            background: #17171799;
        }

        .detail-photo {
    width: 100%;
    height: 220px;
    overflow: hidden;
    }

    .detail-photo img {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: cover;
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
    border: 1px solid #e94e0b;
    border-radius: 8px;
    padding: 11px 18px;
    background: white;
    color: #e94e0b;
    font-size: 14px;
    font-weight: 700;
    cursor: pointer;
}

/* Tampilan tombol "Lihat Pilihan Paket" di dalam dialog detail area */
.detail-actions {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    margin-top: 20px;
}

.detail-ticket {
    display: inline-block;
    padding: 12px 18px;
    background: #e94e0b;
    color: white;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 700;
}

.detail-ticket:hover {
    background: #c83e06;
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
            <a href="{{ route('tiket.index') }}#tiket">Tiket</a>
            <a href="{{ route('tentang-kami.index') }}#tentang">Tentang Kami</a>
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
    @php
        $fotoArea = [
            'Area Bermain' => 'gambar1.jpeg',
            'Kereta Wisata' => 'gambar4.jpeg',
            'Perahu Keluarga' => 'gambar11.jpeg',
            'Aktivitas Edukasi' => 'gambar13.jpeg',
        ];
    @endphp

   @forelse ($areas as $area)
    <article class="area-card">

        <div class="area-image">
            <img src="{{ asset('images/' . ($fotoArea[$area->nama_area] ?? 'gambar8.jpeg')) }}"
                 alt="{{ $area->nama_area }}">

            <span class="category">{{ $area->kategori }}</span>
        </div>

        <div class="area-content">
            <h2>{{ $area->nama_area }}</h2>
            <p>{{ $area->deskripsi_singkat }}</p>

            <button type="button"
                onclick="document.getElementById('area-{{ $area->area_id }}').showModal()">
                Jelajahi
            </button>
        </div>

    </article>

    <dialog class="area-detail" id="area-{{ $area->area_id }}">

        <div class="detail-photo">
            <img src="{{ asset('images/' . ($fotoArea[$area->nama_area] ?? 'gambar8.jpeg')) }}"
                 alt="{{ $area->nama_area }}">
        </div>
        <div class="detail-copy">

    <span class="category">{{ $area->kategori }}</span>

    <h2>{{ $area->nama_area }}</h2>

    <p>{{ $area->deskripsi_singkat }}</p>

    <span class="status">Tersedia untuk dikunjungi</span>

    <div class="detail-actions">
        <a href="{{ route('tiket.index') }}" class="detail-ticket">
            Lihat Pilihan Paket
        </a>

        <button class="detail-close" type="button"
            onclick="this.closest('dialog').close()">
            Tutup
        </button>
    </div>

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
        {{ date('Y') }} The Village Purwokerto.
    </div>
    </footer>
</body>
</html>
