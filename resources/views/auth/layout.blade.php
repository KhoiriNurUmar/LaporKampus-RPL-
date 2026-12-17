<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | LAPOR KAMPUS</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body class="auth-page auth-page--@yield('page')">
    <aside class="auth-brand" aria-label="Tentang Lapor Kampus">
        <div class="auth-brand__name">
            <img src="{{ asset('images/lapor-kampus-logo.png') }}" alt="" width="26" height="40">
            <span>LAPOR KAMPUS</span>
        </div>

        <div class="auth-brand__copy">
            <p class="auth-brand__headline">Kampus lebih baik,<br class="auth-desktop-break"> berawal dari laporan kita.</p>
            <p class="auth-brand__description">Sampaikan keluhan fasilitas kampus dengan mudah,<br class="auth-desktop-break"> pantau progresnya, dan wujudkan lingkungan<br class="auth-desktop-break"> belajar yang lebih nyaman bersama.</p>
        </div>

        <p class="auth-brand__footer">Transparan <span aria-hidden="true">•</span> Responsif <span aria-hidden="true">•</span> Terintegrasi</p>
    </aside>

    <main class="auth-main">
        <section class="auth-card auth-card--@yield('page')" aria-labelledby="auth-title">
            @yield('content')
        </section>
    </main>
</body>
</html>
