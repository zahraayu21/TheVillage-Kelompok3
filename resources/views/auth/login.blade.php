@extends('layouts.auth')

@section('title', 'Masuk')

@section('content')
    <h1>Selamat Datang</h1>
    <p class="intro">
        Masuk ke akun Anda untuk melanjutkan pengalaman seru bersama The Village.
    </p>

    @if (session('status'))
        <p class="intro">{{ session('status') }}</p>
    @endif

    <form method="POST" action="{{ route('login.store') }}">
        @csrf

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
                    placeholder="Masukkan kata sandi"
                    autocomplete="current-password"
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

        <div class="forgot">
        <a href="{{ route('password.change') }}">
        Ganti Kata Sandi
         </a>
        </div>

        <button class="submit-button" type="submit">Masuk</button>
    </form>

    <div class="switch-page">
        <a href="{{ route('register') }}">Buat Akun</a>
    </div>
@endsection