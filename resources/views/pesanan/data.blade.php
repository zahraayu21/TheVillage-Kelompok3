<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pesanan - The Village</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #fff;
            color: #333;
            font-family: 'Poppins', sans-serif;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button, input, textarea {
            font-family: inherit;
        }

        /* NAVBAR */
        .navbar {
            min-height: 76px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            padding: 15px 7%;
            border-bottom: 1px solid #eee;
            background: #fff;
        }

        .logo {
            color: #e94e0b;
            font-size: 21px;
            font-weight: 800;
            white-space: nowrap;
        }

        .nav-links {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 25px;
            font-size: 13px;
            font-weight: 500;
        }

        .nav-links a:hover,
        .nav-links a.active {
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

        /* CONTAINER */
        .container {
            width: min(1120px, calc(100% - 48px));
            margin: 38px auto 65px;
        }

        /* PROGRESS */
        .progress {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-bottom: 42px;
        }

        .progress-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding-bottom: 13px;
            border-bottom: 3px solid #eee;
            color: #aaa;
            font-size: 12px;
            font-weight: 600;
        }

        .progress-number {
            width: 29px;
            height: 29px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            border-radius: 50%;
            background: #eee;
            color: #777;
        }

        .progress-item.active {
            color: #e94e0b;
            border-color: #e94e0b;
        }

        .progress-item.active .progress-number {
            color: #fff;
            background: #e94e0b;
        }

        /* JUDUL */
        .eyebrow {
            color: #e94e0b;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        h1 {
            margin: 8px 0;
            font-size: 29px;
            font-weight: 700;
        }

        .intro {
            margin: 0;
            color: #777;
            font-size: 13px;
            line-height: 1.8;
        }

        /* LAYOUT UTAMA */
        .order-layout {
            display: grid;
            grid-template-columns: 1.15fr .85fr;
            align-items: start;
            gap: 25px;
            margin-top: 30px;
        }

        .card {
            padding: 27px;
            border: 1px solid #ededed;
            border-radius: 13px;
            background: #fff;
            box-shadow: 0 4px 18px rgba(0,0,0,.035);
        }

        .section-title {
            margin: 0 0 23px;
            font-size: 18px;
            font-weight: 700;
        }

        .section-description {
            margin: -14px 0 22px;
            color: #888;
            font-size: 12px;
            line-height: 1.7;
        }

        /* FORM */
        .form-group {
            margin-bottom: 19px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 12px;
            font-weight: 600;
        }

        .form-group input,
        .form-group textarea {
            display: block;
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #dedede;
            border-radius: 8px;
            background: #fff;
            color: #333;
            font-size: 12px;
            outline: none;
            transition: border-color .2s, box-shadow .2s;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            border-color: #e94e0b;
            box-shadow: 0 0 0 3px rgba(233,78,11,.08);
        }

        .form-group textarea {
            min-height: 105px;
            resize: vertical;
        }

        .field-error {
            margin-top: 6px;
            color: #dc2626;
            font-size: 11px;
        }

        /* RINGKASAN */
        .summary-date {
            display: flex;
            flex-direction: column;
            gap: 5px;
            margin-bottom: 16px;
            padding: 14px;
            border-radius: 9px;
            background: #fff4ed;
            color: #9b4825;
            font-size: 12px;
        }

        .summary-date strong {
            color: #d94d12;
            font-size: 13px;
        }

        .summary-ticket {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 15px 0;
            border-bottom: 1px solid #eee;
        }

        .summary-ticket img {
            width: 78px;
            height: 68px;
            flex-shrink: 0;
            border-radius: 8px;
            object-fit: cover;
        }

        .ticket-info {
            flex: 1;
            min-width: 0;
        }

        .ticket-info h3 {
            margin: 0 0 5px;
            font-size: 12px;
            font-weight: 700;
        }

        .ticket-info p {
            margin: 0;
            color: #888;
            font-size: 11px;
            line-height: 1.7;
        }

        .subtotal {
            color: #e94e0b;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .summary-total {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-top: 19px;
            padding-top: 17px;
            border-top: 1px solid #ddd;
            font-size: 13px;
            font-weight: 600;
        }

        .summary-total strong {
            color: #e94e0b;
            font-size: 19px;
            font-weight: 700;
        }

        .summary-note {
            margin-top: 13px;
            color: #888;
            font-size: 10px;
            line-height: 1.7;
        }

        /* TOMBOL */
        .actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-top: 24px;
        }

        .button {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            min-height: 44px;
            padding: 11px 20px;
            border: 1px solid #e94e0b;
            border-radius: 8px;
            background: #fff;
            color: #e94e0b;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: .2s;
        }

        .button:hover {
            opacity: .88;
            transform: translateY(-1px);
        }

        .button.primary {
            border-color: #e94e0b;
            background: #e94e0b;
            color: #fff;
        }

        .button.primary:hover {
            background: #d94308;
        }

        /* TIKET LAINNYA */
        .other-tickets {
            margin-top: 55px;
        }

        .other-tickets h2 {
            margin: 0 0 7px;
            font-size: 21px;
        }

        .other-description {
            margin: 0 0 23px;
            color: #777;
            font-size: 12px;
            line-height: 1.8;
        }

        .ticket-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .ticket-card {
            overflow: hidden;
            border: 1px solid #e9e9e9;
            border-radius: 11px;
            background: #fff;
            transition: .2s;
        }

        .ticket-card:hover {
            box-shadow: 0 7px 20px rgba(0,0,0,.07);
            transform: translateY(-3px);
        }

        .ticket-card img {
            display: block;
            width: 100%;
            height: 155px;
            object-fit: cover;
        }

        .ticket-card-body {
            padding: 17px;
        }

        .ticket-card-body h3 {
            margin: 0 0 7px;
            font-size: 14px;
        }

        .ticket-card-body p {
            min-height: 35px;
            margin: 0;
            color: #888;
            font-size: 11px;
            line-height: 1.7;
        }

        .ticket-card-price {
            margin: 13px 0;
            color: #e94e0b;
            font-size: 16px;
            font-weight: 700;
        }

        .quantity-label {
            display: block;
            margin-bottom: 7px;
            font-size: 11px;
            font-weight: 600;
        }

        .ticket-card-body input {
            width: 100%;
            margin-bottom: 12px;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 7px;
            font-size: 12px;
        }

        .ticket-card-body button {
            width: 100%;
        }

        /* PESAN ERROR */
        .error-box {
            margin: 20px 0;
            padding: 14px 17px;
            border: 1px solid #f3b4b4;
            border-radius: 8px;
            background: #fff0f0;
            color: #b42318;
            font-size: 12px;
        }

        /* FOOTER */
        footer {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
            padding: 28px 7%;
            border-top: 1px solid rgba(255, 255, 255, .25);
            background: #DF520E;
            color: #fff;
            font-size: 11px;
        }

        .footer-brand {
            color: #fff;
            font-weight: 700;
            font-size: 15px;
        }

        @media (max-width: 850px) {
            .order-layout {
                grid-template-columns: 1fr;
            }

            .ticket-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 580px) {
            .navbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .nav-links {
                gap: 13px;
                font-size: 11px;
            }

            .container {
                width: calc(100% - 30px);
                margin-top: 25px;
            }

            .progress {
                gap: 7px;
            }

            .progress-item {
                align-items: flex-start;
                flex-direction: column;
                font-size: 9px;
            }

            .progress-number {
                width: 25px;
                height: 25px;
            }

            h1 {
                font-size: 24px;
            }

            .card {
                padding: 19px;
            }

            .ticket-grid {
                grid-template-columns: 1fr;
            }

            .actions {
                flex-direction: column-reverse;
                align-items: stretch;
            }

            .actions .button {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <header class="navbar">
        <a href="{{ route('home') }}" class="logo">THE VILLAGE</a>

        <nav class="nav-links">
            <a href="{{ route('home') }}">Beranda</a>
            <a href="{{ route('tiket.index') }}">Tiket</a>
            <a href="{{ route('tentang-kami.index') }}">Tentang Kami</a>
            <a href="{{ route('area-wisata.index') }}">Area Wisata</a>
            <a href="{{ route('faq.index') }}">Bantuan</a>
            <a class="profile-button" href="{{ route('profile.edit') }}">Profil</a>
        </nav>
    </header>

    <main class="container">

        <!-- PROGRESS PEMESANAN -->
        <div class="progress">
            <div class="progress-item">
                <span class="progress-number">1</span>
                <span>Pilih Tiket</span>
            </div>

            <div class="progress-item active">
                <span class="progress-number">2</span>
                <span>Data Pesanan</span>
            </div>

            <div class="progress-item">
                <span class="progress-number">3</span>
                <span>Pembayaran</span>
            </div>

            <div class="progress-item">
                <span class="progress-number">4</span>
                <span>E-Tiket</span>
            </div>
        </div>

        <!-- JUDUL -->
        <div class="page-heading">
            <span class="eyebrow">Langkah 2 dari 4</span>
            <h1>Data Pesanan</h1>
            <p class="intro">
                Lengkapi informasi pemesan dan periksa kembali detail tiket
                sebelum melanjutkan ke pembayaran.
            </p>
        </div>

        @if ($errors->any())
            <div class="error-box">
                <strong>Periksa kembali data kamu:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('error'))
            <div class="error-box">
                {{ session('error') }}
            </div>
        @endif

        <!-- FORM UTAMA DAN RINGKASAN -->
        <div class="order-layout">

            <!-- INFORMASI PEMESAN -->
            <section>
                <form action="{{ route('pesanan.store') }}" method="POST">
                    @csrf

                    <div class="card">
                        <h2 class="section-title">Informasi Pemesan</h2>
                        <p class="section-description">
                            Pastikan informasi yang kamu masukkan sudah benar.
                        </p>

                        <div class="form-group">
                            <label for="nama_pemesan">Nama Lengkap</label>
                            <input
                                type="text"
                                id="nama_pemesan"
                                name="nama_pemesan"
                                value="{{ old('nama_pemesan', $user->nama_lengkap) }}"
                                minlength="3"
                                maxlength="255"
                                pattern="[A-Za-zÀ-ÿ ]+"
                                title="Nama hanya boleh berisi huruf dan spasi."
                                placeholder="Masukkan nama lengkap"
                                required
                            >
                            @error('nama_pemesan')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="email_pemesan">Email</label>
                            <input
                                type="email"
                                id="email_pemesan"
                                name="email_pemesan"
                                value="{{ old('email_pemesan', $user->email) }}"
                                maxlength="255"
                                placeholder="Contoh: nama@gmail.com"
                                required
                            >
                            @error('email_pemesan')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="no_hp_pemesan">Nomor HP</label>
                            <input
                                type="tel"
                                id="no_hp_pemesan"
                                name="no_hp_pemesan"
                                value="{{ old('no_hp_pemesan', $user->no_telepon) }}"
                                inputmode="numeric"
                                pattern="[0-9]{10,15}"
                                minlength="10"
                                maxlength="15"
                                oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 15)"
                                placeholder="Contoh: 081234567890"
                                title="Nomor HP harus terdiri dari 10–15 digit angka."
                                required
                            >
                            @error('no_hp_pemesan')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="alamat_pemesan">Alamat</label>
                            <textarea
                                id="alamat_pemesan"
                                name="alamat_pemesan"
                                minlength="10"
                                maxlength="1000"
                                placeholder="Masukkan alamat lengkap, termasuk nama jalan, nomor rumah, kelurahan, dan kecamatan."
                                required
                            >{{ old('alamat_pemesan', $user->alamat) }}</textarea>
                            @error('alamat_pemesan')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="actions">
                        <a href="{{ route('tiket.index') }}" class="button">
                            Kembali
                        </a>

                        <button type="submit" class="button primary">
                            Lanjutkan ke Pembayaran &rarr;
                        </button>
                    </div>
                </form>
            </section>

            <!-- RINGKASAN PESANAN -->
            <aside class="card">
                <h2 class="section-title">Ringkasan Pesanan</h2>

                <div class="summary-date">
                    <span>Tanggal Kunjungan</span>
                    <strong>
                        {{ \Carbon\Carbon::parse($pesananDraft['tanggal_kunjungan'])->translatedFormat('l, d F Y') }}
                    </strong>
                </div>

                @php
                    $totalPesanan = 0;
                @endphp

                @foreach ($selectedTickets as $item)
                    @php
                        $jumlah = (int) ($pesananDraft['items'][$item->tiket_id]['jumlah'] ?? 0);
                        $harga = (float) $item->harga;
                        $subtotal = $harga * $jumlah;
                        $totalPesanan += $subtotal;

                        $namaTiket = strtolower($item->nama_tiket ?? '');

                        if (str_contains($namaTiket, 'reguler')) {
                            $gambar = asset('images/gambar1.jpeg');
                        } elseif (str_contains($namaTiket, 'terusan')) {
                            $gambar = asset('images/gambar2.jpeg');
                        } elseif (str_contains($namaTiket, 'outing')) {
                            $gambar = asset('images/outingclass.jpeg');
                        } else {
                            $gambar = $item->gambar_url;
                        }
                    @endphp

                    <div class="summary-ticket">
                        @if ($gambar)
                            <img src="{{ $gambar }}" alt="{{ $item->nama_tiket }}">
                        @endif

                        <div class="ticket-info">
                            <h3>{{ $item->nama_tiket }}</h3>
                            <p>
                                {{ $jumlah }} tiket ×
                                Rp{{ number_format($harga, 0, ',', '.') }}
                            </p>
                        </div>

                        <div class="subtotal">
                            Rp{{ number_format($subtotal, 0, ',', '.') }}
                        </div>
                    </div>
                @endforeach

                <div class="summary-total">
                    <span>Total Pembayaran</span>
                    <strong>
                        Rp{{ number_format($totalPesanan, 0, ',', '.') }}
                    </strong>
                </div>

                <p class="summary-note">
                    Total pembayaran dihitung berdasarkan jenis dan jumlah
                    tiket yang kamu pilih.
                </p>
            </aside>

        </div>

        <!-- PILIH TIKET LAINNYA -->
        @if ($availableTickets->isNotEmpty())
            <section class="other-tickets">
                <h2>Pilih Tiket Lainnya</h2>
                <p class="other-description">
                    Ingin menambahkan jenis tiket lain? Kamu bisa memilihnya
                    di bawah ini sebelum melanjutkan pemesanan.
                </p>

                <div class="ticket-grid">
                    @foreach ($availableTickets as $tiket)
                        @php
                            $namaTiketLain = strtolower($tiket->nama_tiket ?? '');

                            if (str_contains($namaTiketLain, 'reguler')) {
                                $gambarLain = asset('images/gambar1.jpeg');
                            } elseif (str_contains($namaTiketLain, 'terusan')) {
                                $gambarLain = asset('images/gambar2.jpeg');
                            } elseif (str_contains($namaTiketLain, 'outing')) {
                                $gambarLain = asset('images/outingclass.jpeg');
                            } else {
                                $gambarLain = $tiket->gambar_url;
                            }
                        @endphp

                        <article class="ticket-card">
                            @if ($gambarLain)
                                <img src="{{ $gambarLain }}" alt="{{ $tiket->nama_tiket }}">
                            @endif

                            <div class="ticket-card-body">
                                <h3>{{ $tiket->nama_tiket }}</h3>

                                <p>
                                    {{ $tiket->deskripsi ?? 'Nikmati pengalaman wisata di The Village Purwokerto.' }}
                                </p>

                                <div class="ticket-card-price">
                                    Rp{{ number_format($tiket->harga, 0, ',', '.') }}
                                </div>

                                <form
                                    action="{{ route('pesanan.data.store') }}"
                                    method="POST"
                                >
                                    @csrf

                                    <input
                                        type="hidden"
                                        name="tanggal_kunjungan"
                                        value="{{ $pesananDraft['tanggal_kunjungan'] }}"
                                    >

                                    <input
                                        type="hidden"
                                        name="items[{{ $tiket->tiket_id }}][dipilih]"
                                        value="1"
                                    >

                                    <label class="quantity-label" for="jumlah-{{ $tiket->tiket_id }}">
                                        Jumlah Tiket
                                    </label>

                                    <input
                                        type="number"
                                        id="jumlah-{{ $tiket->tiket_id }}"
                                        name="items[{{ $tiket->tiket_id }}][jumlah]"
                                        value="1"
                                        min="1"
                                        required
                                    >

                                    <button type="submit" class="button primary">
                                        + Tambahkan Tiket
                                    </button>
                                </form>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif

    </main>

    <!-- FOOTER -->
    <footer>
        <div>
            <div class="footer-brand">THE VILLAGE</div>
            <p>Wisata keluarga dan edukasi di Purwokerto.</p>
        </div>

        <div>
            <p>&copy; {{ date('Y') }} The Village Purwokerto. All Rights Reserved.</p>
        </div>
    </footer>

</body>
</html>