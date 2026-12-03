<!DOCTYPE html>
<html lang="id" class="scroll-smooth scroll-pt-24">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SAMBEN</title>
<link rel="icon" type="image/svg+xml" href="{{ asset('images/logo-samben.svg') }}">
<meta name="description" content="Platform penghubung pemilik UMKM dan pencari kerja informal terdekat (radius 1–5 km). Lamar satu tombol, terhubung langsung via WhatsApp.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<script>
tailwind.config={theme:{extend:{fontFamily:{sans:['"Plus Jakarta Sans"','sans-serif']},
colors:{samben:{green:'#103F36',greenHover:'#0B2E27',teal:'#168C87',tealDark:'#11726E',orange:'#F28A45',orangeHover:'#E07732',tint:'#F6F9F8',tealBg:'#EFF7F6',orangeBg:'#FFF8F3'}},
boxShadow:{soft:'0 10px 30px -5px rgba(16,63,54,.07)',card:'0 4px 20px -2px rgba(16,63,54,.05)',float:'0 14px 34px -6px rgba(16,63,54,.14)'}}}};
</script>
</head>
<body class="font-sans text-samben-green bg-white antialiased overflow-x-hidden">

{{-- Logo solid sesuai brand identity --}}
<svg width="0" height="0" class="absolute" aria-hidden="true"><symbol id="mark" viewBox="0 0 40 40">
<path d="M6 36 L7 19 L19 6 L19 14 L13 21 L13 36Z" fill="#F28A45"/><path d="M21 6 L34 19 L35 36 L28 36 L28 21 L21 14Z" fill="#103F36"/><rect x="17" y="26" width="5" height="6" rx="2" fill="#103F36"/></symbol></svg>

<!-- NAVBAR -->
<header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-gray-100">
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between h-16">
  <a href="#" class="flex items-center gap-3" aria-label="Beranda SAMBEN">
    <img src="{{ asset('images/sambenLogo.png') }}" alt="Logo SAMBEN" class="w-10 h-10 object-contain">
    <span class="text-2xl font-extrabold tracking-tight">SAMBEN</span>
  </a>
  <nav class="hidden lg:flex items-center gap-8 text-[15px] font-semibold text-samben-green/80" aria-label="Menu utama">
    <a href="#lowongan" class="hover:text-samben-tealDark py-2">Cari Lowongan</a>
    <a href="#kategori" class="hover:text-samben-tealDark py-2">Kategori Usaha</a>
    <a href="#keunggulan" class="hover:text-samben-tealDark py-2">Keunggulan</a>
    <a href="#faq" class="hover:text-samben-tealDark py-2">Bantuan (FAQ)</a>
  </nav>
  <div class="hidden sm:flex items-center gap-3">
    <a href="{{ route('login') }}" class="px-5 py-2.5 rounded-xl text-sm font-bold border border-samben-green/20 hover:border-samben-green hover:bg-samben-tint transition">Masuk</a>
    <a href="{{ route('register', ['role' => 'pencari']) }}" class="px-5 py-2.5 rounded-xl text-sm font-bold text-white bg-samben-green hover:bg-samben-greenHover transition">Daftar</a>
  </div>
  <button type="button" id="menuBtn" onclick="toggleMenu()" class="lg:hidden p-2.5 rounded-xl border border-gray-200 hover:bg-samben-tint" aria-label="Buka menu" aria-expanded="false">
    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
  </button>
</div>
<div id="menuDrawer" class="hidden lg:hidden bg-white border-t border-gray-100 px-4 pt-3 pb-6 space-y-2 shadow-lg">
  <a href="#lowongan" onclick="toggleMenu()" class="block px-4 py-3 rounded-xl font-semibold hover:bg-samben-tint">Cari Lowongan</a>
  <a href="#kategori" onclick="toggleMenu()" class="block px-4 py-3 rounded-xl font-semibold hover:bg-samben-tint">Kategori Usaha</a>
  <a href="#keunggulan" onclick="toggleMenu()" class="block px-4 py-3 rounded-xl font-semibold hover:bg-samben-tint">Keunggulan</a>
  <a href="#faq" onclick="toggleMenu()" class="block px-4 py-3 rounded-xl font-semibold hover:bg-samben-tint">Bantuan (FAQ)</a>
  <div class="pt-3 border-t border-gray-100 grid grid-cols-2 gap-3">
    <a href="{{ route('login') }}" class="py-3 rounded-xl text-sm font-bold text-center border border-samben-green/20">Masuk</a>
    <a href="{{ route('register', ['role' => 'pemilik']) }}" class="py-3 rounded-xl text-sm font-bold text-center text-white bg-samben-green">+ Pasang Lowongan</a>
  </div>
</div>
</header>

