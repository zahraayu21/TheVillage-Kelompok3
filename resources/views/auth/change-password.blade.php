@extends('layouts.auth')

@section('title', 'Ganti Kata Sandi - The Village')

@section('content')
    <h1>Ganti Kata Sandi</h1>

    <p class="intro">
        Masukkan kata sandi lama dan kata sandi baru Anda.
    </p>

    <form method="POST" action="{{ route('password.change.store') }}">
        @csrf

        <div class="form-group">
            <label for="email">Email</label>

            <input
                id="email"
                name="email"
                type="email"
                placeholder="Masukkan email Anda"
                value="{{ old('email') }}"
                required
            >

            @error('email')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="current_password">Kata Sandi Lama</label>

            <div class="password-wrap">
                <input
                    id="current_password"
                    name="current_password"
                    type="password"
                    placeholder="Masukkan kata sandi lama"
                    required
                >

                <button
                    type="button"
                    class="show-password"
                    data-password-toggle="current_password"
                >
                    Lihat
                </button>
            </div>

            @error('current_password')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="password">Kata Sandi Baru</label>

            <div class="password-wrap">
                <input
                    id="password"
                    name="password"
                    type="password"
                    placeholder="Minimal 8 karakter"
                    required
                >

                <button
                    type="button"
                    class="show-password"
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
            <label for="password_confirmation">
                Konfirmasi Kata Sandi Baru
            </label>

            <div class="password-wrap">
                <input
                    id="password_confirmation"
                    name="password_confirmation"
                    type="password"
                    placeholder="Ulangi kata sandi baru"
                    required
                >

                <button
                    type="button"
                    class="show-password"
                    data-password-toggle="password_confirmation"
                >
                    Lihat
                </button>
            </div>
        </div>

        <button class="submit-button" type="submit">
            Simpan Kata Sandi Baru
        </button>
    </form>

    <p class="switch-page">
        <a href="{{ route('login') }}">
            Kembali ke halaman login
        </a>
    </p>
@endsection