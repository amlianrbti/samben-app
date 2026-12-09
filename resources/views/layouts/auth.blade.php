<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - SAMBEN</title>
    <link rel="icon" type="image/svg" href="{{ asset('images/logo-samben.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body>
<div class="auth">
    <aside class="auth__brand" style="--auth-bg: url('{{ asset('images/auth-bg.jpg') }}')">
        <a href="{{ route('home') }}" class="auth__logo" aria-label="Kembali ke beranda SAMBEN">
            <img src="{{ asset('images/logo-samben.svg') }}" alt="" width="76" height="76">
            <span>SAMBEN</span>
        </a>

        <div class="auth__copy">
            <h2>Peluang terhubung.<br>Usaha bertumbuh.</h2>
            <p>Temukan talenta atau pekerjaan yang tepat di sekitar Anda. Bersama, kita bantu UMKM lokal terus bertumbuh.</p>
        </div>
    </aside>

    <main class="auth__main">
        <div class="auth__card">
            @yield('content')
        </div>
    </main>
</div>
<script src="{{ asset('js/auth.js') }}" defer></script>
</body>
</html>