<main>
<!-- HERO -->
<section class="relative bg-samben-tint pt-6 pb-10 lg:pt-6 lg:pb-8 lg:min-h-[calc(100vh-4rem)] lg:flex lg:items-center overflow-hidden">
<div class="pointer-events-none absolute -top-24 -right-24 w-96 h-96 rounded-full bg-samben-teal/5 blur-3xl"></div>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative w-full grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
  <div class="lg:col-span-7 space-y-4">
    <div class="inline-flex items-center gap-2.5 px-4 py-2 rounded-full bg-white border border-samben-green/10">
      <span class="w-2.5 h-2.5 rounded-full bg-samben-orange"></span>
      <span class="text-xs sm:text-sm font-bold">Lowongan kerja informal terdekat, radius 1–5 km</span>
    </div>
    <h1 class="text-4xl sm:text-5xl lg:text-[46px] font-extrabold leading-[1.12] tracking-tight">Peluang terhubung.<br><span class="text-samben-tealDark">Usaha bertumbuh.</span></h1>
    <p class="text-base sm:text-lg text-samben-green/75 leading-relaxed max-w-2xl">Menghubungkan pemilik UMKM dan pencari kerja di sekitar Anda. Lamar satu tombol, terhubung langsung via WhatsApp.</p>

    <form id="heroForm" onsubmit="heroSearch(event)" class="bg-white p-3 rounded-2xl shadow-soft border border-gray-100">
      <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-center">
        <div class="md:col-span-4 bg-samben-tint md:bg-transparent rounded-xl px-3.5 py-2 md:border-r md:border-gray-200 md:rounded-none">
          <label for="kw" class="block text-[11px] font-bold text-samben-green/60">Posisi atau kata kunci</label>
          <input id="kw" type="text" placeholder="Barista, kasir, kurir..." class="w-full text-sm font-semibold bg-transparent placeholder-samben-green/40 focus:outline-none">
        </div>
        <div class="md:col-span-4 bg-samben-tint md:bg-transparent rounded-xl px-3.5 py-2 md:border-r md:border-gray-200 md:rounded-none">
          <div class="flex items-center justify-between gap-1">
            <label for="loc" class="text-[11px] font-bold text-samben-green/60">Lokasi awal</label>
            <button type="button" onclick="detectLocation()" class="text-[11px] font-bold text-samben-tealDark underline">Gunakan lokasiku</button>
          </div>
          <input id="loc" type="text" value="Lowokwaru, Malang" readonly class="w-full text-sm font-semibold bg-transparent focus:outline-none truncate">
        </div>
        <div class="md:col-span-2 bg-samben-tint md:bg-transparent rounded-xl px-3.5 py-2">
          <label for="rad" class="block text-[11px] font-bold text-samben-green/60">Radius</label>
          <select id="rad" class="w-full text-sm font-bold bg-transparent focus:outline-none cursor-pointer">
            <option value="1">≤ 1 km</option><option value="3">≤ 3 km</option><option value="5" selected>≤ 5 km</option>
          </select>
        </div>
        <div class="md:col-span-2"><button type="submit" class="w-full h-12 rounded-xl bg-samben-green hover:bg-samben-greenHover text-white font-bold text-sm transition">Cari</button></div>
      </div>
    </form>
    <div class="flex flex-wrap items-center gap-2">
      <span class="text-xs font-bold text-samben-green/60 mr-1">Pencarian populer:</span>
      <button type="button" onclick="quickKw('Barista')" class="px-3.5 py-1.5 rounded-full text-xs font-semibold bg-white border border-gray-200 hover:border-samben-teal">Barista kafe</button>
      <button type="button" onclick="quickKw('Kasir')" class="px-3.5 py-1.5 rounded-full text-xs font-semibold bg-white border border-gray-200 hover:border-samben-teal">Kasir toko</button>
      <button type="button" onclick="quickKw('Kurir')" class="px-3.5 py-1.5 rounded-full text-xs font-semibold bg-white border border-gray-200 hover:border-samben-teal">Kurir lokal</button>
      <button type="button" onclick="quickKw('Dapur')" class="px-3.5 py-1.5 rounded-full text-xs font-semibold bg-white border border-gray-200 hover:border-samben-teal">Asisten dapur</button>
    </div>
  </div>

  <!-- Kartu visual sederhana: gaya "bertemu" pemilik usaha dan pencari kerja -->
  <div class="lg:col-span-5 flex justify-center">
    <div class="w-full max-w-md rounded-3xl bg-white border border-gray-100 shadow-soft p-6 space-y-4">
      <div class="flex items-center gap-3">
        <span class="w-12 h-12 rounded-2xl bg-samben-orangeBg flex items-center justify-center"><svg class="w-8 h-8"><use href="#mark"/></svg></span>
        <div><p class="text-sm font-extrabold">Ruang bertemu peluang</p><p class="text-xs text-samben-green/65">Dari warung sampai toko, semua dekat dari rumah</p></div>
      </div>
      <div class="rounded-2xl bg-samben-tealBg p-4 flex items-start gap-3">
        <span class="w-9 h-9 rounded-xl bg-white text-samben-tealDark flex items-center justify-center font-extrabold text-sm shrink-0">WA</span>
        <p class="text-sm leading-snug"><strong>WA Direct Bridge.</strong> Undangan wawancara dikirim lewat WhatsApp tanpa membuka nomor pribadi.</p>
      </div>
      <div class="rounded-2xl bg-samben-orangeBg p-4 flex items-start gap-3">
        <span class="w-9 h-9 rounded-xl bg-white text-samben-green flex items-center justify-center font-extrabold text-sm shrink-0">km</span>
        <p class="text-sm leading-snug"><strong>Urut dari yang terdekat.</strong> Jarak dihitung dari lokasimu, mulai 0,5 km.</p>
      </div>
      <p class="text-xs font-bold text-samben-tealDark text-center">Gratis untuk pencari kerja</p>
    </div>
  </div>
