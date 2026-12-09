@extends('layouts.auth')

@section('title', 'Buat Akun')

@section('content')
    <h1>Buat Akun</h1>
    <p class="intro">
        Lengkapi data diri Anda untuk membuat akun baru dan mulai menikmati
        pengalaman berkunjung ke The Village.
    </p>

    <form method="POST" action="{{ route('register.store') }}">
        @csrf

        <div class="form-group">
            <label for="nama_lengkap">Nama lengkap</label>
            <input
                id="nama_lengkap"
                name="nama_lengkap"
                type="text"
                value="{{ old('nama_lengkap') }}"
                placeholder="Masukkan nama lengkap"
                autocomplete="name"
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
                value="{{ old('email') }}"
                placeholder="nama@thevillage.id"
                autocomplete="email"
                required
            >

            @error('email')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="password">Kata sandi</label>
            <div class="password-wrap">
                <input
                    id="password"
                    name="password"
                    type="password"
                    placeholder="Minimal 8 karakter"
                    autocomplete="new-password"
                    required
                >
                <button
                    class="show-password"
                    type="button"
                    data-password-toggle="password"
                >
                    Lihat
                </button>
            </div>

            @error('password')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="password_confirmation">Konfirmasi sandi</label>
            <div class="password-wrap">
                <input
                    id="password_confirmation"
                    name="password_confirmation"
                    type="password"
                    placeholder="Ulangi kata sandi"
                    autocomplete="new-password"
                    required
                >
                <button
                    class="show-password"
                    type="button"
                    data-password-toggle="password_confirmation"
                >
                    Lihat
                </button>
            </div>
        </div>

        <button class="submit-button" type="submit">Buat Akun</button>
    </form>

    <div class="switch-page">
        <span>Sudah punya akun?</span>
        <a href="{{ route('login') }}">Login</a>
    </div>
@endsection