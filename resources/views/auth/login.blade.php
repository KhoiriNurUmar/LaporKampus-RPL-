@extends('auth.layout')

@section('title', 'Masuk')
@section('page', 'login')

@section('content')
    <header class="auth-card__header">
        <h1 id="auth-title">Selamat datang kembali</h1>
        <p>Masuk ke akun LAPOR KAMPUS untuk melanjutkan.</p>
    </header>

    <form class="auth-form" method="post">
        <div class="auth-fields">
            <div class="auth-field">
                <label for="login">Email / Nomor identitas</label>
                <input id="login" name="login" type="text" autocomplete="username" placeholder="Masukkan email atau NIM/NIP" required>
            </div>

            <div class="auth-field">
                <label for="password">Kata sandi</label>
                <input id="password" name="password" type="password" autocomplete="current-password" placeholder="Masukkan kata sandi" required>
            </div>
        </div>

        <div class="auth-options">
            <label class="auth-checkbox">
                <input type="checkbox" name="remember" value="1">
                Ingat saya
            </label>
            <span class="auth-link" aria-disabled="true">Lupa kata sandi?</span>
        </div>

        <button class="auth-button" type="button" disabled>
            Masuk ke akun <span class="auth-button__arrow" aria-hidden="true"></span>
        </button>
    </form>

    <p class="auth-switch">Belum punya akun? <a class="auth-link" href="{{ route('register') }}">Daftar sekarang</a></p>

    <div class="auth-roles">
        <p>Akses dashboard sesuai peran akun:</p>
        <ul aria-label="Peran akun">
            <li>Mahasiswa / Civitas</li>
            <li>Petugas</li>
            <li>Admin</li>
        </ul>
    </div>
@endsection