</div>
</section>

<!-- DUA PERAN -->
<section class="py-10 lg:py-12">
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8">
  <div class="rounded-3xl bg-samben-orangeBg border border-samben-orange/25 p-7 sm:p-9 space-y-3.5">
    <h2 class="text-2xl font-extrabold">Untuk pemilik usaha</h2>
    <p class="text-sm sm:text-[15px] text-samben-green/75 leading-relaxed">Pasang lowongan harian atau bulanan dalam hitungan menit. Seleksi pelamar dan kirim undangan wawancara lewat WhatsApp.</p>
    <a href="{{ route('register', ['role' => 'pemilik']) }}" class="inline-block px-6 py-3 rounded-xl bg-samben-green hover:bg-samben-greenHover text-white text-sm font-bold transition">Pasang lowongan gratis</a>
  </div>
  <div class="rounded-3xl bg-samben-tealBg border border-samben-teal/25 p-7 sm:p-9 space-y-3.5">
    <h2 class="text-2xl font-extrabold">Untuk pencari kerja</h2>
    <p class="text-sm sm:text-[15px] text-samben-green/75 leading-relaxed">Temukan lowongan terdekat tanpa syarat rumit. Buat profil dan CV sederhana, lalu lamar dengan satu tombol.</p>
    <a href="{{ route('register', ['role' => 'pencari']) }}" class="inline-block px-6 py-3 rounded-xl bg-samben-tealDark hover:bg-samben-green text-white text-sm font-bold transition">Buat profil dan lamar</a>
  </div>
</div>
</section>

<!-- KATEGORI -->
<section id="kategori" class="py-10 lg:py-12 bg-samben-tint border-y border-gray-100">
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
  <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
    <div><h2 class="text-2xl sm:text-3xl font-extrabold">Kategori usaha populer</h2><p class="text-sm sm:text-base text-samben-green/70 mt-1">Pilih bidang usaha yang sesuai dengan keahlianmu</p></div>
    <button type="button" onclick="resetFilters()" class="self-start text-sm font-bold text-samben-tealDark underline underline-offset-4">Reset filter</button>
  </div>
  <div id="catGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5"></div>
</div>
</section>

<!-- LOWONGAN -->
<section id="lowongan" class="py-12 lg:py-16">
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
  <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-5 mb-8">
    <div>
      <div class="flex items-center gap-3 flex-wrap">
        <h2 class="text-2xl sm:text-3xl font-extrabold">Lowongan aktif terdekat</h2>
        <span id="countBadge" class="px-3 py-1 rounded-full bg-samben-tealBg text-samben-tealDark text-xs font-extrabold">0 lowongan</span>
      </div>
      <p class="text-sm text-samben-green/70 mt-1">Diurutkan dari jarak terdekat ke <strong id="locLabel">Lowokwaru, Malang</strong></p>
    </div>
    <div id="pills" class="flex flex-wrap gap-2" role="group" aria-label="Filter cepat"></div>
  </div>
  <div id="filterBar" class="hidden mb-6 px-4 py-3 rounded-2xl bg-samben-tint border border-gray-200 flex flex-wrap items-center justify-between gap-3 text-sm">
    <span><strong>Filter aktif:</strong> <span id="filterText" class="text-samben-tealDark font-semibold"></span></span>
    <button type="button" onclick="resetFilters()" class="text-xs font-extrabold text-samben-orangeHover underline">Hapus semua filter</button>
  </div>
  <div id="jobGrid" class="grid grid-cols-1 md:grid-cols-2 gap-6"></div>
  <div id="emptyState" class="hidden text-center py-14 px-6 rounded-3xl bg-samben-tint border border-dashed border-gray-300">
    <h3 class="text-lg font-extrabold">Belum ada lowongan yang cocok</h3>
    <p class="text-sm text-samben-green/70 max-w-md mx-auto mt-1">Coba perbesar radius atau hapus filter kategori dan kata kunci.</p>
    <button type="button" onclick="resetFilters()" class="mt-5 px-5 py-2.5 rounded-xl bg-samben-green text-white text-sm font-bold hover:bg-samben-greenHover">Tampilkan semua lowongan</button>
  </div>
</div>
</section>

