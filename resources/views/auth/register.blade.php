@extends('auth.layout')

@section('title', 'Daftar')
@section('page', 'register')

@section('content')
    <header class="auth-card__header">
        <h1 id="auth-title">Buat akun baru</h1>
        <p>Daftarkan akun civitas kampus untuk mulai melapor.</p>
    </header>

    <form class="auth-form" method="post">
        <div class="auth-fields">
            <div class="auth-field">
                <label for="name">Nama lengkap</label>
                <input id="name" name="name" type="text" autocomplete="name" placeholder="Masukkan nama lengkap" maxlength="100" required>
            </div>

            <div class="auth-field">
                <label for="identity_number">NIM / NIP / Identitas kampus</label>
                <input id="identity_number" name="identity_number" type="text" autocomplete="off" placeholder="Masukkan nomor identitas" maxlength="30" required>
            </div>

            <div class="auth-field">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" autocomplete="email" placeholder="nama@gmail.com" maxlength="100" required>
            </div>

            <div class="auth-field">
                <label for="password">Kata sandi</label>
                <input id="password" name="password" type="password" autocomplete="new-password" placeholder="Minimal 8 karakter" minlength="8" required>
            </div>

            <div class="auth-field">
                <label for="password_confirmation">Konfirmasi kata sandi</label>
                <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" placeholder="Ulangi kata sandi" minlength="8" required>
            </div>
        </div>

        <div class="auth-options">
            <label class="auth-checkbox">
                <input type="checkbox" name="terms" value="1" required>
                Saya menyetujui syarat dan ketentuan penggunaan.
            </label>
        </div>

        <button class="auth-button" type="button" disabled>
            Daftar sekarang <span class="auth-button__arrow" aria-hidden="true"></span>
        </button>
    </form>

    <p class="auth-switch">Sudah punya akun? <a class="auth-link" href="{{ route('login') }}">Masuk</a></p>
@endsection
