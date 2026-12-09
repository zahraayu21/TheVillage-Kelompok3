<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - The Village</title>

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
            text-decoration: none;
            color: inherit;
        }

        /* NAVBAR */
        .navbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
            padding: 15px 5%;
            border-bottom: 1px solid #eee;
        }

        .brand-logo {
            width: 45px;
            height: 35px;
            object-fit: contain;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 25px;
            font-size: 12px;
        }

        .nav-links a.active {
            color: #e94e0b;
            font-weight: 700;
        }

        .profile-icon {
            width: 27px;
            height: 27px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: #f1f1f1;
            font-size: 13px;
        }

        /* CONTAINER */
        .container {
            width: min(100% - 50px, 1050px);
            margin: 25px auto 60px;
        }

        /* PROGRESS */
        .progress {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .progress-item {
            display: flex;
            align-items: center;
            gap: 8px;
            padding-bottom: 10px;
            border-bottom: 2px solid #eee;
            color: #888;
            font-size: 11px;
        }

        .progress-number {
            width: 21px;
            height: 21px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            border-radius: 50%;
            background: #eee;
            color: #777;
            font-size: 10px;
        }

        .progress-item.done,
        .progress-item.active {
            color: #e94e0b;
            border-color: #e94e0b;
        }

        .progress-item.done .progress-number,
        .progress-item.active .progress-number {
            background: #e94e0b;
            color: white;
        }

        /* TITLE */
        .eyebrow {
            color: #e94e0b;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        h1 {
            margin: 8px 0;
            font-size: 27px;
        }

        .subtitle {
            margin: 0;
            color: #777;
            font-size: 12px;
            line-height: 1.6;
        }

        /* MAIN PAYMENT */
        .payment-layout {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 35px;
            margin-top: 28px;
        }

        .payment-card {
            min-width: 0;
        }

        .payment-card h2 {
            margin: 0 0 18px;
            font-size: 17px;
        }

        /* ORDER DETAIL */
        .detail-box {
            padding: 18px;
            border: 1px solid #e9e9e9;
            border-radius: 9px;
        }

        .ticket-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 15px;
            padding: 12px 0;
            border-bottom: 1px solid #eee;
        }

        .ticket-row:first-child {
            padding-top: 0;
        }

        .ticket-name {
            font-size: 12px;
            font-weight: 700;
        }

        .ticket-quantity {
            margin-top: 6px;
            color: #777;
            font-size: 11px;
        }

        .ticket-subtotal {
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-top: 17px;
        }

        .total-label {
            font-size: 13px;
            font-weight: 700;
        }

        .total-price {
            color: #e94e0b;
            font-size: 21px;
            font-weight: 800;
        }

        /* PAYMENT METHOD */
        .method-option {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 15px;
            border: 1.5px solid #e94e0b;
            border-radius: 8px;
            cursor: pointer;
        }

        .method-option input {
            accent-color: #e94e0b;
            width: 16px;
            height: 16px;
        }

        .method-info {
            flex: 1;
        }

        .method-name {
            font-size: 13px;
            font-weight: 700;
        }

        .method-description {
            margin-top: 5px;
            color: #777;
            font-size: 11px;
        }

        .qris-symbol {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 45px;
            height: 35px;
            border: 1px solid #ddd;
            border-radius: 5px;
            color: #222;
            font-size: 12px;
            font-weight: 800;
        }

        .payment-notice {
            margin-top: 15px;
            padding: 12px 14px;
            border-radius: 7px;
            background: #fff3ed;
            color: #a34b2a;
            font-size: 11px;
            line-height: 1.6;
        }

        .payment-error {
            margin-top: 12px;
            color: #dc2626;
            font-size: 12px;
        }

        /* BUTTON */
        .actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 22px;
        }

        .button {
            display: inline-block;
            padding: 10px 20px;
            border: 1px solid #e94e0b;
            border-radius: 6px;
            background: #fff;
            color: #e94e0b;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }

        .button.primary {
            background: #e94e0b;
            color: #fff;
        }

        .button:disabled {
            cursor: not-allowed;
            opacity: .65;
        }

        /* FOOTER */
        footer {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 35px;
            padding: 30px 7%;
            border-top: 1px solid #eee;
            color: #777;
            font-size: 11px;
        }

        .footer-brand {
            color: #e94e0b;
            font-size: 15px;
            font-weight: 800;
        }

        .footer-description {
            max-width: 200px;
            line-height: 1.6;
        }

        .footer-column strong {
            display: block;
            margin-bottom: 10px;
            color: #333;
        }

        .footer-column span {
            display: block;
            margin-bottom: 7px;
        }

        @media (max-width: 700px) {
            .navbar {
                align-items: flex-start;
                flex-wrap: wrap;
            }

            .nav-links {
                gap: 12px;
                flex-wrap: wrap;
            }

            .container {
                width: min(100% - 30px, 1050px);
            }

            .payment-layout {
                grid-template-columns: 1fr;
                gap: 25px;
            }

            .progress {
                gap: 7px;
            }

            .progress-item {
                align-items: flex-start;
                flex-direction: column;
                font-size: 9px;
            }

            footer {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <header class="navbar">

        <a href="{{ route('home') }}">
            <img
                class="brand-logo"
                src="{{ asset('images/logo-the-village.jpeg') }}"
                alt="Logo The Village"
            >
        </a>

        <nav class="nav-links">
            <a href="{{ route('home') }}">Beranda</a>
            <a href="{{ route('tiket.index') }}">Tiket</a>
            <a href="{{ route('tentang-kami.index') }}">Tentang Kami</a>
            <a href="{{ route('area-wisata.index') }}">Area Wisata</a>
            <a href="{{ route('faq.index') }}">Bantuan</a>
        </nav>

        <a class="profile-icon" href="{{ route('profile.edit') }}">
            👤
        </a>

    </header>


    <main class="container">

        <!-- PROGRESS -->
        <div class="progress">

            <div class="progress-item done">
                <span class="progress-number">✓</span>
                <span>Pilih Tiket</span>
            </div>

            <div class="progress-item done">
                <span class="progress-number">✓</span>
                <span>Data Pesanan</span>
            </div>

            <div class="progress-item active">
                <span class="progress-number">3</span>
                <span>Pembayaran</span>
            </div>

            <div class="progress-item">
                <span class="progress-number">4</span>
                <span>E-Tiket</span>
            </div>

        </div>


        <!-- TITLE -->
        <div class="eyebrow">
            Tahap Pembayaran
        </div>

        <h1>Pembayaran</h1>

        <p class="subtitle">
            Periksa detail pesanan dan pilih metode pembayaran
            untuk menyelesaikan transaksi.
        </p>


        <!-- PAYMENT CONTENT -->
        <div class="payment-layout">


            <!-- DETAIL PESANAN -->
            <section class="payment-card">

                <h2>Detail Pesanan</h2>

                <div class="detail-box">

                    @foreach ($pesanan->detailPesanans as $detail)

                        <div class="ticket-row">

                            <div>
                                <div class="ticket-name">
                                    Tiket {{ $detail->tiket->nama_tiket }}
                                </div>

                                <div class="ticket-quantity">
                                    {{ $detail->jumlah_tiket }} tiket
                                    × Rp {{ number_format((float) $detail->harga_satuan, 0, ',', '.') }}
                                </div>
                            </div>

                            <div class="ticket-subtotal">
                                Rp {{ number_format((float) $detail->subtotal, 0, ',', '.') }}
                            </div>

                        </div>

                    @endforeach


                    <div class="total-row">

                        <span class="total-label">
                            Total Pembayaran
                        </span>

                        <span class="total-price">
                            Rp {{ number_format((float) $pesanan->total_pembayaran, 0, ',', '.') }}
                        </span>

                    </div>

                </div>

            </section>


            <!-- METODE PEMBAYARAN -->
            <section class="payment-card">

                <h2>Metode Pembayaran</h2>

                <label class="method-option">

                    <input
                        type="radio"
                        name="metode_pembayaran"
                        value="qris"
                        checked
                    >

                    <div class="method-info">

                        <div class="method-name">
                            QRIS
                        </div>

                        <div class="method-description">
                            Pembayaran melalui QRIS.
                        </div>

                    </div>

                    <div class="qris-symbol">
                        QRIS
                    </div>

                </label>


                <div class="payment-notice">
                    Pastikan nominal pembayaran sesuai dengan
                    total pesanan. QRIS akan ditampilkan setelah
                    proses pembayaran melalui Midtrans berhasil dibuat.
                </div>


                @if (session('error'))
                    <div class="payment-error">
                        {{ session('error') }}
                    </div>
                @endif


                <div class="actions">

                    <a
                        href="{{ route('home') }}"
                        class="button"
                    >
                        Kembali
                    </a>

                    <!-- Akan dihubungkan ke Midtrans pada tahap berikutnya -->
                    <button
                        type="button"
                        class="button primary"
                        disabled
                    >
                        Lanjutkan
                    </button>

                </div>

            </section>

        </div>

    </main>


    <!-- FOOTER -->
    <footer>

        <div>
            <a href="{{ route('home') }}" class="footer-brand">
                THE VILLAGE
            </a>

            <p class="footer-description">
                Destinasi wisata keluarga dengan suasana
                yang hangat dan berkesan.
            </p>
        </div>

        <div class="footer-column">
            <strong>Navigasi</strong>
            <span>Beranda</span>
            <span>Tiket</span>
            <span>Tentang Kami</span>
        </div>

        <div class="footer-column">
            <strong>Kontak</strong>
            <span>+62 812-9063-8000</span>
            <span>thevillage@gmail.com</span>
        </div>

        <div class="footer-column">
            <strong>Media Sosial</strong>
            <span>Instagram: @thevillagepurwokerto</span>
            <span>Facebook: officethevillage</span>
        </div>

    </footer>

</body>
</html>