<!-- KEUNGGULAN -->
<section id="keunggulan" class="py-12 lg:py-16 bg-samben-tint border-y border-gray-100">
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
  <div class="text-center max-w-2xl mx-auto mb-8">
    <h2 class="text-2xl sm:text-4xl font-extrabold tracking-tight">Cara kerja dan keunggulan Samben</h2>
    <p class="text-sm sm:text-base text-samben-green/70 mt-3">Pencari kerja cepat mendapat penghasilan dekat rumah, pemilik UMKM cepat menemukan tim tepercaya.</p>
  </div>
  <div class="grid grid-cols-1 md:grid-cols-3 gap-7">
    <div class="bg-white rounded-3xl p-8 border border-gray-100 shadow-card"><h3 class="text-xl font-extrabold">Jarak terdekat (1–5 km)</h3><p class="text-sm text-samben-green/75 leading-relaxed mt-3">Jarak dihitung otomatis dari lokasimu, sehingga hemat waktu dan ongkos perjalanan.</p></div>
    <div class="bg-white rounded-3xl p-8 border border-gray-100 shadow-card"><h3 class="text-xl font-extrabold">WA Direct Bridge</h3><p class="text-sm text-samben-green/75 leading-relaxed mt-3">Pemilik usaha mengirim undangan wawancara lewat WhatsApp dengan pesan siap kirim, tanpa menampilkan nomor pribadi di halaman publik.</p></div>
    <div class="bg-white rounded-3xl p-8 border border-gray-100 shadow-card"><h3 class="text-xl font-extrabold">Riwayat kerja otomatis</h3><p class="text-sm text-samben-green/75 leading-relaxed mt-3">Pengalaman tercatat saat pelamar resmi diterima, membangun rekam jejak yang bisa dipercaya.</p></div>
  </div>
</div>
</section>

<!-- FAQ -->
<section id="faq" class="py-12 lg:py-16">
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
  <div class="text-center mb-8">
    <h2 class="text-2xl sm:text-3xl font-extrabold">Pertanyaan yang sering diajukan</h2>
    <p class="text-sm sm:text-base text-samben-green/70 mt-2">Panduan melamar, memasang lowongan, dan menjaga keamanan.</p>
  </div>
  <div class="space-y-4" id="faqList"></div>
</div>
</section>

<!-- CTA -->
<section class="pb-8 lg:pb-10">
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
  <div class="rounded-3xl bg-samben-green px-6 py-12 sm:px-12 sm:py-16 flex flex-col lg:flex-row lg:items-center justify-between gap-8">
    <div class="max-w-2xl space-y-3">
      <h2 class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight">Bertemu peluang. Tumbuh bersama.</h2>
      <p class="text-sm sm:text-base text-white/80">Mulai cari kerja di sekitar rumah atau temukan tenaga kerja andal untuk usahamu hari ini.</p>
    </div>
    <div class="flex flex-col sm:flex-row gap-3.5 shrink-0">
      <a href="{{ route('register', ['role' => 'pencari']) }}" class="px-7 py-3.5 rounded-xl bg-samben-orange hover:bg-samben-orangeHover text-samben-green font-extrabold text-sm text-center transition">Daftar sekarang</a>
      <a href="#lowongan" class="px-7 py-3.5 rounded-xl border-2 border-white/30 hover:border-white text-white font-bold text-sm text-center transition">Lihat lowongan</a>
    </div>
  </div>
</div>
</section>
</main>

<!-- FOOTER -->
<footer class="bg-samben-tint border-t border-gray-200/80 pt-10 pb-6">
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
  <div class="grid grid-cols-1 md:grid-cols-3 gap-10 pb-10 border-b border-gray-200/80">
    <div class="space-y-3">
      <a href="#" class="inline-flex items-center gap-3"><svg class="w-8 h-8"><use href="#mark"/></svg><span class="text-xl font-extrabold">SAMBEN</span></a>
      <p class="text-sm font-bold text-samben-tealDark">Bertemu peluang. Tumbuh bersama.</p>
      <p class="text-sm text-samben-green/70 max-w-sm">Platform lowongan kerja informal berbasis jarak terdekat untuk menghubungkan UMKM dengan tenaga kerja lokal.</p>
    </div>
    <div class="space-y-3 text-sm text-samben-green/75">
      <h3 class="text-sm font-extrabold text-samben-green">Pencari kerja</h3>
      <a href="#lowongan" class="block hover:text-samben-tealDark">Cari lowongan terdekat</a>
      <a href="#kategori" class="block hover:text-samben-tealDark">Kategori usaha</a>
      <a href="{{ route('register', ['role' => 'pencari']) }}" class="block hover:text-samben-tealDark">Buat profil dan CV singkat</a>
    </div>
    <div class="space-y-3 text-sm text-samben-green/75">
      <h3 class="text-sm font-extrabold text-samben-green">Pemilik usaha</h3>
      <a href="{{ route('register', ['role' => 'pemilik']) }}" class="block hover:text-samben-tealDark">Pasang lowongan gratis</a>
      <a href="{{ route('login') }}" class="block hover:text-samben-tealDark">Kelola pelamar</a>
      <a href="#faq" class="block hover:text-samben-tealDark">Tips anti-penipuan</a>
    </div>
  </div>
  <p class="pt-8 text-xs font-semibold text-samben-green/65">© 2026 SAMBEN. Mendukung ekonomi lokal Indonesia.</p>
