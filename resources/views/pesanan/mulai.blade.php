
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

        .navbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 16px 7%;
            border-bottom: 1px solid #eee;
        }

        .logo {
            color: #e94e0b;
            font-size: 17px;
            font-weight: 800;
        }

        .nav-links {
            display: flex;
            flex-wrap: wrap;
            gap: 22px;
            font-size: 13px;
        }

        .container {
            width: min(100% - 40px, 1000px);
            margin: 32px auto 64px;
        }

        .breadcrumb {
            margin-bottom: 32px;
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
            font-size: clamp(27px, 4vw, 38px);
        }

        .intro {
            color: #777;
            font-size: 14px;
            line-height: 1.6;
        }

        .booking-section {
            margin-top: 30px;
        }

        .booking-section h2 {
            margin-bottom: 8px;
            font-size: 22px;
        }

        .section-description {
            margin-bottom: 22px;
            color: #777;
            font-size: 14px;
        }

        .ticket-option {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 14px;
            padding: 20px;
            border: 1px solid #e8e8e8;
            border-radius: 12px;
            transition: border-color 0.2s;
        }

        .ticket-option:focus-within {
            border-color: #e94e0b;
        }

        .ticket-info {
            flex: 1;
        }

        .ticket-choice {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
        }

        .ticket-choice input {
            width: 17px;
            height: 17px;
            accent-color: #e94e0b;
            cursor: pointer;
        }

        .ticket-description {
            margin: 10px 0;
            color: #777;
            font-size: 13px;
            line-height: 1.5;
        }

        .ticket-price {
            color: #e94e0b;
            font-size: 17px;
            font-weight: 800;
        }

        .ticket-price span {
            color: #777;
            font-size: 12px;
            font-weight: 400;
        }

        .quantity-field {
            width: 145px;
            flex-shrink: 0;
        }

        .quantity-field label {
            display: block;
            margin-bottom: 8px;
            font-size: 12px;
            font-weight: 700;
        }

        .quantity-field input {
            width: 100%;
            padding: 11px;
            border: 1px solid #ddd;
            border-radius: 7px;
            font-size: 14px;
        }

        .date-field {
            margin-top: 28px;
            padding: 22px;
            border: 1px solid #e8e8e8;
            border-radius: 12px;
        }

        .date-field label {
            display: block;
            margin-bottom: 12px;
            font-size: 15px;
            font-weight: 700;
        }

        .date-field input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 7px;
            font-size: 14px;
        }

        .notice {
            margin-top: 20px;
            padding: 14px;
            border-radius: 8px;
            background: #fff3ed;
            color: #9b4825;
            font-size: 13px;
            line-height: 1.6;
        }

        .error-message {
            margin-top: 6px;
            color: #dc2626;
            font-size: 13px;
        }

        .error-box {
            margin: 20px 0;
            padding: 14px 18px;
            border: 1px solid #f3b4b4;
            border-radius: 8px;
            background: #fff0f0;
            color: #b42318;
            font-size: 13px;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 25px;
        }

        .button {
            display: inline-block;
            padding: 13px 20px;
            border: 1px solid #e94e0b;
            border-radius: 8px;
            color: #e94e0b;
            font-weight: 700;
            cursor: pointer;
            font-size: 14px;
        }

        .button.primary {
            background: #e94e0b;
            color: #fff;
        }

        .button:hover {
            opacity: 0.9;
        }

        footer {
            padding: 24px 7%;
            border-top: 1px solid #eee;
            color: #777;
            font-size: 12px;
        }

        @media (max-width: 700px) {
            .navbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .ticket-option {
                align-items: flex-start;
                flex-direction: column;
            }

            .quantity-field {
                width: 100%;
            }

            .actions {
                flex-direction: column;
            }

            .actions .button {
                text-align: center;
            }
        }
        .ticket-detail {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 30px;
    margin-top: 25px;
}

.ticket-photo {
    width: 100%;
    height: 235px;
    object-fit: cover;
    border-radius: 12px;
}

