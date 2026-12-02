<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title') - SAMBEN</title>
<link rel="icon" type="image/svg+xml" href="{{ asset('images/logo-samben.svg') }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<script>
tailwind.config={theme:{extend:{fontFamily:{sans:['"Plus Jakarta Sans"','sans-serif']},
colors:{samben:{green:'#103F36',greenHover:'#0B2E27',teal:'#168C87',tealDark:'#11726E',orange:'#F28A45',orangeHover:'#E07732',tint:'#F6F9F8',tealBg:'#EFF7F6',orangeBg:'#FFF8F3'}},
boxShadow:{card:'0 4px 20px -2px rgba(16,63,54,.05)'}}}};
</script>
</head>
<body class="font-sans text-samben-green bg-samben-tint antialiased">
<header class="sticky top-0 z-40 bg-white border-b border-gray-100">
  <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
    <a href="{{ route('home') }}" class="flex items-center gap-2.5" aria-label="Beranda SAMBEN">
      <img src="{{ asset('images/sambenLogo.png') }}" alt="" class="w-9 h-9 object-contain">
      <span class="text-xl font-extrabold tracking-tight">SAMBEN</span>
    </a>
    <nav class="flex items-center gap-1 text-sm font-semibold" aria-label="Menu akun">
      <a href="{{ auth()->user()->role === 'pemilik' ? route('pemilik.dashboard') : route('pencari.feed') }}"
         class="px-3 py-2 rounded-lg hover:bg-samben-tint">{{ auth()->user()->role === 'pemilik' ? 'Dashboard' : 'Cari lowongan' }}</a>
      <a href="{{ route('profile.edit') }}" class="px-3 py-2 rounded-lg bg-samben-tealBg text-samben-tealDark" aria-current="page">Profil</a>
      <form method="POST" action="{{ route('logout') }}">@csrf
        <button class="px-3 py-2 rounded-lg hover:bg-samben-tint">Keluar</button>
      </form>
    </nav>
  </div>
</header>
<main class="max-w-6xl mx-auto px-4 sm:px-6 py-8">@yield('content')</main>
</body>
</html>