</div>
</footer>

<!-- MODAL DETAIL LOWONGAN -->
<div id="jobModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-samben-green/60" role="dialog" aria-modal="true" aria-labelledby="mTitle">
  <div class="bg-white rounded-3xl max-w-xl w-full max-h-[90vh] overflow-y-auto shadow-2xl">
    <div class="sticky top-0 bg-white px-6 py-4 border-b border-gray-100 flex items-center justify-between">
      <span id="mCat" class="px-3 py-1 rounded-full bg-samben-tealBg text-samben-tealDark text-xs font-extrabold"></span>
      <button type="button" onclick="closeModal()" class="p-2 rounded-xl hover:bg-samben-tint" aria-label="Tutup"><svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" d="M6 18L18 6M6 6l12 12"/></svg></button>
    </div>
    <div class="p-6 sm:p-8 space-y-5">
      <div><h3 id="mTitle" class="text-2xl font-extrabold"></h3><p id="mBiz" class="text-sm font-semibold text-samben-tealDark mt-1"></p></div>
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-sm">
        <div class="p-3.5 rounded-2xl bg-samben-tint"><p class="text-[11px] font-bold text-samben-green/60">Gaji</p><p id="mSal" class="font-extrabold mt-0.5"></p></div>
        <div class="p-3.5 rounded-2xl bg-samben-tealBg"><p class="text-[11px] font-bold text-samben-tealDark">Jarak</p><p id="mDist" class="font-extrabold mt-0.5"></p></div>
        <div class="p-3.5 rounded-2xl bg-samben-tint"><p class="text-[11px] font-bold text-samben-green/60">Statistik</p><p id="mStat" class="font-bold mt-0.5"></p></div>
      </div>
      <div><h4 class="text-sm font-extrabold mb-1">Deskripsi pekerjaan</h4><p id="mDesc" class="text-sm text-samben-green/80 leading-relaxed"></p><p id="mAddr" class="text-xs font-semibold text-samben-tealDark mt-2"></p></div>
      <div class="pt-2 flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-t border-gray-100">
        <button type="button" onclick="reportJob()" class="text-xs font-bold text-samben-green/60 hover:text-samben-orangeHover text-left">Laporkan lowongan mencurigakan</button>
        <a id="mApply" href="{{ route('login') }}" class="px-6 py-3 rounded-xl text-sm font-extrabold text-white bg-samben-green hover:bg-samben-greenHover text-center transition">Masuk untuk melamar</a>
      </div>
    </div>
  </div>
</div>

<div id="toasts" class="fixed bottom-5 right-5 z-50 flex flex-col gap-2.5 max-w-sm w-[calc(100%-2.5rem)] pointer-events-none"></div>

