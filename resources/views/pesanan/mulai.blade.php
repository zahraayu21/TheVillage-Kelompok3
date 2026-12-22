<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Tiket - The Village</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            color: #333;
            font-family: Arial, Helvetica, sans-serif;
            background: #fff;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        /* NAVBAR */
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
            display: flex;
            align-items: center;
            color: #e94e0b;
            font-size: 17px;
            font-weight: 800;
        }

        .logo img {
            display: block;
            width: 60px;
            height: auto;
        }

        .nav-links {
            display: flex;
            flex-wrap: wrap;
            gap: 26px;
            font-size: 13px;
        }

        .nav-links a:hover,
        .nav-links a.active {
            color: #e94e0b;
            font-weight: 600;
        }

        .nav-links a.active {
            border-bottom: 2px solid #e94e0b;
            padding-bottom: 3px;
        }

        .account-links {
            display: flex;
            align-items: center;
            gap: 22px;
            font-size: 13px;
        }

        .account-links a:hover {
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

        .btn-daftar {
            display: inline-block;
            padding: 10px 16px;
            border: 0;
            border-radius: 7px;
            background: #e94e0b;
            color: #fff !important;
            font-size: 13px;
            font-weight: 700;
        }

        /* CONTAINER */
        .container {
            width: min(100% - 40px, 1100px);
            margin: 28px auto 64px;
        }

        /* STEPPER */
        .stepper {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 38px;
        }

        .step {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            font-weight: 600;
            color: #555;
            white-space: nowrap;
        }

        .step.active {
            color: #e94e0b;
        }

        .step-number {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: #4a4a4a;
            color: #fff;
            font-size: 12px;
            font-weight: 700;
        }

        .step.active .step-number {
            background: #e94e0b;
        }

        .step-line {
            flex: 1;
            height: 1px;
            background: #dcdcdc;
        }

        /* ERROR BOX */
        .error-box {
            margin: 0 0 24px;
            padding: 14px 18px;
            border: 1px solid #f3b4b4;
            border-radius: 8px;
            background: #fff0f0;
            color: #b42318;
            font-size: 13px;
        }

        /* MAIN 2-COLUMN LAYOUT */
        .ticket-detail {
            display: grid;
            grid-template-columns: 1.05fr 1fr;
            gap: 36px;
            align-items: start;
        }

        /* LEFT COLUMN */
        .left-header h1 {
            margin: 0 0 6px;
            font-size: 28px;
            color: #222;
        }

        .left-header p {
            margin: 0 0 20px;
            color: #666;
            font-size: 13px;
            line-height: 1.5;
        }

        .ticket-photo {
            display: block;
            width: 100%;
            height: 280px;
            object-fit: cover;
            border-radius: 12px;
        }

        .booking-info {
            margin-top: 26px;
        }

        .booking-info h2 {
            margin: 0 0 16px;
            font-size: 19px;
            color: #222;
        }

        .form-group {
            margin-bottom: 16px;
            max-width: 340px;
        }

        .form-group label {
            display: block;
            margin-bottom: 7px;
            font-weight: 600;
            font-size: 13px;
            color: #333;
        }

        .form-group input[type="date"] {
            width: 100%;
            padding: 11px 13px;
            border: 1px solid #ccc;
            border-radius: 7px;
            font-size: 13px;
            font-family: inherit;
            color: #333;
            background: #fff;
        }

        .form-group input[type="date"]:focus {
            outline: none;
            border-color: #e94e0b;
        }

        /* QUANTITY INPUT */
        .qty-wrapper {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border: 1px solid #ccc;
            border-radius: 7px;
            padding: 5px 10px 5px 13px;
            background: #fff;
        }

        .qty-wrapper:focus-within {
            border-color: #e94e0b;
        }

        .qty-wrapper input[type="number"] {
            border: 0;
            outline: none;
            width: 100%;
            font-size: 13px;
            font-family: inherit;
            color: #333;
            background: transparent;
            -moz-appearance: textfield;
        }

        .qty-wrapper input[type="number"]::-webkit-outer-spin-button,
        .qty-wrapper input[type="number"]::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        .qty-controls {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-shrink: 0;
        }

        .qty-btn {
            width: 26px;
            height: 26px;
            border: 1px solid #ccc;
            border-radius: 5px;
            background: #fff;
            color: #444;
            font-size: 15px;
            font-weight: 700;
            line-height: 1;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .qty-btn:hover {
            border-color: #e94e0b;
            color: #e94e0b;
        }

        /* RIGHT COLUMN CARD */
        .right-card {
            border: 1px solid #e5e5e5;
            border-radius: 14px;
            padding: 28px;
            background: #fff;
            display: flex;
            flex-direction: column;
            min-height: 390px;
            justify-content: space-between;
        }

        .right-card h2 {
            margin: 0 0 8px;
            font-size: 26px;
            color: #222;
        }

        .ticket-price {
            color: #e94e0b;
            font-size: 24px;
            font-weight: 800;
            margin-bottom: 22px;
        }

        .ticket-price span {
            color: #666;
            font-size: 15px;
            font-weight: 400;
        }

        .right-card h3 {
            margin: 0 0 10px;
            font-size: 14px;
            color: #222;
        }

        .included-list {
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .included-list li {
            position: relative;
            padding-left: 20px;
            margin-bottom: 9px;
            color: #555;
            font-size: 13px;
            line-height: 1.5;
        }

        .included-list li::before {
            content: "✓";
            position: absolute;
            left: 0;
            color: #555;
            font-weight: 700;
        }

        .notice {
            margin-top: 28px;
            padding: 12px 14px;
            border-radius: 7px;
            background: #fff3ed;
            color: #9b4825;
            font-size: 12px;
            line-height: 1.5;
        }

        /* ACTIONS */
        .actions {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 14px;
            margin-top: 22px;
        }

        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            min-width: 125px;
            padding: 11px 22px;
            border: 1px solid #e94e0b;
            border-radius: 7px;
            background: #fff;
            color: #e94e0b;
            font-weight: 700;
            cursor: pointer;
            font-size: 13px;
            font-family: inherit;
        }

        .button.primary {
            background: #e94e0b;
            color: #fff;
        }

        .button:hover {
            opacity: 0.9;
        }

        /* FOOTER */
        footer {
            display: grid;
            grid-template-columns: 1.3fr .9fr 1.1fr 1.1fr;
            gap: 28px;
            margin-top: 40px;
            padding: 28px 7%;
            border-top: 1px solid rgba(255, 255, 255, .25);
            color: #fff;
            font-size: 12px;
            background: #DF520E;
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
            max-width: 210px;
            line-height: 1.6;
        }

        .footer-copyright {
            grid-column: 1 / -1;
            padding-top: 12px;
            border-top: 1px solid rgba(255, 255, 255, .25);
            font-size: 11px;
        }

        @media (max-width: 800px) {
            .navbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .stepper {
                overflow-x: auto;
                padding-bottom: 6px;
            }

            .ticket-detail {
                grid-template-columns: 1fr;
                gap: 24px;
            }

            .form-group {
                max-width: 100%;
            }

            .right-card {
                min-height: auto;
            }

            .actions {
                justify-content: stretch;
            }

            .actions .button {
                flex: 1;
            }

            footer {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <header class="navbar">
        <a class="logo" href="{{ route('home') }}" aria-label="Beranda The Village">
            <img
                src="{{ asset('images/logo-the-village.jpeg') }}"
                alt="Logo The Village"
            >
        </a>

        <nav class="nav-links" aria-label="Navigasi utama">
            <a href="{{ route('home') }}">Beranda</a>
            <a class="active" href="{{ route('home') }}#tiket">Tiket</a>
            <a href="{{ route('tentang-kami.index') }}">Tentang Kami</a>
            <a href="{{ route('area-wisata.index') }}">Area Wisata</a>
            <a href="{{ route('faq.index') }}">Bantuan</a>
        </nav>

        <div class="account-links">
            @auth
                <a class="profile-button" href="{{ route('profile.edit') }}">
                    Profil
                </a>
            @else
                <a href="{{ route('login') }}">Masuk</a>
                <a class="btn-daftar" href="{{ route('register') }}">Daftar</a>
            @endauth
        </div>
    </header>


    <!-- KONTEN PEMESANAN -->
    <main class="container">

        <!-- STEPPER -->
        <div class="stepper" aria-label="Langkah pemesanan">
            <div class="step active">
                <span class="step-number">1</span>
                <span>Pilih Tiket</span>
            </div>

            <div class="step-line"></div>

            <div class="step">
                <span class="step-number">2</span>
                <span>Data Pemesan</span>
            </div>

            <div class="step-line"></div>

            <div class="step">
                <span class="step-number">3</span>
                <span>Pembayaran</span>
            </div>

            <div class="step-line"></div>

            <div class="step">
                <span class="step-number">4</span>
                <span>Konfirmasi</span>
            </div>
        </div>


        <!-- PESAN ERROR VALIDASI -->
        @if ($errors->any())
            <div class="error-box">
                <strong>Periksa kembali data pemesananmu:</strong>

                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif


        @php
            $namaTiket = strtolower($tiket->nama_tiket);

            $fotoTiket = match (true) {
                str_contains($namaTiket, 'reguler') => 'gambar1.jpeg',
                str_contains($namaTiket, 'terusan') => 'gambar2.jpeg',
                str_contains($namaTiket, 'outing') => 'outingclass.jpeg',
                default => null,
            };

            $catatanTiket = match (true) {
                str_contains($namaTiket, 'reguler') => 'Tidak termasuk : wahana berbayar tertentu',
                str_contains($namaTiket, 'terusan') => 'Catatan : harga berlaku per orang untuk tanggal kunjungan terpilih',
                str_contains($namaTiket, 'outing') => 'Catatan : untuk kunjungan kelompok, hubungi kami melalui halaman Bantuan',
                default => 'Pastikan tanggal kunjungan dan jumlah tiket sudah sesuai sebelum melanjutkan pemesanan.',
            };
        @endphp


        <!-- FORM DETAIL TIKET -->
        <form
            method="POST"
            action="{{ route('pesanan.data.store') }}"
        >
            @csrf

            <input
                type="hidden"
                name="items[{{ $tiket->tiket_id }}][dipilih]"
                value="1"
            >

            <div class="ticket-detail">

                <!-- KOLOM KIRI -->
                <div class="left-column">

                    <div class="left-header">
                        <h1>{{ $tiket->nama_tiket }}</h1>

                        <p>
                            {{ $tiket->deskripsi_singkat }}
                        </p>
                    </div>

                    <img
                        class="ticket-photo"
                        src="{{ $fotoTiket ? asset('images/' . $fotoTiket) : $tiket->gambar_url }}"
                        alt="Foto {{ $tiket->nama_tiket }}"
                    >

                    <div class="booking-info">
                        <h2>Informasi Pesanan</h2>

                        <div class="form-group">
                            <label for="tanggal_kunjungan">
                                Tanggal kunjungan
                            </label>

                            <input
                                type="date"
                                id="tanggal_kunjungan"
                                name="tanggal_kunjungan"
                                min="{{ date('Y-m-d') }}"
                                value="{{ old('tanggal_kunjungan') }}"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label for="jumlah_tiket">
                                Jumlah Tiket
                            </label>

                            <div class="qty-wrapper">
                                <input
                                    type="number"
                                    id="jumlah_tiket"
                                    name="items[{{ $tiket->tiket_id }}][jumlah]"
                                    min="1"
                                    value="{{ old('items.' . $tiket->tiket_id . '.jumlah', 1) }}"
                                    required
                                >

                                <div class="qty-controls">
                                    <button
                                        type="button"
                                        class="qty-btn"
                                        onclick="ubahJumlah(-1)"
                                        aria-label="Kurangi jumlah tiket"
                                    >
                                        −
                                    </button>

                                    <button
                                        type="button"
                                        class="qty-btn"
                                        onclick="ubahJumlah(1)"
                                        aria-label="Tambah jumlah tiket"
                                    >
                                        +
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>


                <!-- KOLOM KANAN -->
                <div class="right-column">

                    <div class="right-card">
                        <div>
                            <h2>{{ $tiket->nama_tiket }}</h2>

                            <div class="ticket-price">
                                Rp {{ number_format((float) $tiket->harga, 0, ',', '.') }}
                                <span>/ orang</span>
                            </div>

                            <h3>Termasuk</h3>

                            <ul class="included-list">
                                @foreach (preg_split('/[\r\n,;]+/', (string) $tiket->fasilitas_termasuk) as $item)
                                    @if (trim($item) !== '')
                                        <li>{{ trim($item) }}</li>
                                    @endif
                                @endforeach
                            </ul>
                        </div>

                        <div class="notice">
                            {{ $catatanTiket }}
                        </div>
                    </div>

                    <div class="actions">
                        <a
                            href="{{ route('home') }}#tiket"
                            class="button"
                        >
                            ← Kembali
                        </a>

                        <button
                            type="submit"
                            class="button primary"
                        >
                            Lanjutkan
                        </button>
                    </div>

                </div>

            </div>

        </form>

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


    <script>
        function ubahJumlah(delta) {
            const input = document.getElementById('jumlah_tiket');
            const nilaiSekarang = parseInt(input.value, 10) || 1;
            const nilaiBaru = Math.max(1, nilaiSekarang + delta);

            input.value = nilaiBaru;
        }
    </script>

</body>
</html>
