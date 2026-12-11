<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk ke Dashboard - The Village</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/the-village.css') }}">
</head>
<body>
    <div class="auth-wrapper">
        <div class="auth-watermark">THE VILLAGE</div>

        <div class="auth-card">
            <div style="display: flex; align-items: center; gap: 12px;">
                <img src="{{ asset('images/logo-the-village.jpeg') }}" alt="Logo The Village" style="height: 42px; width: auto; border-radius: 50%; object-fit: cover;">
                <div>
                    <div class="brand-title">THE VILLAGE</div>
                    <div class="brand-sub">Admin Dashboard</div>
                </div>
            </div>

            <h1 class="auth-heading">Masuk ke Dashboard</h1>
            <p class="auth-desc">Gunakan akun administrator untuk mengelola transaksi dan tiket.</p>

            @if ($errors->any())
                <div class="alert-danger">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('admin.login.store') }}">
                @csrf
                <div class="form-group">
                    <label for="email">Email</label>
                    <div class="input-box">
                        <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="nama@thevillage.id" required autofocus>
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Kata sandi</label>
                    <div class="input-box">
                        <input type="password" id="password" name="password" placeholder="Masukkan kata sandi" required>
                        <button type="button" class="toggle-pass" onclick="togglePassword()">Lihat</button>
                    </div>
                </div>

                <button type="submit" class="btn-primary btn-full">Masuk</button>
            </form>

            <p class="auth-footer-note">Akses khusus administrator The Village. Sesi berakhir otomatis bila tidak aktif.</p>
        </div>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const btn = document.querySelector('.toggle-pass');
            if (input.type === 'password') {
                input.type = 'text';
                btn.textContent = 'Sembunyikan';
            } else {
                input.type = 'password';
                btn.textContent = 'Lihat';
            }
        }
    </script>
</body>
</html>