.booking-info {
    margin-top: 25px;
}

.form-group {
    margin-bottom: 18px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    font-size: 13px;
}

.form-group input {
    width: 100%;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 7px;
}

.included-description {
    color: #666;
    font-size: 14px;
    line-height: 1.6;
}

@media (max-width: 700px) {
    .ticket-detail {
        grid-template-columns: 1fr;
    }
}
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <header class="navbar">
        <a class="logo" href="{{ route('home') }}">
            THE VILLAGE
        </a>

        <nav class="nav-links" aria-label="Navigasi utama">
            <a href="{{ route('home') }}">Beranda</a>
            <a href="{{ route('home') }}#tiket">Tiket</a>
            <a href="{{ route('tentang-kami.index') }}">Tentang Kami</a>
            <a href="{{ route('area-wisata.index') }}">Area Wisata</a>
            <a href="{{ route('faq.index') }}">Bantuan</a>
        </nav>

        <a href="{{ route('profile.edit') }}">Profil</a>
    </header>


    <!-- KONTEN PEMESANAN -->
    <main class="container">

        <div class="breadcrumb">
            <a href="{{ route('home') }}">Beranda</a>
            / Tiket / Pemesanan
        </div>

        <div class="eyebrow">Rencanakan Kunjungan</div>

        <h1>Tiket pilihanmu</h1>

        <p class="intro">
            Pilih jenis tiket dan jumlah tiket yang ingin kamu pesan.
            Kamu bisa memilih beberapa jenis tiket sekaligus.
        </p>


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


        
<!-- FORM DETAIL TIKET -->
<form
    method="POST"
    action="{{ route('pesanan.data.store') }}"
>
    @csrf

    <!-- Identitas tiket yang dipilih -->
    <input
        type="hidden"
        name="items[{{ $tiket->tiket_id }}][dipilih]"
        value="1"
    >

    <div class="ticket-detail">

        <!-- INFORMASI TIKET -->
        <div class="ticket-information">

            @php
                $namaTiket = strtolower($tiket->nama_tiket);

                $fotoTiket = match (true) {
                    str_contains($namaTiket, 'reguler') => 'gambar1.jpeg',
                    str_contains($namaTiket, 'terusan') => 'gambar2.jpeg',
                    str_contains($namaTiket, 'outing') => 'outingclass.jpeg',
                    default => null,
                };
            @endphp

            <img
                class="ticket-photo"
                src="{{ $fotoTiket ? asset('images/' . $fotoTiket) : $tiket->gambar_url }}"
                alt="Foto {{ $tiket->nama_tiket }}"
            >

            <div class="booking-info">

                <h2>Informasi Pemesanan</h2>

                <div class="form-group">
                    <label for="tanggal_kunjungan">
                        Tanggal Kunjungan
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

                    <input
                        type="number"
                        id="jumlah_tiket"
                        name="items[{{ $tiket->tiket_id }}][jumlah]"
                        min="1"
                        value="{{ old('items.' . $tiket->tiket_id . '.jumlah', 1) }}"
                        required
                    >
                </div>

            </div>

        </div>

        <!-- DETAIL TIKET -->
        <div class="ticket-information">

            <div class="eyebrow">Tiket The Village</div>

            <h2>{{ $tiket->nama_tiket }}</h2>

            <div class="ticket-price">
                Rp {{ number_format((float) $tiket->harga, 0, ',', '.') }}

                <span>/ orang</span>
            </div>

            <h3>Fasilitas Termasuk</h3>

            <p class="included-description">
                {{ $tiket->fasilitas_termasuk }}
            </p>

            <div class="notice">
                Pastikan tanggal kunjungan dan jumlah tiket
                sudah sesuai sebelum melanjutkan pemesanan.
            </div>

            <div class="actions">

                <a
                    href="{{ route('home') }}#tiket"
                    class="button"
                >
                    Kembali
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
        &copy; {{ date('Y') }} The Village Purwokerto
    </footer>

</body>
</html>
