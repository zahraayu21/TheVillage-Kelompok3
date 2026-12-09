<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pesanan - The Village</title>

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
            padding: 17px 7%;
            border-bottom: 1px solid #eee;
        }

        .logo {
            color: #e94e0b;
            font-size: 18px;
            font-weight: 800;
        }

        .nav-links {
            display: flex;
            flex-wrap: wrap;
            gap: 22px;
            font-size: 13px;
        }

        .container {
            width: min(100% - 40px, 1100px);
            margin: 32px auto 65px;
        }

        /* PROGRESS PEMESANAN */
        .progress {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 14px;
            margin-bottom: 38px;
        }

        .progress-item {
            display: flex;
            align-items: center;
            gap: 9px;
            padding-bottom: 12px;
            border-bottom: 3px solid #eee;
            color: #999;
            font-size: 12px;
            font-weight: 600;
        }

        .progress-number {
            display: grid;
            place-items: center;
            width: 26px;
            height: 26px;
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
            background: #e94e0b;
            color: white;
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
            font-size: 30px;
        }

        .intro {
            color: #777;
            font-size: 14px;
            line-height: 1.6;
        }

        /* KONTEN UTAMA */
        .order-layout {
            display: grid;
            grid-template-columns: 1.2fr .9fr;
            gap: 25px;
            margin-top: 28px;
        }

        .card {
            padding: 24px;
            border: 1px solid #e9e9e9;
            border-radius: 12px;
        }

        .section-title {
            margin: 0 0 22px;
            font-size: 19px;
        }

        /* FORM PEMESAN */
        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 13px;
            font-weight: 700;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 7px;
            font-family: inherit;
            font-size: 13px;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #e94e0b;
        }

        .form-group textarea {
            min-height: 95px;
            resize: vertical;
        }

        .field-error {
            margin-top: 6px;
            color: #dc2626;
            font-size: 12px;
        }

        /* RINGKASAN */
        .summary-date {
            margin-bottom: 18px;
            padding: 12px;
            border-radius: 8px;
            background: #fff3ed;
            color: #9b4825;
            font-size: 13px;
            line-height: 1.6;
        }

        .summary-ticket {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 15px 0;
            border-bottom: 1px solid #eee;
        }

        .summary-ticket img {
            width: 82px;
            height: 68px;
            flex-shrink: 0;
            object-fit: cover;
            border-radius: 8px;
        }

        .ticket-info {
            flex: 1;
            min-width: 0;
        }

        .ticket-info h3 {
            margin: 0 0 7px;
            font-size: 14px;
        }

        .ticket-info p {
            margin: 0;
            color: #777;
            font-size: 12px;
            line-height: 1.5;
        }

        .subtotal {
            color: #e94e0b;
            font-size: 13px;
            font-weight: 700;
            text-align: right;
            white-space: nowrap;
        }

        .summary-total {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-top: 20px;
            padding-top: 18px;
            border-top: 1px solid #ddd;
            font-size: 14px;
            font-weight: 700;
        }

        .summary-total strong {
            color: #e94e0b;
            font-size: 20px;
        }

        /* TOMBOL */
        .actions {
            display: flex;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 22px;
        }

        .button {
            display: inline-block;
            padding: 11px 18px;
            border: 1px solid #e94e0b;
            border-radius: 7px;
            background: #fff;
            color: #e94e0b;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
        }

        .button.primary {
            background: #e94e0b;
            color: white;
        }

        .button:hover {
            opacity: .9;
        }

        /* TIKET LAINNYA */
        .other-tickets {
            margin-top: 45px;
        }

        .other-tickets h2 {
            margin-bottom: 7px;
            font-size: 21px;
        }

        .other-description {
            margin-bottom: 22px;
            color: #777;
            font-size: 13px;
            line-height: 1.6;
        }

        .ticket-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .ticket-card {
            overflow: hidden;
            border: 1px solid #e8e8e8;
            border-radius: 11px;
        }

        .ticket-card img {
            display: block;
            width: 100%;
            height: 150px;
            object-fit: cover;
        }

        .ticket-card-body {
            padding: 16px;
        }

        .ticket-card-body h3 {
            margin: 0 0 8px;
            font-size: 15px;
        }

        .ticket-card-body p {
            min-height: 38px;
            color: #777;
            font-size: 12px;
            line-height: 1.5;
        }

        .ticket-card-price {
            margin: 12px 0;
            color: #e94e0b;
            font-size: 16px;
            font-weight: 800;
        }

        .quantity-label {
            display: block;
            margin-bottom: 7px;
            font-size: 12px;
            font-weight: 700;
        }

        .ticket-card-body input {
            width: 100%;
            margin-bottom: 12px;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 6px;
        }

        .ticket-card-body button {
            width: 100%;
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

        footer {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
            padding: 25px 7%;
            border-top: 1px solid #eee;
            color: #777;
            font-size: 12px;
        }

        @media (max-width: 800px) {
            .order-layout {
                grid-template-columns: 1fr;
            }

            .ticket-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 550px) {
            .navbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .progress {
                gap: 7px;
            }

            .progress-item {
                align-items: flex-start;
                flex-direction: column;
                font-size: 10px;
            }

            .ticket-grid {
                grid-template-columns: 1fr;
            }

            .card {
                padding: 17px;
            }

            .actions {
                flex-direction: column;
            }

            .actions .button {
                text-align: center;
            }
        }
    </style>


<!-- INFORMASI PEMESAN -->
<section class="card">

    <h2 class="section-title">Informasi Pemesan</h2>

    <!-- NAMA LENGKAP -->
    <div class="form-group">
        <label for="nama_pemesan">Nama Lengkap</label>
        <input
            type="text"
            id="nama_pemesan"
            name="nama_pemesan"
            value="{{ old('nama_pemesan', $user->nama_lengkap) }}"
            minlength="3"
            maxlength="255"
            pattern="[\p{L} ]+"
            title="Nama hanya boleh berisi huruf dan spasi."
            placeholder="Masukkan nama lengkap"
            required
        >
        @error('nama_pemesan')
            <div class="field-error">{{ $message }}</div>
        @enderror
    </div>

    <!-- EMAIL -->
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

    <!-- NOMOR HP -->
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

    <!-- ALAMAT -->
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

</section>
