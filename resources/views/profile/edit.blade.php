<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil - The Village</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #fff;
            color: #333;
            font-family: Arial, Helvetica, sans-serif;
        }

        .topbar {
            display: grid;
            grid-template-columns: 1fr auto 1fr;
            align-items: center;
            gap: 20px;
            padding: 16px 7%;
            border-bottom: 1px solid #eee;
        }
        .logo {
                 display: flex;
                align-items: center;
                text-decoration: none;
            }

        .logo img {
             display: block;
             width: 66px;
             height: auto;
            }

        .nav-links {
            display: flex;
            gap: 24px;
            color: #555;
            font-size: 13px;
        }

        .nav-links a {
            color: inherit;
            text-decoration: none;
        }

        .container {
            width: min(100% - 36px, 1050px);
            margin: 28px auto 60px;
        }

        .breadcrumb {
            margin-bottom: 24px;
            color: #777;
            font-size: 12px;
        }

        .profile-summary {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 22px;
            border: 1px solid #f07848;
            border-radius: 14px;
            background: #fff3ed;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .avatar {
            display: grid;
            width: 54px;
            height: 54px;
            place-items: center;
            border-radius: 50%;
            background: #d9dce3;
            font-size: 25px;
        }

        .user-info h1 {
            margin: 0 0 6px;
            font-size: 17px;
        }

        .user-info p {
            margin: 3px 0;
            color: #666;
            font-size: 12px;
        }

        .logout-button {
            padding: 10px 16px;
            border: 1px solid #e94e0b;
            border-radius: 7px;
            background: #fff;
            color: #e94e0b;
            cursor: pointer;
            font-weight: 600;
        }

        h2 {
            margin: 30px 0 8px;
            font-size: 20px;
        }

        .description {
            margin: 0 0 22px;
            color: #777;
            font-size: 13px;
        }

        .form-card {
            padding: 24px;
            border: 1px solid #eee;
            border-radius: 12px;
            box-shadow: 0 6px 22px rgba(0, 0, 0, 0.04);
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .full-width {
            grid-column: 1 / -1;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 13px;
            font-weight: 600;
        }

        input,
        textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font: inherit;
            font-size: 13px;
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        input:focus,
        textarea:focus {
            border-color: #e94e0b;
            outline: 2px solid rgba(233, 78, 11, 0.12);
        }

        .error {
            margin-top: 6px;
            color: #bd2525;
            font-size: 12px;
        }

        .success {
            margin-bottom: 18px;
            padding: 12px;
            border-radius: 8px;
            background: #eaf7ed;
            color: #276738;
            font-size: 13px;
        }

        .save-button {
            padding: 12px 20px;
            border: 0;
            border-radius: 8px;
            background: #e94e0b;
            color: white;
            cursor: pointer;
            font-weight: 700;
        }
                    /* E-Tiket */
                        .ticket-section {
                            margin-top: 30px;
                        }

                        .ticket-section h2 {
                            color: #e94e0b;
                        }

                        .ticket-grid {
                            display: grid;
                            grid-template-columns: repeat(2, minmax(0, 1fr));
                            gap: 24px;
                            margin-top: 28px;
                        }

                        .ticket-card {
                            padding: 22px;
                            border: 1px solid #e5e5e5;
                            border-radius: 14px;
                            background: #fff;
                        }

                        .ticket-header {
                            display: flex;
                            align-items: center;
                            justify-content: space-between;
                            gap: 10px;
                            padding-bottom: 15px;
                            border-bottom: 1px solid #eee;
                        }

                        .ticket-header h3 {
                            margin: 0;
                            font-size: 16px;
                        }

                        .ticket-status {
                            padding: 6px 12px;
                            border-radius: 20px;
                            font-size: 11px;
                            font-weight: 600;
                        }

                        .status-active {
                            background: #edf5e8;
                            color: #507b43;
                        }

                        .status-used {
                            background: #eee;
                            color: #777;
                        }

                        .ticket-content {
                            display: flex;
                            align-items: center;
                            gap: 18px;
                            margin: 18px 0;
                        }

                        .ticket-qr {
                            display: grid;
                            place-items: center;
                            width: 130px;
                            height: 130px;
                            flex-shrink: 0;
                            padding: 8px;
                            border: 1px solid #ddd;
                            border-radius: 8px;
                            color: #777;
                            font-size: 12px;
                        }

                        .ticket-qr img {
                            width: 100%;
                            height: auto;
                        }

                        .ticket-info h4 {
                            margin: 0 0 8px;
                            font-size: 14px;
                        }

                        .ticket-info p {
                            margin: 5px 0;
                            font-size: 12px;
                            line-height: 1.5;
                            }

                            .ticket-label {
                            color: #888;
                            }

                            .ticket-note {
                                display: inline-block;
                                padding: 8px 10px;
                                border-radius: 6px;
                                background: #edf5e8;
                                color: #507b43;
                                font-size: 11px;
                            }

                                .ticket-note-used {
                                background: #eee;
                                color: #777;
                            }
                            .ticket-empty {
                    grid-column: 1 / -1;
                    padding: 35px;
                    text-align: center;
                    border: 1px dashed #ddd;
                    border-radius: 14px;
                    background: #fafafa;
                }

                .ticket-empty h3 {
                    margin: 0 0 10px;
                    font-size: 17px;
                }

                .ticket-empty p {
                    color: #777;
                    font-size: 13px;
                    margin-bottom: 22px;
                }

                .ticket-empty a {
                    display: inline-block;
                    padding: 12px 20px;
                    background: #e94e0b;
                    color: #fff;
                    border-radius: 8px;
                    text-decoration: none;
                    font-size: 13px;
                    font-weight: 600;
                }
                .back-button {
            display: inline-block;
            color: #e94e0b;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }

        .back-button:hover {
            text-decoration: underline;
        }
                        @media (max-width: 650px) {
                    .ticket-grid {
                    grid-template-columns: 1fr;
                }

                .topbar {
                    display: flex;
                    align-items: center;
                }

                .ticket-content {
                    flex-wrap: wrap;
                }
            .topbar,
            .profile-summary {
                align-items: flex-start;
                flex-direction: column;
            }

            .nav-links {
                flex-wrap: wrap;
                gap: 12px;
            }

            .form-grid {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .full-width {
                grid-column: auto;
            }
            .nav-links a:hover {
            color: #e94e0b;
            }
        }
    </style>
    
</head>
<body>
    <header class="topbar">
       <a class="logo" href="{{ route('home') }}">
            <img src="{{ asset('images/logo-the-village.jpeg') }}"
             alt="Logo The Village">
         </a>

       <nav class="nav-links">
        <a href="{{ route('home') }}">Beranda</a>
        <a href="{{ route('tiket.index') }}">Tiket</a>
        <a href="{{ route('tentang-kami.index') }}">Tentang Kami</a>
        <a href="{{ route('area-wisata.index') }}">Area Wisata</a>
        <a href="{{ route('faq.index') }}">Bantuan</a>
       </nav>
    </header>

    <main class="container">
        <div class="breadcrumb">Beranda / Profil / Edit Profil</div>
        <a href="{{ route('profile.index') }}" class="back-button">
            &larr; Kembali ke Profil
        </a>
        <h2>Edit Profil</h2>
        <p class="description">Perbarui informasi akun Anda.</p>

        <section class="form-card">
            @if (session('status'))
                <div class="success">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PUT')

                <div class="form-grid">
                    <div class="form-group">
                        <label for="nama_lengkap">Nama lengkap</label>
                        <input
                            id="nama_lengkap"
                            name="nama_lengkap"
                            type="text"
                            value="{{ old('nama_lengkap', $user->nama_lengkap) }}"
                            required
                        >

                        @error('nama_lengkap')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email', $user->email) }}"
                            required
                        >

                        @error('email')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="no_telepon">Nomor telepon</label>
                        <input
                            id="no_telepon"
                            name="no_telepon"
                            type="text"
                            value="{{ old('no_telepon', $user->no_telepon) }}"
                        >

                        @error('no_telepon')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group full-width">
                        <label for="alamat">Alamat</label>
                        <textarea id="alamat" name="alamat">{{ old('alamat', $user->alamat) }}</textarea>

                        @error('alamat')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <button class="save-button" type="submit">Simpan Perubahan</button>
            </form>
        </section>
    </main>
</body>
</html>