<script>
// ---------- Data contoh (ganti dengan data dari controller/DB) ----------
const DEMO_JOBS=[
{id:1,title:"Barista dan Crew Kedai Kopi",biz:"Kopi Jaya Sigura-Gura",cat:"Kuliner & Kafe",lat:-7.9410,lng:112.6210,type:"Bulanan",sal:"Rp 2.100.000/bulan",exp:6,addr:"Jl. Sigura-Gura No. 24, Lowokwaru",views:68,ago:"1 hari lalu",desc:"Meracik kopi susu, melayani pelanggan dengan ramah, dan menjaga kebersihan area bar dan kasir. Ada pelatihan dasar barista untuk pemula."},
{id:2,title:"Kasir dan Pramuniaga Toko",biz:"Toko Sembako Berkah Dinoyo",cat:"Toko & Ritel",lat:-7.9545,lng:112.6093,type:"Harian",sal:"Rp 85.000/hari",exp:4,addr:"Jl. MT. Haryono Gg. VIII, Dinoyo",views:54,ago:"2 hari lalu",desc:"Melayani pembayaran tunai dan QRIS, menata stok di rak, dan membantu pelanggan. Tidak wajib ijazah tinggi, yang penting jujur dan teliti."},
{id:3,title:"Kurir Pengantar Lokal",biz:"Ayam Geprek Merjosari",cat:"Kurir & Logistik",lat:-7.9348,lng:112.6082,type:"Harian",sal:"Rp 90.000/hari",exp:3,addr:"Jl. Joyo Utomo No. 11, Merjosari",views:81,ago:"Hari ini",desc:"Mengantar pesanan makanan di area Lowokwaru dan sekitarnya tepat waktu. Wajib punya SIM C aktif dan mengenal area Malang."},
{id:4,title:"Operator Cuci dan Setrika",biz:"Suka Laundry Malang",cat:"Jasa & Operasional",lat:-7.9630,lng:112.6250,type:"Bulanan",sal:"Rp 1.950.000/bulan",exp:10,addr:"Jl. Bunga Coklat No. 7, Jatimulyo",views:39,ago:"3 hari lalu",desc:"Mengoperasikan mesin cuci dan pengering, menyetrika pakaian pelanggan dengan rapi, lalu mengemasnya."},
{id:5,title:"Asisten Dapur dan Persiapan",biz:"Warung Makan Bu Tini",cat:"Kuliner & Kafe",lat:-7.9280,lng:112.6335,type:"Harian",sal:"Rp 80.000/hari",exp:5,addr:"Jl. Kerto Pamuji No. 18, Ketawanggede",views:47,ago:"2 hari lalu",desc:"Menyiapkan bahan masakan pagi hari, menggoreng lauk, menyiapkan porsi pesanan, dan menjaga kebersihan dapur. Jam kerja 06.30 sampai 14.30."},
{id:6,title:"Penjaga Stand Minuman",biz:"Teh Nusantara Soekarno Hatta",cat:"Toko & Ritel",lat:-7.9200,lng:112.5960,type:"Bulanan",sal:"Rp 1.850.000/bulan",exp:12,addr:"Jl. Soekarno Hatta Indah No. 3, Mojolangu",views:62,ago:"4 hari lalu",desc:"Menyiapkan es teh dan minuman segar di booth, melayani pembeli, dan mencatat stok cup serta bahan baku."}
];
const CAT_DEMO=[
{n:"Kuliner & Kafe",d:"Warung makan, kedai kopi, katering",bg:"bg-samben-orangeBg"},
{n:"Toko & Ritel",d:"Kasir, pramuniaga, penjaga toko",bg:"bg-samben-tealBg"},
{n:"Kurir & Logistik",d:"Pengantar lokal, driver, gudang",bg:"bg-samben-tint"},
{n:"Jasa & Operasional",d:"Laundry, barbershop, bengkel",bg:"bg-samben-orangeBg"}
];
const DB_JOBS=@json($jobs),DB_CATS=@json($categories),USE_DB=DB_JOBS.length>0,JOBS=USE_DB?DB_JOBS:DEMO_JOBS,CATS=USE_DB?DB_CATS:CAT_DEMO;
const FAQ_DEMO=[
["Bagaimana cara melamar lowongan di Samben?","Daftar sebagai pencari kerja dengan nomor WhatsApp aktif, lengkapi profil singkat, pilih lowongan terdekat, lalu tekan tombol Lamar. Status lamaran bisa dipantau di menu Lamaran Saya."],
["Bagaimana cara pemilik usaha memasang lowongan?","Daftar sebagai pemilik usaha, lengkapi profil usaha (nama, kategori, alamat, titik peta, foto), lalu isi posisi, tipe gaji harian atau bulanan, dan masa tayang. Lowongan langsung muncul bagi pencari kerja sekitar."],
["Apakah nomor WhatsApp pemilik usaha aman?","Nomor tidak ditampilkan di halaman lowongan. Lewat WA Direct Bridge, pemilik usaha sendiri yang memilih pelamar mana yang dihubungi untuk wawancara."],
["Tips menghindari penipuan lowongan","Jangan transfer uang untuk administrasi, seragam, atau pelatihan. Cek alamat dan lokasi usaha sebelum wawancara, wawancara di tempat usaha atau tempat ramai, dan laporkan lowongan yang mencurigakan."]
];
const DB_FAQ=@json($faqs),FAQ=DB_FAQ.length?DB_FAQ:FAQ_DEMO;
const S={kw:"",radius:"5",cat:"all",pill:"all",origin:{lat:-7.9460,lng:112.6160},loc:"Lowokwaru, Malang",sel:null};
const $=id=>document.getElementById(id);
const esc=s=>String(s).replace(/[&<>"']/g,c=>({"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;","'":"&#39;"}[c]));

// ---------- Jarak (Haversine) ----------
function haversine(a,b){const R=6371,t=x=>x*Math.PI/180,dLa=t(b.lat-a.lat),dLo=t(b.lng-a.lng);
 const h=Math.sin(dLa/2)**2+Math.cos(t(a.lat))*Math.cos(t(b.lat))*Math.sin(dLo/2)**2;return 2*R*Math.asin(Math.sqrt(h));}
function recompute(){JOBS.forEach(j=>{j.km=Math.round(haversine(S.origin,j)*10)/10;});}
const fmt=n=>n.toFixed(1).replace(".",",");

// ---------- Render ----------
function renderCats(){
 $("catGrid").innerHTML=CATS.map(c=>{const n=JOBS.filter(j=>j.cat===c.n).length,on=S.cat===c.n;
 return `<button type="button" data-cat="${esc(c.n)}" class="text-left bg-white rounded-2xl p-6 border ${on?"border-samben-teal ring-2 ring-samben-teal":"border-gray-100"} hover:border-samben-teal shadow-card hover:shadow-soft transition">
 <span class="inline-block w-11 h-11 rounded-xl ${c.bg} mb-4"></span>
 <h3 class="text-lg font-extrabold">${esc(c.n)}</h3><p class="text-sm text-samben-green/65 mt-1">${esc(c.d)}</p>
 <p class="mt-4 pt-3 border-t border-gray-100 text-xs font-bold text-samben-tealDark">${n} lowongan aktif</p></button>`}).join("");
 document.querySelectorAll("#catGrid button").forEach(b=>b.onclick=()=>{S.cat=S.cat===b.dataset.cat?"all":b.dataset.cat;renderCats();renderJobs();$("lowongan").scrollIntoView();});
}
function renderPills(){
 const P=[["all","Semua"],["Harian","Gaji harian"],["Bulanan","Gaji bulanan"],["near2","≤ 2 km"]];
 $("pills").innerHTML=P.map(p=>`<button type="button" data-p="${p[0]}" class="px-4 py-2 rounded-xl text-sm font-bold border ${S.pill===p[0]?"bg-samben-green text-white border-samben-green":"bg-samben-tint border-gray-200 hover:bg-samben-tealBg"}">${p[1]}</button>`).join("");
 document.querySelectorAll("#pills button").forEach(b=>b.onclick=()=>{S.pill=b.dataset.p;renderPills();renderJobs();});
}
const BADGE=`<span class="mt-1.5 inline-flex items-center gap-1 rounded-full bg-samben-tealBg px-2 py-0.5 text-[11px] font-extrabold text-samben-tealDark"><svg class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M16.7 5.3a1 1 0 010 1.4l-7.5 7.5a1 1 0 01-1.4 0L3.3 9.7a1 1 0 111.4-1.4l3.8 3.8 6.8-6.8a1 1 0 011.4 0z" clip-rule="evenodd"/></svg>Profil lengkap</span>`;
function renderJobs(){
 const q=S.kw.trim().toLowerCase(),max=parseFloat(S.radius);
 const list=JOBS.filter(j=>j.km<=max&&(S.cat==="all"||j.cat===S.cat)&&(!q||(j.title+" "+j.biz+" "+j.cat).toLowerCase().includes(q))
  &&(S.pill==="all"||(S.pill==="near2"?j.km<=2:j.type===S.pill))).sort((a,b)=>a.km-b.km);
 $("countBadge").textContent=list.length+" lowongan";
 const f=[];if(q)f.push(`kata kunci "${S.kw.trim()}"`);if(S.cat!=="all")f.push(S.cat);f.push("radius ≤ "+S.radius+" km");if(S.pill!=="all")f.push(S.pill==="near2"?"jarak ≤ 2 km":"gaji "+S.pill.toLowerCase());
 $("filterBar").classList.toggle("hidden",f.length<=1&&S.radius==="5");$("filterText").textContent=f.join(", ");
 $("emptyState").classList.toggle("hidden",list.length>0);
 $("jobGrid").innerHTML=list.map(j=>{const ini=j.biz.split(" ").slice(0,2).map(w=>w[0]).join("").toUpperCase();
 return `<article class="bg-white rounded-2xl p-6 border border-gray-200/90 hover:border-samben-teal shadow-card hover:shadow-soft transition flex flex-col justify-between gap-5">
 <div>${j.foto?`<img src="${esc(j.foto)}" alt="Foto ${esc(j.biz)}" loading="lazy" onerror="this.remove()" class="mb-4 h-36 w-full rounded-xl object-cover">`:""}<div class="flex items-start justify-between gap-4"><div class="flex items-start gap-3.5">
 <div class="w-12 h-12 rounded-2xl bg-samben-green text-white font-extrabold text-sm flex items-center justify-center shrink-0">${ini}</div>
 <div><h3 class="text-lg font-extrabold leading-snug">${esc(j.title)}</h3><p class="text-sm font-semibold text-samben-green/70 mt-0.5">${esc(j.biz)}</p>${j.lengkap?BADGE:""}</div></div>
 <span class="px-3 py-1.5 rounded-full bg-samben-tealBg text-samben-tealDark text-xs font-extrabold shrink-0">${fmt(j.km)} km</span></div>
 <div class="mt-4 flex flex-wrap gap-2.5"><span class="px-3 py-1.5 rounded-xl border text-xs font-extrabold ${j.type==="Harian"?"bg-samben-orangeBg border-samben-orange/30":"bg-samben-tint border-gray-200"}">Gaji ${j.type.toLowerCase()}: ${esc(j.sal)}</span>
 ${j.urgent?'<span class="px-3 py-1.5 rounded-xl bg-red-50 text-red-700 border border-red-200 text-xs font-extrabold">Butuh cepat</span>':""}
 <span class="px-3 py-1.5 rounded-xl bg-gray-50 text-samben-green/65 text-xs font-semibold">Tayang ${j.exp} hari lagi</span></div></div>
 <div class="pt-4 border-t border-gray-100 flex items-center justify-between gap-3"><span class="text-xs text-samben-green/60 truncate">${esc(j.addr)}</span>
 <button type="button" onclick="openModal(${j.id})" class="px-4 py-2.5 rounded-xl text-sm font-extrabold bg-samben-green hover:bg-samben-greenHover text-white shrink-0">Detail dan lamar</button></div></article>`}).join("");
}
function renderFaq(){
 $("faqList").innerHTML=FAQ.map((f,i)=>`<div class="rounded-2xl border border-gray-200 overflow-hidden">
 <button type="button" aria-expanded="${i===0}" onclick="toggleFaq(this)" class="w-full px-6 py-5 text-left flex items-center justify-between gap-4 font-bold hover:bg-samben-tint/60"><span>${esc(f[0])}</span><span class="text-samben-tealDark text-xl leading-none">${i===0?"−":"+"}</span></button>
 <div class="${i===0?"":"hidden"} px-6 pb-5 pt-3 border-t border-gray-100 text-sm text-samben-green/75 leading-relaxed">${esc(f[1])}</div></div>`).join("");
}
function toggleFaq(b){const open=b.getAttribute("aria-expanded")==="true";b.setAttribute("aria-expanded",String(!open));b.nextElementSibling.classList.toggle("hidden");b.lastElementChild.textContent=open?"+":"−";}

// ---------- Interaksi ----------
function heroSearch(e){e.preventDefault();S.kw=$("kw").value;S.radius=$("rad").value;renderJobs();$("lowongan").scrollIntoView();}
function quickKw(w){$("kw").value=w;S.kw=w;renderJobs();$("lowongan").scrollIntoView();}
function resetFilters(){S.kw="";S.radius="5";S.cat="all";S.pill="all";$("kw").value="";$("rad").value="5";renderCats();renderPills();renderJobs();toast("Semua filter direset.");}
function detectLocation(){
 if(!navigator.geolocation){toast("Perangkat tidak mendukung lokasi.","o");return;}
 $("loc").value="Mendeteksi lokasi...";
 navigator.geolocation.getCurrentPosition(p=>{S.origin={lat:p.coords.latitude,lng:p.coords.longitude};S.loc="Lokasimu saat ini (GPS)";$("loc").value=S.loc;$("locLabel").textContent=S.loc;recompute();renderCats();renderJobs();toast("Jarak dihitung dari lokasimu.");},
 ()=>{$("loc").value="Lowokwaru, Malang";toast("Izin lokasi ditolak. Memakai titik awal Lowokwaru.","o");},{enableHighAccuracy:true,timeout:8000});
}
function openModal(id){const j=JOBS.find(x=>x.id===id);if(!j)return;S.sel=id;
 $("mCat").textContent=j.cat;$("mTitle").textContent=j.title;$("mBiz").textContent=j.biz;$("mSal").textContent=j.sal;$("mDist").textContent=fmt(j.km)+" km";
 $("mStat").textContent="Dilihat "+j.views+"x, "+j.ago;$("mDesc").textContent=j.desc;$("mAddr").textContent=j.addr;
 $("mApply").href=USE_DB?"{{ url('/lowongan') }}/"+j.id:"{{ route('login') }}?role=pencari&job="+j.id;$("mApply").textContent=USE_DB?"Lihat detail dan lamar":"Masuk untuk melamar";
 $("jobModal").classList.remove("hidden");$("jobModal").classList.add("flex");}
function closeModal(){$("jobModal").classList.add("hidden");$("jobModal").classList.remove("flex");}
function reportJob(){if(USE_DB&&S.sel){location.href="{{ url('/lowongan') }}/"+S.sel+"#lapor";return;}closeModal();toast("Terima kasih. Laporan dicatat untuk ditinjau tim SAMBEN.","o");}
function toggleMenu(){const d=$("menuDrawer"),h=d.classList.toggle("hidden");$("menuBtn").setAttribute("aria-expanded",String(!h));}
function toast(m,v){const t=document.createElement("div");
 t.className="pointer-events-auto bg-samben-green text-white px-4 py-3.5 rounded-2xl shadow-float flex items-center gap-3 text-sm font-semibold transition duration-300 translate-y-2 opacity-0";
 t.innerHTML=`<span class="w-2.5 h-2.5 rounded-full ${v==="o"?"bg-samben-orange":"bg-samben-teal"} shrink-0"></span><span>${esc(m)}</span>`;
 $("toasts").appendChild(t);requestAnimationFrame(()=>t.classList.remove("translate-y-2","opacity-0"));
 setTimeout(()=>{t.classList.add("opacity-0");setTimeout(()=>t.remove(),300);},3600);}
document.addEventListener("keydown",e=>{if(e.key==="Escape")closeModal();});
$("jobModal").addEventListener("click",e=>{if(e.target===e.currentTarget)closeModal();});
window.addEventListener("DOMContentLoaded",()=>{recompute();renderCats();renderPills();renderFaq();renderJobs();});
</script>
</body>
</html>