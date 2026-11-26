<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>SAMBEN</title>

  <link rel="icon" type="image/svg" href="{{ asset('images/logo-samben.svg') }}">
  <meta name="description" content="Platform penghubung pemilik UMKM dan pencari kerja informal terdekat (radius 1–5 km). Lamar satu tombol, terhubung langsung via WhatsApp." />

  <!-- Google Font: Plus Jakarta Sans (400, 500, 600, 700, 800) -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />

  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Tailwind Custom Brand Configuration -->
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['"Plus Jakarta Sans"', 'sans-serif'],
          },
          colors: {
            samben: {
              green: '#103F36',
              greenHover: '#0B2E27',
              teal: '#168C87',
              tealHover: '#11726E',
              orange: '#F28A45',
              orangeHover: '#E07732',
              tint: '#F6F9F8',
              employerBg: '#FFF8F3',
              candidateBg: '#EFF7F6',
            }
          },
          boxShadow: {
            'soft': '0 10px 30px -5px rgba(16, 63, 54, 0.07)',
            'card': '0 4px 20px -2px rgba(16, 63, 54, 0.05)',
            'float': '0 14px 34px -6px rgba(16, 63, 54, 0.14)',
          }
        }
      }
    };
  </script>
</head>
<body class="font-sans text-[#103F36] bg-white antialiased selection:bg-[#168C87]/20 selection:text-[#103F36] overflow-x-hidden">

  <!-- ==================== 1. STICKY TOP NAVBAR ==================== -->
  <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-gray-100 transition-all">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center justify-between h-20">
        <!-- Left: SAMBEN Custom SVG Logo + Wordmark -->
        <a href="#" class="flex items-center gap-3 group focus:outline-none" aria-label="Beranda SAMBEN">
          <div class="w-10 h-10 rounded-xl bg-[#F6F9F8] border border-gray-100 flex items-center justify-center group-hover:scale-105 transition-transform">
            <!-- SAMBEN Symbol: Open-door house with ascending roof (Warm Orange left, Deep Green right & open doorway) -->
            <svg class="w-7 h-7" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
              <!-- Left roof slope & left pillar in Warm Orange (#F28A45) -->
              <path d="M9.5 32.5V19.2C9.5 17.9 10.1 16.7 11.1 15.9L18.4 9.9C19.3 9.1 20.7 9.1 21.6 9.9" stroke="#F28A45" stroke-width="4.2" stroke-linecap="round" stroke-linejoin="round" />
              <!-- Right roof slope & right pillar in Deep Green (#103F36) -->
              <path d="M20.2 9.4L28.9 16.5C29.9 17.3 30.5 18.5 30.5 19.8V32.5" stroke="#103F36" stroke-width="4.2" stroke-linecap="round" stroke-linejoin="round" />
              <!-- Center open doorway accent in Deep Green (#103F36) -->
              <path d="M20 26.2V32.5" stroke="#103F36" stroke-width="4.2" stroke-linecap="round" />
            </svg>
          </div>
          <span class="text-2xl font-extrabold tracking-tight text-[#103F36]">SAMBEN</span>
        </a>

        <!-- Center Navigation Links (Desktop) -->
        <nav class="hidden lg:flex items-center gap-8 text-[15px] font-semibold text-[#103F36]/80">
          <a href="#lowongan" class="hover:text-[#168C87] transition-colors py-2">Cari Lowongan</a>
          <a href="#kategori" class="hover:text-[#168C87] transition-colors py-2">Kategori Usaha</a>
          <a href="#keunggulan" class="hover:text-[#168C87] transition-colors py-2">Keunggulan</a>
          <a href="#faq" class="hover:text-[#168C87] transition-colors py-2">Pusat Bantuan (FAQ)</a>
        </nav>

        <!-- Right Action Buttons -->
        <div class="hidden sm:flex items-center gap-3">
          <div id="userSessionBadge" class="hidden items-center gap-2 px-3 py-1.5 rounded-xl bg-[#EFF7F6] text-[#103F36] text-xs font-bold border border-[#168C87]/20">
            <span class="w-2 h-2 rounded-full bg-[#168C87]"></span>
            <span id="userSessionLabel">Pencari Kerja</span>
            <button type="button" onclick="logoutDemo()" class="ml-1 text-[#F28A45] hover:underline">Keluar</button>
          </div>
          <button type="button" id="navLoginBtn" onclick="openAuthModal('login', 'seeker')" class="px-5 py-2.5 rounded-xl text-sm font-bold text-[#103F36] border border-[#103F36]/20 hover:border-[#103F36] hover:bg-[#F6F9F8] transition-all">
            Masuk
          </button>
          <button type="button" id="navLoginBtn" onclick="openAuthModal('login', 'seeker')" class="px-5 py-2.5 rounded-xl text-sm font-bold text-[#103F36] border border-[#103F36]/20 hover:border-[#103F36] hover:bg-[#F6F9F8] transition-all">
            Daftar
          </button>
        </div>

        <!-- Mobile Menu Button -->
        <button type="button" id="mobileMenuBtn" onclick="toggleMobileMenu()" class="lg:hidden p-2.5 rounded-xl text-[#103F36] hover:bg-[#F6F9F8] border border-gray-200 focus:outline-none" aria-label="Buka Menu Navigasi" aria-expanded="false">
          <svg id="menuIconOpen" class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
          </svg>
          <svg id="menuIconClose" class="w-6 h-6 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>
    </div>

    <!-- Mobile Dropdown Drawer -->
    <div id="mobileMenuDrawer" class="hidden lg:hidden bg-white border-t border-gray-100 px-4 pt-3 pb-6 space-y-3 shadow-lg">
      <a href="#lowongan" onclick="toggleMobileMenu()" class="block px-4 py-3 rounded-xl font-semibold text-[#103F36] hover:bg-[#F6F9F8]">Cari Lowongan</a>
      <a href="#kategori" onclick="toggleMobileMenu()" class="block px-4 py-3 rounded-xl font-semibold text-[#103F36] hover:bg-[#F6F9F8]">Kategori Usaha</a>
      <a href="#keunggulan" onclick="toggleMobileMenu()" class="block px-4 py-3 rounded-xl font-semibold text-[#103F36] hover:bg-[#F6F9F8]">Keunggulan</a>
      <a href="#faq" onclick="toggleMobileMenu()" class="block px-4 py-3 rounded-xl font-semibold text-[#103F36] hover:bg-[#F6F9F8]">Pusat Bantuan (FAQ)</a>
      <div class="pt-3 border-t border-gray-100 grid grid-cols-2 gap-3">
        <button type="button" onclick="toggleMobileMenu(); openAuthModal('login', 'seeker')" class="w-full py-3 rounded-xl text-sm font-bold text-[#103F36] border border-[#103F36]/20 hover:bg-[#F6F9F8]">
          Masuk
        </button>
        <button type="button" onclick="toggleMobileMenu(); openAuthModal('register', 'employer')" class="w-full py-3 rounded-xl text-sm font-bold text-white bg-[#103F36]">
          + Pasang Lowongan
        </button>
      </div>
    </div>
  </header>

  <main>
    <!-- ==================== 2. HERO SECTION (SPLIT 2-COLUMN) ==================== -->
    <section class="relative bg-[#F6F9F8] pt-10 pb-16 lg:pt-16 lg:pb-24 overflow-hidden">
      <!-- Subtle decorative background circles -->
      <div class="pointer-events-none absolute -top-24 -right-24 w-96 h-96 rounded-full bg-[#168C87]/5 blur-3xl"></div>
      <div class="pointer-events-none absolute bottom-0 left-10 w-72 h-72 rounded-full bg-[#F28A45]/5 blur-3xl"></div>

      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-10 items-center">

          <!-- Left Column: Copy, Search Bar, Popular Chips -->
          <div class="lg:col-span-7 space-y-6">
            <!-- Pill Badge with Warm Orange Dot -->
            <div class="inline-flex items-center gap-2.5 px-4 py-2 rounded-full bg-white border border-[#103F36]/10 shadow-xs">
              <span class="w-2.5 h-2.5 rounded-full bg-[#F28A45] animate-pulse"></span>
              <span class="text-xs sm:text-sm font-bold text-[#103F36] tracking-wide">
                Lowongan Kerja Informal Terdekat • Radius 1–5 km
              </span>
            </div>

            <!-- Main Headline (H1) -->
            <h1 class="text-4xl sm:text-5xl lg:text-[54px] font-extrabold text-[#103F36] leading-[1.12] tracking-tight">
              Peluang terhubung.<br />
              <span class="text-[#168C87]">Usaha bertumbuh.</span>
            </h1>

            <!-- Subheadline -->
            <p class="text-base sm:text-lg text-[#103F36]/75 leading-relaxed max-w-2xl">
              Menghubungkan pemilik UMKM dan pencari kerja di sekitar Anda untuk membuka kesempatan ekonomi yang lebih luas. Lamar satu tombol, terhubung langsung via WhatsApp.
            </p>

            <!-- Interactive Search Bar Card -->
            <form id="heroSearchForm" onsubmit="handleHeroSearch(event)" class="bg-white p-3 sm:p-3.5 rounded-2xl shadow-soft border border-gray-100">
              <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-center">
                <!-- Input 1: Keyword / Posisi -->
                <div class="md:col-span-4 relative flex items-center bg-[#F6F9F8] md:bg-transparent rounded-xl px-3.5 py-2.5 md:py-1.5 border border-transparent focus-within:border-[#168C87]/40 md:border-r md:border-gray-200 md:rounded-none">
                  <svg class="w-5 h-5 text-[#168C87] shrink-0 mr-2.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                  </svg>
                  <div class="w-full">
                    <label for="searchKeyword" class="block text-[11px] font-bold uppercase tracking-wider text-[#103F36]/50">Posisi / Kata Kunci</label>
                    <input
                      id="searchKeyword"
                      type="text"
                      placeholder="Barista, Kasir, Kurir..."
                      class="w-full text-sm font-semibold text-[#103F36] placeholder-[#103F36]/40 bg-transparent focus:outline-none"
                    />
                  </div>
                </div>

                <!-- Input 2: Lokasi / Kecamatan + Deteksi Lokasi -->
                <div class="md:col-span-4 relative flex items-center bg-[#F6F9F8] md:bg-transparent rounded-xl px-3.5 py-2.5 md:py-1.5 border border-transparent focus-within:border-[#168C87]/40 md:border-r md:border-gray-200 md:rounded-none">
                  <svg class="w-5 h-5 text-[#F28A45] shrink-0 mr-2.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                  </svg>
                  <div class="w-full min-w-0">
                    <div class="flex items-center justify-between gap-1">
                      <label for="searchLocation" class="text-[11px] font-bold uppercase tracking-wider text-[#103F36]/50">Lokasi</label>
                      <button type="button" onclick="detectUserLocation()" class="text-[11px] font-bold text-[#168C87] hover:text-[#103F36] underline decoration-dotted shrink-0">
                        Deteksi Lokasi
                      </button>
                    </div>
                    <input
                      id="searchLocation"
                      type="text"
                      value="Lowokwaru, Malang"
                      class="w-full text-sm font-semibold text-[#103F36] bg-transparent focus:outline-none truncate"
                    />
                  </div>
                </div>

                <!-- Select 3: Radius -->
                <div class="md:col-span-2 relative flex items-center bg-[#F6F9F8] md:bg-transparent rounded-xl px-3.5 py-2.5 md:py-1.5">
                  <div class="w-full">
                    <label for="searchRadius" class="block text-[11px] font-bold uppercase tracking-wider text-[#103F36]/50">Radius</label>
                    <select id="searchRadius" class="w-full text-sm font-bold text-[#103F36] bg-transparent focus:outline-none cursor-pointer">
                      <option value="all">Semua Jarak</option>
                      <option value="1">≤ 1 km</option>
                      <option value="3">≤ 3 km</option>
                      <option value="5">≤ 5 km</option>
                    </select>
                  </div>
                </div>

                <!-- Submit Button -->
                <div class="md:col-span-2">
                  <button type="submit" class="w-full h-12 px-4 rounded-xl bg-[#103F36] hover:bg-[#0B2E27] text-white font-bold text-sm shadow-sm transition-all flex items-center justify-center gap-1.5 cursor-pointer">
                    <span>Cari</span>
                    <svg class="w-4 h-4 text-[#F28A45]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                    </svg>
                  </button>
                </div>
              </div>
            </form>

            <!-- Popular Search Chips -->
            <div class="flex flex-wrap items-center gap-2 pt-1">
              <span class="text-xs font-bold text-[#103F36]/60 mr-1">Pencarian Populer:</span>
              <button type="button" onclick="applyQuickKeyword('Barista')" class="px-3.5 py-1.5 rounded-full text-xs font-semibold bg-white text-[#103F36] border border-gray-200 hover:border-[#168C87] hover:text-[#168C87] transition-all">
                Barista Kafe
              </button>
              <button type="button" onclick="applyQuickKeyword('Kasir')" class="px-3.5 py-1.5 rounded-full text-xs font-semibold bg-white text-[#103F36] border border-gray-200 hover:border-[#168C87] hover:text-[#168C87] transition-all">
                Kasir Toko
              </button>
              <button type="button" onclick="applyQuickKeyword('Kurir')" class="px-3.5 py-1.5 rounded-full text-xs font-semibold bg-white text-[#103F36] border border-gray-200 hover:border-[#168C87] hover:text-[#168C87] transition-all">
                Kurir Lokal
              </button>
              <button type="button" onclick="applyQuickKeyword('Dapur')" class="px-3.5 py-1.5 rounded-full text-xs font-semibold bg-white text-[#103F36] border border-gray-200 hover:border-[#168C87] hover:text-[#168C87] transition-all">
                Asisten Dapur
              </button>
              <button type="button" onclick="applyQuickKeyword('Laundry')" class="px-3.5 py-1.5 rounded-full text-xs font-semibold bg-white text-[#103F36] border border-gray-200 hover:border-[#168C87] hover:text-[#168C87] transition-all">
                Operator Laundry
              </button>
            </div>
          </div>

          <!-- Right Column: Visual Card Composition + Two Floating UI Cards -->
          <div class="lg:col-span-5 relative flex justify-center">
            <div class="relative w-full max-w-md">
              <!-- Geometric Frame Container in Deep Green & Teal -->
              <div class="relative rounded-3xl bg-gradient-to-br from-[#103F36] via-[#135247] to-[#168C87] p-6 sm:p-8 shadow-soft overflow-hidden">
                <!-- Decorative Architectural Roof Lines -->
                <svg class="absolute -right-8 -top-8 w-44 h-44 text-white/5" viewBox="0 0 100 100" fill="none">
                  <path d="M10 90V45L50 15L90 45V90" stroke="currentColor" stroke-width="10" stroke-linecap="round" stroke-linejoin="round" />
                </svg>

                <!-- Friendly Indonesian UMKM & Young Worker Crisp Vector Scene -->
                <div class="relative bg-white/10 backdrop-blur-xs rounded-2xl p-5 border border-white/15">
                  <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center gap-2">
                      <span class="w-2.5 h-2.5 rounded-full bg-[#F28A45]"></span>
                      <span class="text-xs font-bold text-white/90 tracking-wide">RUANG BERTEMU UMKM</span>
                    </div>
                    <span class="px-2.5 py-1 rounded-full bg-white/15 text-white text-[11px] font-bold">Malang • Aktif</span>
                  </div>

                  <!-- Custom Vector Illustration: UMKM Coffee & Retail Shop + Young Worker Connection -->
                  <svg class="w-full h-52 sm:h-56" viewBox="0 0 360 220" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Ilustrasi pemilik UMKM dan pencari kerja terhubung di Samben">
                    <!-- Soft backdrop glow -->
                    <circle cx="180" cy="115" r="88" fill="#FFFFFF" fill-opacity="0.08" />
                    <circle cx="180" cy="115" r="62" fill="#F28A45" fill-opacity="0.16" />

                    <!-- UMKM Storefront Illustration (Left-Center) -->
                    <rect x="42" y="72" width="136" height="106" rx="14" fill="#FFFFFF" />
                    <!-- Storefront Awning -->
                    <path d="M36 78C36 69.1634 43.1634 62 52 62H168C176.837 62 184 69.1634 184 78V88H36V78Z" fill="#F28A45" />
                    <rect x="56" y="62" width="22" height="26" fill="#103F36" />
                    <rect x="100" y="62" width="22" height="26" fill="#103F36" />
                    <rect x="144" y="62" width="22" height="26" fill="#103F36" />
                    <!-- Shop Sign -->
                    <rect x="64" y="38" width="92" height="20" rx="6" fill="#103F36" />
                    <text x="110" y="51" text-anchor="middle" fill="#FFFFFF" font-family="Plus Jakarta Sans, sans-serif" font-size="9" font-weight="800" letter-spacing="0.06em">KOPI &amp; TOKO UMKM</text>
                    <!-- Shop Counter & Barista -->
                    <circle cx="110" cy="112" r="14" fill="#F4C7A1" />
                    <path d="M97 108C97 99 123 99 123 108" fill="#103F36" />
                    <path d="M88 144C88 132.954 96.9543 124 108 124H112C123.046 124 132 132.954 132 144V152H88V144Z" fill="#168C87" />
                    <rect x="54" y="146" width="112" height="32" rx="8" fill="#EFF7F6" />
                    <rect x="94" y="154" width="32" height="14" rx="4" fill="#103F36" />

                    <!-- Connecting Pulse Line -->
                    <path d="M188 118H232" stroke="#F28A45" stroke-width="3.5" stroke-linecap="round" stroke-dasharray="5 5" />
                    <circle cx="210" cy="118" r="11" fill="#F28A45" />
                    <path d="M206 118L209 121L215 115" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" />

                    <!-- Job Seeker Card Profile (Right) -->
                    <rect x="234" y="64" width="92" height="114" rx="16" fill="#FFFFFF" />
                    <circle cx="280" cy="100" r="18" fill="#EFF7F6" />
                    <circle cx="280" cy="96" r="9" fill="#F4C7A1" />
                    <path d="M266 114C266 107.373 271.373 102 278 102H282C288.627 102 294 107.373 294 114V117H266V114Z" fill="#103F36" />
                    <rect x="252" y="127" width="56" height="8" rx="4" fill="#103F36" />
                    <rect x="258" y="140" width="44" height="6" rx="3" fill="#168C87" fill-opacity="0.5" />
                    <rect x="250" y="154" width="60" height="15" rx="7.5" fill="#168C87" />
                    <text x="280" y="164" text-anchor="middle" fill="#FFFFFF" font-family="Plus Jakarta Sans, sans-serif" font-size="7.5" font-weight="700">1-Klik Lamar</text>
                  </svg>

                  <div class="mt-2 pt-3 border-t border-white/15 flex items-center justify-between text-xs text-white/90">
                    <span>Tanpa syarat ijazah rumit</span>
                    <span class="font-bold text-[#F28A45]">Gratis untuk Pencari Kerja</span>
                  </div>
                </div>
              </div>

              <!-- Floating UI Card 1: Top-Left ("WA Direct Bridge") -->
              <div class="sm:-left-8 -top-5 relative sm:absolute z-10 mt-4 sm:mt-0 bg-white rounded-2xl p-3.5 shadow-float border border-gray-100 max-w-[260px]">
                <div class="flex items-start gap-3">
                  <div class="w-10 h-10 rounded-xl bg-[#EFF7F6] text-[#168C87] flex items-center justify-center shrink-0">
                    <!-- WhatsApp / Chat Direct Icon -->
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                      <path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.758.459 3.473 1.332 4.986L2 22l5.188-1.361a9.93 9.93 0 004.843 1.246h.004c5.515 0 9.969-4.453 9.969-9.969A9.93 9.93 0 0019.08 4.92 9.914 9.914 0 0012.031 2zm5.814 14.234c-.246.693-1.428 1.326-1.973 1.408-.506.076-1.146.107-1.85-.117-.428-.136-.977-.318-1.678-.621-2.949-1.273-4.875-4.242-5.022-4.438-.146-.195-1.199-1.596-1.199-3.045 0-1.449.758-2.162 1.027-2.457.27-.295.588-.369.783-.369.196 0 .392.002.563.01.181.009.423-.069.662.505.246.59.834 2.035.907 2.182.074.148.123.32.025.516-.098.197-.147.32-.294.492-.147.172-.309.384-.441.516-.147.147-.301.307-.129.602.172.295.763 1.258 1.638 2.038 1.126 1.004 2.075 1.315 2.37 1.462.294.148.466.123.638-.074.172-.196.736-.86.932-1.155.196-.295.392-.246.662-.148.27.099 1.717.81 2.011.958.294.147.491.221.564.344.074.123.074.713-.172 1.406z" />
                    </svg>
                  </div>
                  <div>
                    <p class="text-xs font-extrabold text-[#103F36]">WA Direct Bridge</p>
                    <p class="text-[11px] text-[#103F36]/70 leading-snug mt-0.5">
                      Undangan wawancara siap kirim ke WhatsApp tanpa ribet
                    </p>
                  </div>
                </div>
              </div>

              <!-- Floating UI Card 2: Bottom-Right ("Urutan Jarak Terdekat") -->
              <div class="sm:-right-6 -bottom-6 relative sm:absolute z-10 mt-3 sm:mt-0 bg-white rounded-2xl p-3.5 shadow-float border border-gray-100 max-w-[265px] ml-auto">
                <div class="flex items-center justify-between gap-3">
                  <div>
                    <p class="text-xs font-extrabold text-[#103F36]">Urutan Jarak Terdekat</p>
                    <p class="text-[11px] font-semibold text-[#168C87] mt-0.5">Mulai dari 0,5 km dari rumahmu</p>
                  </div>
                  <!-- Mini Avatar Circles + Warm Orange '+' Badge -->
                  <div class="flex -space-x-2 shrink-0">
                    <span class="w-7 h-7 rounded-full bg-[#103F36] text-white text-[10px] font-bold flex items-center justify-center ring-2 ring-white">AR</span>
                    <span class="w-7 h-7 rounded-full bg-[#168C87] text-white text-[10px] font-bold flex items-center justify-center ring-2 ring-white">DN</span>
                    <span class="w-7 h-7 rounded-full bg-[#EFF7F6] text-[#103F36] text-[10px] font-bold flex items-center justify-center ring-2 ring-white">ST</span>
                    <span class="w-7 h-7 rounded-full bg-[#F28A45] text-white text-xs font-extrabold flex items-center justify-center ring-2 ring-white">+</span>
                  </div>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- ==================== 3. DUAL-ROLE ACTION CARDS ==================== -->
    <section class="py-14 lg:py-20 bg-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8">

          <!-- Card 1: Untuk Pemilik Usaha / UMKM -->
          <div class="rounded-3xl bg-[#FFF8F3] border border-[#F28A45]/25 p-7 sm:p-9 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6 hover:shadow-card transition-all">
            <div class="space-y-3.5 max-w-md">
              <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#F28A45]/15 text-[#103F36] text-xs font-bold">
                <span class="w-1.5 h-1.5 rounded-full bg-[#F28A45]"></span>
                Pemilik Usaha &amp; UMKM
              </span>
              <h2 class="text-2xl sm:text-[26px] font-extrabold text-[#103F36] tracking-tight">
                Untuk Pemilik Usaha
              </h2>
              <p class="text-sm sm:text-[15px] text-[#103F36]/75 leading-relaxed">
                Pasang lowongan kerja harian atau bulanan dalam hitungan menit. Seleksi pelamar dan kirim undangan wawancara langsung lewat WhatsApp.
              </p>
              <div class="pt-1">
                <button type="button" onclick="openAuthModal('register', 'employer')" class="px-6 py-3 rounded-xl bg-[#103F36] hover:bg-[#0B2E27] text-white text-sm font-bold shadow-sm transition-all inline-flex items-center gap-2 cursor-pointer">
                  <span>Pasang Lowongan Gratis</span>
                  <svg class="w-4 h-4 text-[#F28A45]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                  </svg>
                </button>
              </div>
            </div>

            <!-- Decorative UMKM Icon Badge -->
            <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-2xl bg-white border border-[#F28A45]/20 shadow-xs flex items-center justify-center shrink-0 self-end sm:self-center">
              <svg class="w-12 h-12" viewBox="0 0 48 48" fill="none">
                <path d="M8 20L12 10H36L40 20" stroke="#F28A45" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
                <path d="M10 20V38H38V20" stroke="#103F36" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
                <path d="M20 38V28H28V38" stroke="#168C87" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
              </svg>
            </div>
          </div>

          <!-- Card 2: Untuk Pencari Kerja -->
          <div class="rounded-3xl bg-[#EFF7F6] border border-[#168C87]/25 p-7 sm:p-9 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6 hover:shadow-card transition-all">
            <div class="space-y-3.5 max-w-md">
              <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#168C87]/15 text-[#103F36] text-xs font-bold">
                <span class="w-1.5 h-1.5 rounded-full bg-[#168C87]"></span>
                Pencari Kerja Lokal
              </span>
              <h2 class="text-2xl sm:text-[26px] font-extrabold text-[#103F36] tracking-tight">
                Untuk Pencari Kerja
              </h2>
              <p class="text-sm sm:text-[15px] text-[#103F36]/75 leading-relaxed">
                Temukan lowongan terdekat tanpa syarat rumit. Buat profil &amp; CV sederhana, lamar dalam satu tombol, dan bangun riwayat kerja otomatis.
              </p>
              <div class="pt-1">
                <button type="button" onclick="openAuthModal('register', 'seeker')" class="px-6 py-3 rounded-xl bg-[#168C87] hover:bg-[#11726E] text-white text-sm font-bold shadow-sm transition-all inline-flex items-center gap-2 cursor-pointer">
                  <span>Buat Profil &amp; Lamar</span>
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                  </svg>
                </button>
              </div>
            </div>

            <!-- Decorative Candidate Profile Icon Badge -->
            <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-2xl bg-white border border-[#168C87]/20 shadow-xs flex items-center justify-center shrink-0 self-end sm:self-center">
              <svg class="w-12 h-12" viewBox="0 0 48 48" fill="none">
                <circle cx="24" cy="17" r="7" stroke="#103F36" stroke-width="3" />
                <path d="M11 38C11 31.3726 16.8203 26 24 26C31.1797 26 37 31.3726 37 38" stroke="#168C87" stroke-width="3" stroke-linecap="round" />
                <circle cx="36" cy="14" r="5" fill="#F28A45" />
              </svg>
            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- ==================== 4. KATEGORI USAHA POPULER ==================== -->
    <section id="kategori" class="py-14 lg:py-20 bg-[#F6F9F8] border-y border-gray-100">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Section Header -->
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
          <div>
            <span class="text-xs font-extrabold uppercase tracking-wider text-[#168C87]">Eksplorasi Sektor UMKM</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-[#103F36] mt-1">Kategori Usaha Populer</h2>
            <p class="text-sm sm:text-base text-[#103F36]/70 mt-1">
              Pilih bidang usaha UMKM yang sesuai dengan keahlianmu
            </p>
          </div>
          <button type="button" onclick="resetAllFilters()" class="self-start sm:self-auto text-sm font-bold text-[#168C87] hover:text-[#103F36] underline decoration-2 underline-offset-4 transition-colors cursor-pointer">
            Reset Filter
          </button>
        </div>

        <!-- 4 Interactive Category Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
          <!-- Category 1: Kuliner & Kafe -->
          <button type="button" data-category="Kuliner & Kafe" onclick="selectCategory('Kuliner & Kafe')" class="category-card text-left group bg-white rounded-2xl p-6 border border-gray-100 hover:border-[#168C87] shadow-card hover:shadow-soft transition-all cursor-pointer">
            <div class="w-12 h-12 rounded-xl bg-[#FFF8F3] text-[#F28A45] group-hover:bg-[#F28A45] group-hover:text-white flex items-center justify-center transition-colors mb-5">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M18 8h1a4 4 0 010 8h-1M2 8h16v9a4 4 0 01-4 4H6a4 4 0 01-4-4V8zm4-6v2m4-2v2m4-2v2" />
              </svg>
            </div>
            <h3 class="text-lg font-extrabold text-[#103F36] group-hover:text-[#168C87] transition-colors">
              Kuliner &amp; Kafe
            </h3>
            <p class="text-xs sm:text-sm text-[#103F36]/65 mt-1.5 leading-relaxed">
              Warung makan, kedai kopi, katering
            </p>
            <div class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between text-xs font-bold text-[#168C87]">
              <span>2 Lowongan Aktif</span>
              <span>→</span>
            </div>
          </button>

          <!-- Category 2: Toko & Ritel -->
          <button type="button" data-category="Toko & Ritel" onclick="selectCategory('Toko & Ritel')" class="category-card text-left group bg-white rounded-2xl p-6 border border-gray-100 hover:border-[#168C87] shadow-card hover:shadow-soft transition-all cursor-pointer">
            <div class="w-12 h-12 rounded-xl bg-[#EFF7F6] text-[#168C87] group-hover:bg-[#168C87] group-hover:text-white flex items-center justify-center transition-colors mb-5">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
              </svg>
            </div>
            <h3 class="text-lg font-extrabold text-[#103F36] group-hover:text-[#168C87] transition-colors">
              Toko &amp; Ritel
            </h3>
            <p class="text-xs sm:text-sm text-[#103F36]/65 mt-1.5 leading-relaxed">
              Kasir, pramuniaga, penjaga toko
            </p>
            <div class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between text-xs font-bold text-[#168C87]">
              <span>2 Lowongan Aktif</span>
              <span>→</span>
            </div>
          </button>

          <!-- Category 3: Kurir & Logistik -->
          <button type="button" data-category="Kurir & Logistik" onclick="selectCategory('Kurir & Logistik')" class="category-card text-left group bg-white rounded-2xl p-6 border border-gray-100 hover:border-[#168C87] shadow-card hover:shadow-soft transition-all cursor-pointer">
            <div class="w-12 h-12 rounded-xl bg-[#F6F9F8] text-[#103F36] group-hover:bg-[#103F36] group-hover:text-white flex items-center justify-center transition-colors mb-5">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0" />
              </svg>
            </div>
            <h3 class="text-lg font-extrabold text-[#103F36] group-hover:text-[#168C87] transition-colors">
              Kurir &amp; Logistik
            </h3>
            <p class="text-xs sm:text-sm text-[#103F36]/65 mt-1.5 leading-relaxed">
              Pengantar lokal, driver, gudang
            </p>
            <div class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between text-xs font-bold text-[#168C87]">
              <span>1 Lowongan Aktif</span>
              <span>→</span>
            </div>
          </button>

          <!-- Category 4: Jasa & Operasional -->
          <button type="button" data-category="Jasa & Operasional" onclick="selectCategory('Jasa & Operasional')" class="category-card text-left group bg-white rounded-2xl p-6 border border-gray-100 hover:border-[#168C87] shadow-card hover:shadow-soft transition-all cursor-pointer">
            <div class="w-12 h-12 rounded-xl bg-[#FFF8F3] text-[#F28A45] group-hover:bg-[#F28A45] group-hover:text-white flex items-center justify-center transition-colors mb-5">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
              </svg>
            </div>
            <h3 class="text-lg font-extrabold text-[#103F36] group-hover:text-[#168C87] transition-colors">
              Jasa &amp; Operasional
            </h3>
            <p class="text-xs sm:text-sm text-[#103F36]/65 mt-1.5 leading-relaxed">
              Laundry, barbershop, bengkel, kebersihan
            </p>
            <div class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between text-xs font-bold text-[#168C87]">
              <span>1 Lowongan Aktif</span>
              <span>→</span>
            </div>
          </button>
        </div>
      </div>
    </section>

    <!-- ==================== 5. LOWONGAN AKTIF TERDEKAT ==================== -->
    <section id="lowongan" class="py-16 lg:py-24 bg-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header & Quick Filter Pills -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-5 mb-8">
          <div>
            <div class="flex items-center gap-3 flex-wrap">
              <h2 class="text-2xl sm:text-3xl font-extrabold text-[#103F36]">Lowongan Aktif Terdekat</h2>
              <span id="liveJobCountBadge" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#EFF7F6] text-[#168C87] text-xs font-extrabold">
                <span class="w-2 h-2 rounded-full bg-[#168C87] animate-ping"></span>
                <span id="liveJobCountText">6 lowongan aktif</span>
              </span>
            </div>
            <p class="text-sm text-[#103F36]/70 mt-1">
              Diurutkan otomatis dari jarak terdekat ke <strong id="activeLocationLabel" class="text-[#103F36]">Lowokwaru, Malang</strong>
            </p>
          </div>

          <!-- Filter Pills -->
          <div class="flex flex-wrap items-center gap-2" role="group" aria-label="Filter Cepat Lowongan">
            <button type="button" data-pill="all" onclick="selectQuickPill('all')" class="filter-pill px-4 py-2 rounded-xl text-xs sm:text-sm font-bold bg-[#103F36] text-white transition-all cursor-pointer">
              Semua
            </button>
            <button type="button" data-pill="Harian" onclick="selectQuickPill('Harian')" class="filter-pill px-4 py-2 rounded-xl text-xs sm:text-sm font-bold bg-[#F6F9F8] text-[#103F36] hover:bg-[#EFF7F6] border border-gray-200 transition-all cursor-pointer">
              Gaji Harian
            </button>
            <button type="button" data-pill="Bulanan" onclick="selectQuickPill('Bulanan')" class="filter-pill px-4 py-2 rounded-xl text-xs sm:text-sm font-bold bg-[#F6F9F8] text-[#103F36] hover:bg-[#EFF7F6] border border-gray-200 transition-all cursor-pointer">
              Gaji Bulanan
            </button>
            <button type="button" data-pill="near2km" onclick="selectQuickPill('near2km')" class="filter-pill px-4 py-2 rounded-xl text-xs sm:text-sm font-bold bg-[#F6F9F8] text-[#103F36] hover:bg-[#EFF7F6] border border-gray-200 transition-all cursor-pointer">
              ≤ 2 km
            </button>
          </div>
        </div>

        <!-- Active Filter Indicator Bar (visible when keyword/category/radius active) -->
        <div id="activeFilterStatusBar" class="hidden mb-6 px-4 py-3 rounded-2xl bg-[#F6F9F8] border border-gray-200 flex flex-wrap items-center justify-between gap-3">
          <div class="flex items-center gap-2 text-xs sm:text-sm text-[#103F36]">
            <span class="font-bold">Filter aktif:</span>
            <span id="activeFilterSummary" class="text-[#168C87] font-semibold"></span>
          </div>
          <button type="button" onclick="resetAllFilters()" class="text-xs font-extrabold text-[#F28A45] hover:underline cursor-pointer">
            Hapus Semua Filter
          </button>
        </div>

        <!-- 2-Column Job Card Grid -->
        <div id="jobCardsGrid" class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <!-- Populated dynamically by JavaScript -->
        </div>

        <!-- Empty State (shown if no jobs match filters) -->
        <div id="emptyJobsState" class="hidden text-center py-14 px-6 rounded-3xl bg-[#F6F9F8] border border-dashed border-gray-300">
          <div class="w-14 h-14 rounded-2xl bg-white mx-auto flex items-center justify-center text-[#F28A45] shadow-xs mb-4">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
          </div>
          <h3 class="text-lg font-extrabold text-[#103F36]">Belum ada lowongan yang cocok</h3>
          <p class="text-sm text-[#103F36]/70 max-w-md mx-auto mt-1">
            Coba perluas radius pencarian atau reset filter kategori dan kata kunci untuk melihat lowongan terdekat lainnya.
          </p>
          <button type="button" onclick="resetAllFilters()" class="mt-5 px-5 py-2.5 rounded-xl bg-[#103F36] text-white text-sm font-bold hover:bg-[#0B2E27] transition-all cursor-pointer">
            Tampilkan Semua Lowongan
          </button>
        </div>
      </div>
    </section>

    <!-- ==================== 6. CARA KERJA & KEUNGGULAN SAMBEN ==================== -->
    <section id="keunggulan" class="py-16 lg:py-24 bg-[#F6F9F8] border-y border-gray-100">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-14">
          <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white border border-gray-200 text-xs font-extrabold text-[#168C87]">
            DIRANCANG UNTUK PEKERJA INFORMAL &amp; UMKM
          </span>
          <h2 class="text-2xl sm:text-4xl font-extrabold text-[#103F36] mt-3 tracking-tight">
            Cara Kerja &amp; Keunggulan Samben
          </h2>
          <p class="text-sm sm:text-base text-[#103F36]/70 mt-3">
            Solusi praktis agar pencari kerja segera mendapat penghasilan dekat rumah dan pemilik UMKM cepat menemukan tim kerja tepercaya.
          </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-7">
          <!-- Feature 1: Jarak Terdekat (1–5 km) -->
          <div class="bg-white rounded-3xl p-8 border border-gray-100 shadow-card hover:shadow-soft transition-all relative overflow-hidden">
            <div class="w-14 h-14 rounded-2xl bg-[#EFF7F6] text-[#168C87] flex items-center justify-center mb-6">
              <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
              </svg>
            </div>
            <span class="text-xs font-extrabold text-[#F28A45] uppercase tracking-wider">01 • Efisien Ongkos</span>
            <h3 class="text-xl font-extrabold text-[#103F36] mt-1.5">Jarak Terdekat (1–5 km)</h3>
            <p class="text-sm text-[#103F36]/75 leading-relaxed mt-3">
              Perhitungan jarak otomatis membantu pencari kerja menemukan peluang di sekitar tempat tinggal sehingga hemat waktu dan ongkos perjalanan.
            </p>
          </div>

          <!-- Feature 2: WA Direct Bridge -->
          <div class="bg-white rounded-3xl p-8 border border-gray-100 shadow-card hover:shadow-soft transition-all relative overflow-hidden">
            <div class="w-14 h-14 rounded-2xl bg-[#FFF8F3] text-[#F28A45] flex items-center justify-center mb-6">
              <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
              </svg>
            </div>
            <span class="text-xs font-extrabold text-[#168C87] uppercase tracking-wider">02 • Respon Cepat</span>
            <h3 class="text-xl font-extrabold text-[#103F36] mt-1.5">WA Direct Bridge</h3>
            <p class="text-sm text-[#103F36]/75 leading-relaxed mt-3">
              Pemilik usaha dapat mengirim undangan wawancara atau pemberitahuan langsung via WhatsApp dengan pesan siap kirim tanpa membuka nomor pribadi.
            </p>
          </div>

          <!-- Feature 3: Riwayat Kerja Otomatis -->
          <div class="bg-white rounded-3xl p-8 border border-gray-100 shadow-card hover:shadow-soft transition-all relative overflow-hidden">
            <div class="w-14 h-14 rounded-2xl bg-[#F6F9F8] text-[#103F36] flex items-center justify-center mb-6">
              <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
            <span class="text-xs font-extrabold text-[#F28A45] uppercase tracking-wider">03 • Bukti Pengalaman</span>
            <h3 class="text-xl font-extrabold text-[#103F36] mt-1.5">Riwayat Kerja Otomatis</h3>
            <p class="text-sm text-[#103F36]/75 leading-relaxed mt-3">
              Pengalaman kerja tercatat otomatis saat pelamar resmi diterima bekerja, membangun rekam jejak terpercaya untuk masa depan karier.
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- ==================== 7. FAQ / PUSAT BANTUAN ACCORDION ==================== -->
    <section id="faq" class="py-16 lg:py-24 bg-white">
      <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
          <span class="text-xs font-extrabold uppercase tracking-wider text-[#168C87]">Pusat Bantuan Tanpa Login</span>
          <h2 class="text-2xl sm:text-3xl font-extrabold text-[#103F36] mt-1.5">
            Pertanyaan yang Sering Diajukan (FAQ)
          </h2>
          <p class="text-sm sm:text-base text-[#103F36]/70 mt-2">
            Panduan lengkap cara melamar kerja, memasang lowongan UMKM, dan menjaga keamanan transaksi.
          </p>
        </div>

        <div class="space-y-4" id="faqAccordion">
          <!-- FAQ 1 -->
          <div class="faq-item rounded-2xl border border-gray-200 bg-white overflow-hidden transition-all">
            <button type="button" onclick="toggleFaq(this)" aria-expanded="true" class="w-full px-6 py-5 text-left flex items-center justify-between gap-4 font-bold text-[#103F36] hover:bg-[#F6F9F8]/60 transition-colors cursor-pointer">
              <span class="text-base sm:text-[17px]">Bagaimana cara melamar lowongan di Samben?</span>
              <span class="faq-icon w-8 h-8 rounded-full bg-[#EFF7F6] text-[#168C87] flex items-center justify-center shrink-0 transition-transform rotate-180">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                </svg>
              </span>
            </button>
            <div class="faq-content px-6 pb-5 text-sm text-[#103F36]/75 leading-relaxed border-t border-gray-100 pt-3">
              Daftar akun sebagai <strong>Pencari Kerja</strong> menggunakan nomor WhatsApp aktif, lalu lengkapi profil singkat dan pengalaman dasar Anda. Setelah itu, pilih lowongan terdekat yang sesuai dan tekan tombol <strong>"Lamar"</strong> cukup satu kali. Status lamaran dapat dipantau langsung di menu <em>Lamaran Saya</em>.
            </div>
          </div>

          <!-- FAQ 2 -->
          <div class="faq-item rounded-2xl border border-gray-200 bg-white overflow-hidden transition-all">
            <button type="button" onclick="toggleFaq(this)" aria-expanded="false" class="w-full px-6 py-5 text-left flex items-center justify-between gap-4 font-bold text-[#103F36] hover:bg-[#F6F9F8]/60 transition-colors cursor-pointer">
              <span class="text-base sm:text-[17px]">Bagaimana cara pemilik usaha memasang lowongan?</span>
              <span class="faq-icon w-8 h-8 rounded-full bg-[#F6F9F8] text-[#103F36] flex items-center justify-center shrink-0 transition-transform">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                </svg>
              </span>
            </button>
            <div class="faq-content hidden px-6 pb-5 text-sm text-[#103F36]/75 leading-relaxed border-t border-gray-100 pt-3">
              Klik tombol <strong>"+ Pasang Lowongan"</strong>, pilih peran <strong>Pemilik Usaha</strong>, dan lengkapi profil usaha Anda (nama usaha, kategori, alamat, titik peta, dan foto tampak depan). Selanjutnya, isi posisi yang dibutuhkan, tipe gaji (harian atau bulanan), serta masa tayang (3–30 hari). Lowongan langsung muncul di feed pencari kerja sekitar.
            </div>
          </div>

          <!-- FAQ 3 -->
          <div class="faq-item rounded-2xl border border-gray-200 bg-white overflow-hidden transition-all">
            <button type="button" onclick="toggleFaq(this)" aria-expanded="false" class="w-full px-6 py-5 text-left flex items-center justify-between gap-4 font-bold text-[#103F36] hover:bg-[#F6F9F8]/60 transition-colors cursor-pointer">
              <span class="text-base sm:text-[17px]">Apakah nomor WhatsApp pribadi pemilik usaha aman?</span>
              <span class="faq-icon w-8 h-8 rounded-full bg-[#F6F9F8] text-[#103F36] flex items-center justify-center shrink-0 transition-transform">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                </svg>
              </span>
            </button>
            <div class="faq-content hidden px-6 pb-5 text-sm text-[#103F36]/75 leading-relaxed border-t border-gray-100 pt-3">
              <strong>Ya, sangat aman.</strong> Nomor WhatsApp pemilik usaha tidak ditampilkan secara publik di halaman lowongan. Melalui fitur <em>WA Direct Bridge</em>, pemilik usaha yang menentukan pelamar mana yang akan dihubungi terlebih dahulu untuk wawancara menggunakan template pesan siap kirim.
            </div>
          </div>

          <!-- FAQ 4 -->
          <div class="faq-item rounded-2xl border border-gray-200 bg-white overflow-hidden transition-all">
            <button type="button" onclick="toggleFaq(this)" aria-expanded="false" class="w-full px-6 py-5 text-left flex items-center justify-between gap-4 font-bold text-[#103F36] hover:bg-[#F6F9F8]/60 transition-colors cursor-pointer">
              <span class="text-base sm:text-[17px]">Tips menghindari penipuan lowongan kerja</span>
              <span class="faq-icon w-8 h-8 rounded-full bg-[#F6F9F8] text-[#103F36] flex items-center justify-center shrink-0 transition-transform">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                </svg>
              </span>
            </button>
            <div class="faq-content hidden px-6 pb-5 text-sm text-[#103F36]/75 leading-relaxed border-t border-gray-100 pt-3">
              <ul class="list-disc pl-5 space-y-1.5">
                <li><strong>Jangan pernah mentransfer uang</strong> untuk biaya administrasi, seragam, atau pelatihan sebelum resmi bekerja.</li>
                <li>Periksa alamat lengkap dan titik lokasi usaha pada mini-map sebelum datang wawancara.</li>
                <li>Lakukan wawancara di lokasi usaha langsung atau tempat umum yang ramai.</li>
                <li>Gunakan tombol <strong>"Laporkan Lowongan"</strong> jika menemukan lowongan yang mencurigakan agar segera ditinjau tim Samben.</li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ==================== 8. BOTTOM CALL-TO-ACTION BANNER ==================== -->
    <section class="py-10 lg:py-16 bg-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="relative rounded-3xl bg-[#103F36] px-6 py-12 sm:px-12 sm:py-16 overflow-hidden shadow-soft">
          <!-- Subtle Brand Roof Graphic Accent -->
          <svg class="pointer-events-none absolute right-0 bottom-0 w-72 h-72 text-white/[0.04]" viewBox="0 0 200 200" fill="none">
            <path d="M30 180V95L100 35L170 95V180" stroke="currentColor" stroke-width="24" stroke-linecap="round" stroke-linejoin="round" />
            <path d="M100 130V180" stroke="#F28A45" stroke-width="24" stroke-linecap="round" />
          </svg>

          <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-8">
            <div class="max-w-2xl space-y-3">
              <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 text-[#F28A45] text-xs font-extrabold tracking-wide">
                CONNECTION • OPPORTUNITY • EMPOWERMENT
              </span>
              <h2 class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight">
                Bertemu peluang. Tumbuh bersama.
              </h2>
              <p class="text-sm sm:text-base text-white/80 leading-relaxed">
                Mulai cari kerja di sekitar rumah atau temukan tenaga kerja andal untuk UMKM Anda hari ini.
              </p>
            </div>

            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3.5 shrink-0">
              <button type="button" onclick="openAuthModal('register', 'seeker')" class="px-7 py-3.5 rounded-xl bg-[#F28A45] hover:bg-[#E07732] text-white font-extrabold text-sm shadow-md transition-all text-center cursor-pointer">
                Daftar Sekarang
              </button>
              <a href="#lowongan" class="px-7 py-3.5 rounded-xl border-2 border-white/30 hover:border-white text-white font-bold text-sm transition-all text-center">
                Lihat Lowongan
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>

  <!-- ==================== 9. MULTI-COLUMN FOOTER ==================== -->
  <footer class="bg-[#F6F9F8] border-t border-gray-200/80 pt-14 pb-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10 pb-12 border-b border-gray-200/80">
        <!-- Brand Column -->
        <div class="lg:col-span-5 space-y-4">
          <a href="#" class="inline-flex items-center gap-3">
            <div class="w-9 h-9 rounded-xl bg-white border border-gray-200 flex items-center justify-center">
              <svg class="w-6 h-6" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M9.5 32.5V19.2C9.5 17.9 10.1 16.7 11.1 15.9L18.4 9.9C19.3 9.1 20.7 9.1 21.6 9.9" stroke="#F28A45" stroke-width="4.2" stroke-linecap="round" stroke-linejoin="round" />
                <path d="M20.2 9.4L28.9 16.5C29.9 17.3 30.5 18.5 30.5 19.8V32.5" stroke="#103F36" stroke-width="4.2" stroke-linecap="round" stroke-linejoin="round" />
                <path d="M20 26.2V32.5" stroke="#103F36" stroke-width="4.2" stroke-linecap="round" />
              </svg>
            </div>
            <span class="text-xl font-extrabold tracking-tight text-[#103F36]">SAMBEN</span>
          </a>
          <p class="text-sm font-bold text-[#168C87]">Bertemu peluang. Tumbuh bersama.</p>
          <p class="text-sm text-[#103F36]/70 leading-relaxed max-w-sm">
            Platform lowongan kerja informal berbasis jarak terdekat untuk menghubungkan pemilik UMKM dengan tenaga kerja lokal secara cepat, aman, dan transparan.
          </p>
        </div>

        <!-- Column 2: Pencari Kerja -->
        <div class="lg:col-span-2 space-y-3">
          <h3 class="text-sm font-extrabold text-[#103F36] uppercase tracking-wider">Pencari Kerja</h3>
          <ul class="space-y-2.5 text-sm text-[#103F36]/75">
            <li><a href="#lowongan" class="hover:text-[#168C87] transition-colors">Cari Lowongan Terdekat</a></li>
            <li><a href="#kategori" class="hover:text-[#168C87] transition-colors">Kategori Usaha UMKM</a></li>
            <li><button type="button" onclick="openAuthModal('register', 'seeker')" class="hover:text-[#168C87] transition-colors text-left">Buat Profil &amp; CV Singkat</button></li>
            <li><a href="#keunggulan" class="hover:text-[#168C87] transition-colors">Riwayat Kerja Otomatis</a></li>
          </ul>
        </div>

        <!-- Column 3: Pemilik Usaha -->
        <div class="lg:col-span-2 space-y-3">
          <h3 class="text-sm font-extrabold text-[#103F36] uppercase tracking-wider">Pemilik Usaha</h3>
          <ul class="space-y-2.5 text-sm text-[#103F36]/75">
            <li><button type="button" onclick="openAuthModal('register', 'employer')" class="hover:text-[#168C87] transition-colors text-left">Pasang Lowongan Gratis</button></li>
            <li><a href="#keunggulan" class="hover:text-[#168C87] transition-colors">WA Direct Bridge</a></li>
            <li><button type="button" onclick="openAuthModal('login', 'employer')" class="hover:text-[#168C87] transition-colors text-left">Kelola Pelamar &amp; Wawancara</button></li>
          </ul>
        </div>

        <!-- Column 4: Pusat Bantuan & Keamanan -->
        <div class="lg:col-span-3 space-y-3">
          <h3 class="text-sm font-extrabold text-[#103F36] uppercase tracking-wider">Pusat Bantuan &amp; Keamanan</h3>
          <ul class="space-y-2.5 text-sm text-[#103F36]/75">
            <li><a href="#faq" class="hover:text-[#168C87] transition-colors">Cara Melamar &amp; Pasang Lowongan</a></li>
            <li><a href="#faq" class="hover:text-[#168C87] transition-colors">Tips Anti-Penipuan Lowongan</a></li>
            <li><button type="button" onclick="openAuthModal('login', 'seeker')" class="hover:text-[#168C87] transition-colors text-left">Pemulihan Akun WhatsApp (OTP)</button></li>
          </ul>
        </div>
      </div>

      <!-- Bottom Copyright Bar -->
      <div class="pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-[#103F36]/65">
        <p class="font-semibold">© 2026 SAMBEN — Ruang Bertemu Peluang &amp; UMKM</p>
        <div class="flex items-center gap-4">
          <span>Strategi Identitas 2026</span>
          <span>•</span>
          <span>Mendukung Ekonomi Lokal Indonesia</span>
        </div>
      </div>
    </div>
  </footer>

  <!-- ==================== MODAL 1: JOB DETAIL & 1-CLICK APPLY ==================== -->
  <div id="jobDetailModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-[#103F36]/60 backdrop-blur-xs" role="dialog" aria-modal="true" aria-labelledby="modalJobTitle">
    <div class="bg-white rounded-3xl max-w-2xl w-full max-h-[90vh] overflow-y-auto shadow-2xl border border-gray-100">
      <!-- Modal Header -->
      <div class="sticky top-0 z-10 bg-white/95 backdrop-blur-xs px-6 py-4 border-b border-gray-100 flex items-center justify-between">
        <div class="flex items-center gap-2">
          <span id="modalJobCategoryBadge" class="px-3 py-1 rounded-full bg-[#EFF7F6] text-[#168C87] text-xs font-extrabold">Kategori</span>
          <span id="modalJobExpiryBadge" class="px-3 py-1 rounded-full bg-[#FFF8F3] text-[#F28A45] text-xs font-bold">Tayang</span>
        </div>
        <button type="button" onclick="closeJobDetailModal()" class="p-2 rounded-xl text-[#103F36]/60 hover:text-[#103F36] hover:bg-[#F6F9F8] transition-colors cursor-pointer" aria-label="Tutup Detail Lowongan">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>

      <!-- Modal Content -->
      <div class="p-6 sm:p-8 space-y-6">
        <div>
          <h3 id="modalJobTitle" class="text-2xl font-extrabold text-[#103F36]">Judul Lowongan</h3>
          <p id="modalBusinessName" class="text-sm sm:text-base font-semibold text-[#168C87] mt-1">Nama Usaha</p>
        </div>

        <!-- Key Metrics Row -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
          <div class="p-3.5 rounded-2xl bg-[#F6F9F8] border border-gray-100">
            <p class="text-[11px] font-bold uppercase text-[#103F36]/55">Besaran &amp; Tipe Gaji</p>
            <p id="modalJobSalary" class="text-sm font-extrabold text-[#103F36] mt-0.5">Rp 0</p>
          </div>
          <div class="p-3.5 rounded-2xl bg-[#EFF7F6] border border-[#168C87]/15">
            <p class="text-[11px] font-bold uppercase text-[#168C87]">Jarak dari Lokasimu</p>
            <p id="modalJobDistance" class="text-sm font-extrabold text-[#103F36] mt-0.5">0,8 km</p>
          </div>
          <div class="p-3.5 rounded-2xl bg-[#F6F9F8] border border-gray-100">
            <p class="text-[11px] font-bold uppercase text-[#103F36]/55">Statistik Lowongan</p>
            <p id="modalJobStats" class="text-sm font-bold text-[#103F36] mt-0.5">Dilihat 42x • 2 hari lalu</p>
          </div>
        </div>

        <!-- Description -->
        <div class="space-y-2">
          <h4 class="text-sm font-extrabold text-[#103F36] uppercase tracking-wider">Deskripsi Pekerjaan &amp; Kriteria</h4>
          <p id="modalJobDesc" class="text-sm text-[#103F36]/80 leading-relaxed"></p>
          <ul id="modalJobPerks" class="pt-2 space-y-1.5 text-xs sm:text-sm text-[#103F36]/75"></ul>
        </div>

        <!-- Mini-Map Location Preview -->
        <div class="space-y-2">
          <div class="flex items-center justify-between">
            <h4 class="text-sm font-extrabold text-[#103F36] uppercase tracking-wider">Pratinjau Mini-Map Lokasi</h4>
            <span id="modalJobAddress" class="text-xs font-semibold text-[#168C87]">Lowokwaru, Malang</span>
          </div>
          <div class="relative h-36 rounded-2xl bg-[#EFF7F6] border border-[#168C87]/20 overflow-hidden flex items-center justify-center">
            <!-- Stylized Local Neighborhood Map SVG -->
            <svg class="w-full h-full" viewBox="0 0 500 150" fill="none" preserveAspectRatio="xMidYMid slice">
              <rect width="500" height="150" fill="#EFF7F6" />
              <!-- Roads -->
              <path d="M0 45H500M0 110H500M130 0V150M340 0V150" stroke="#FFFFFF" stroke-width="10" />
              <path d="M40 150L250 15L460 150" stroke="#FFFFFF" stroke-width="6" />
              <!-- Green Parks / Blocks -->
              <rect x="20" y="58" width="95" height="40" rx="8" fill="#168C87" fill-opacity="0.1" />
              <rect x="360" y="58" width="120" height="40" rx="8" fill="#168C87" fill-opacity="0.1" />
              <!-- Radius Ring -->
              <circle cx="250" cy="75" r="46" fill="#F28A45" fill-opacity="0.14" stroke="#F28A45" stroke-width="1.5" stroke-dasharray="4 4" />
              <!-- Pin Marker -->
              <circle cx="250" cy="75" r="10" fill="#103F36" />
              <circle cx="250" cy="75" r="4" fill="#F28A45" />
            </svg>
            <div class="absolute bottom-2.5 left-3 bg-white/95 px-3 py-1 rounded-lg shadow-xs text-[11px] font-bold text-[#103F36]">
              Titik UMKM Terverifikasi • <span id="modalMapDistanceLabel" class="text-[#168C87]">0,8 km</span>
            </div>
          </div>
        </div>

        <!-- Action Buttons -->
        <div class="pt-2 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 border-t border-gray-100">
          <button type="button" onclick="reportSuspiciousJob()" class="text-xs font-bold text-[#103F36]/55 hover:text-[#F28A45] transition-colors text-left cursor-pointer">
            ⚑ Laporkan Lowongan Mencurigakan
          </button>
          <div class="flex items-center gap-3">
            <button type="button" onclick="closeJobDetailModal()" class="px-4 py-3 rounded-xl text-sm font-bold text-[#103F36] border border-gray-200 hover:bg-[#F6F9F8] cursor-pointer">
              Tutup
            </button>
            <button type="button" id="modalApplyBtn" onclick="handleOneClickApply()" class="px-6 py-3 rounded-xl text-sm font-extrabold text-white bg-[#103F36] hover:bg-[#0B2E27] shadow-sm transition-all flex items-center justify-center gap-2 cursor-pointer">
              <span>Lamar 1-Tombol Sekarang</span>
              <svg class="w-4 h-4 text-[#F28A45]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
              </svg>
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- ==================== MODAL 2: AUTH / ROLE SELECTION (MASUK & DAFTAR) ==================== -->
  <div id="authModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-[#103F36]/60 backdrop-blur-xs" role="dialog" aria-modal="true" aria-labelledby="authModalHeading">
    <div class="bg-white rounded-3xl max-w-lg w-full overflow-hidden shadow-2xl border border-gray-100">
      <!-- Top Bar -->
      <div class="px-6 pt-6 pb-4 flex items-center justify-between border-b border-gray-100">
        <div class="flex items-center gap-2.5">
          <div class="w-8 h-8 rounded-lg bg-[#F6F9F8] flex items-center justify-center">
            <svg class="w-5 h-5" viewBox="0 0 40 40" fill="none">
              <path d="M9.5 32.5V19.2C9.5 17.9 10.1 16.7 11.1 15.9L18.4 9.9C19.3 9.1 20.7 9.1 21.6 9.9" stroke="#F28A45" stroke-width="4.2" stroke-linecap="round" stroke-linejoin="round" />
              <path d="M20.2 9.4L28.9 16.5C29.9 17.3 30.5 18.5 30.5 19.8V32.5" stroke="#103F36" stroke-width="4.2" stroke-linecap="round" stroke-linejoin="round" />
              <path d="M20 26.2V32.5" stroke="#103F36" stroke-width="4.2" stroke-linecap="round" />
            </svg>
          </div>
          <h3 id="authModalHeading" class="text-lg font-extrabold text-[#103F36]">Masuk ke SAMBEN</h3>
        </div>
        <button type="button" onclick="closeAuthModal()" class="p-2 rounded-xl text-[#103F36]/60 hover:text-[#103F36] hover:bg-[#F6F9F8] cursor-pointer" aria-label="Tutup Jendela Akun">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>

      <!-- Mode Switcher (Masuk vs Daftar) -->
      <div class="px-6 pt-5">
        <div class="grid grid-cols-2 gap-2 p-1.5 rounded-2xl bg-[#F6F9F8]">
          <button type="button" id="tabLoginBtn" onclick="switchAuthTab('login')" class="py-2.5 rounded-xl text-xs sm:text-sm font-extrabold bg-white text-[#103F36] shadow-xs transition-all cursor-pointer">
            Masuk Akun
          </button>
          <button type="button" id="tabRegisterBtn" onclick="switchAuthTab('register')" class="py-2.5 rounded-xl text-xs sm:text-sm font-bold text-[#103F36]/65 hover:text-[#103F36] transition-all cursor-pointer">
            Daftar Baru (OTP)
          </button>
        </div>
      </div>

      <!-- Role Selection Cards -->
      <div class="p-6 space-y-5">
        <div>
          <p class="text-xs font-extrabold uppercase tracking-wider text-[#103F36]/60 mb-2.5">Pilih Peran Anda:</p>
          <div class="grid grid-cols-2 gap-3">
            <!-- Role: Pencari Kerja -->
            <button type="button" id="roleSeekerBtn" onclick="selectAuthRole('seeker')" class="p-3.5 rounded-2xl border-2 border-[#168C87] bg-[#EFF7F6] text-left transition-all cursor-pointer">
              <div class="flex items-center justify-between mb-1">
                <span class="text-xs font-extrabold text-[#168C87]">Pencari Kerja</span>
                <span id="roleSeekerDot" class="w-3 h-3 rounded-full bg-[#168C87]"></span>
              </div>
              <p class="text-[11px] text-[#103F36]/75 leading-snug">Cari lowongan terdekat &amp; lamar 1 tombol.</p>
            </button>

            <!-- Role: Pemilik Usaha -->
            <button type="button" id="roleEmployerBtn" onclick="selectAuthRole('employer')" class="p-3.5 rounded-2xl border-2 border-gray-200 bg-white text-left transition-all cursor-pointer">
              <div class="flex items-center justify-between mb-1">
                <span class="text-xs font-extrabold text-[#103F36]">Pemilik Usaha</span>
                <span id="roleEmployerDot" class="w-3 h-3 rounded-full bg-gray-200"></span>
              </div>
              <p class="text-[11px] text-[#103F36]/75 leading-snug">Pasang lowongan UMKM &amp; seleksi via WA.</p>
            </button>
          </div>
        </div>

        <!-- WhatsApp & Password Form -->
        <form onsubmit="submitAuthDemo(event)" class="space-y-4">
          <div id="registerNameField" class="hidden">
            <label for="authFullName" class="block text-xs font-bold text-[#103F36] mb-1">Nama Lengkap / Nama Usaha</label>
            <input id="authFullName" type="text" placeholder="Contoh: Rina Sari / Kopi Jaya" class="w-full px-4 py-3 rounded-xl bg-[#F6F9F8] border border-gray-200 text-sm font-semibold text-[#103F36] focus:outline-none focus:border-[#168C87]" />
          </div>

          <div>
            <label for="authWaNumber" class="block text-xs font-bold text-[#103F36] mb-1">Nomor WhatsApp Terdaftar</label>
            <div class="flex items-center rounded-xl bg-[#F6F9F8] border border-gray-200 focus-within:border-[#168C87] overflow-hidden">
              <span class="px-3.5 py-3 text-sm font-extrabold text-[#103F36] bg-gray-100/80 border-r border-gray-200">+62</span>
              <input id="authWaNumber" type="tel" required placeholder="812-3456-7890" class="w-full px-3.5 py-3 bg-transparent text-sm font-semibold text-[#103F36] focus:outline-none" />
            </div>
          </div>

          <div>
            <label for="authPassword" class="block text-xs font-bold text-[#103F36] mb-1">Kata Sandi</label>
            <input id="authPassword" type="password" required placeholder="Masukkan kata sandi" class="w-full px-4 py-3 rounded-xl bg-[#F6F9F8] border border-gray-200 text-sm font-semibold text-[#103F36] focus:outline-none focus:border-[#168C87]" />
            <p id="authHelperNote" class="text-[11px] text-[#103F36]/60 mt-1.5">
              OTP hanya diminta pada perangkat baru atau saat pemulihan kata sandi.
            </p>
          </div>

          <button type="submit" id="authSubmitBtn" class="w-full py-3.5 rounded-xl bg-[#103F36] hover:bg-[#0B2E27] text-white font-extrabold text-sm shadow-sm transition-all cursor-pointer">
            Masuk Sekarang
          </button>
        </form>
      </div>
    </div>
  </div>

  <!-- ==================== TOAST NOTIFICATION CONTAINER ==================== -->
  <div id="toastContainer" class="fixed bottom-5 right-5 z-50 flex flex-col gap-2.5 max-w-sm w-[calc(100%-2.5rem)] pointer-events-none"></div>

  <!-- ==================== INTERACTIVE CLIENT-SIDE LOGIC ==================== -->
  <script>
    // 1. Mock Data: 6 Realistic Indonesian UMKM Job Listings in Malang
    const JOBS_DATA = [
      {
        id: 1,
        title: "Barista & Crew Kedai Kopi",
        business: "Kopi Jaya Sigura-Gura",
        category: "Kuliner & Kafe",
        distanceKm: 0.8,
        salaryType: "Bulanan",
        salaryAmount: "Rp 2.100.000/bulan",
        expiryDays: 6,
        address: "Jl. Sigura-Gura No. 24, Lowokwaru, Malang",
        views: 68,
        postedAgo: "1 hari lalu",
        description: "Membantu meracik kopi susu kekinian, melayani pelanggan dengan ramah, dan menjaga kebersihan area bar & kasir kedai kopi.",
        perks: [
          "Shift kerja fleksibel (8 jam/hari) & libur 1x seminggu",
          "Tersedia pelatihan dasar barista untuk pemula",
          "Bonus penjualan harian + makan 1x per shift"
        ]
      },
      {
        id: 2,
        title: "Kasir & Pramuniaga Toko",
        business: "Toko Sembako Berkah Dinoyo",
        category: "Toko & Ritel",
        distanceKm: 1.2,
        salaryType: "Harian",
        salaryAmount: "Rp 85.000/hari",
        expiryDays: 4,
        address: "Jl. MT. Haryono Gg. VIII, Dinoyo, Malang",
        views: 54,
        postedAgo: "2 hari lalu",
        description: "Melayani transaksi pembayaran tunai/QRIS, menata stok barang kebutuhan harian di rak, dan membantu pelanggan berbelanja.",
        perks: [
          "Gaji dibayarkan setiap minggu / harian sesuai kesepakatan",
          "Tidak wajib ijazah tinggi, jujur dan teliti berhitung",
          "Lokasi strategis dekat jalan utama Dinoyo"
        ]
      },
      {
        id: 3,
        title: "Kurir Pengantar Lokal",
        business: "Ayam Geprek & Susu Merjosari",
        category: "Kurir & Logistik",
        distanceKm: 1.5,
        salaryType: "Harian",
        salaryAmount: "Rp 90.000/hari",
        expiryDays: 3,
        address: "Jl. Joyo Utomo No. 11, Merjosari, Malang",
        views: 81,
        postedAgo: "Hari ini",
        description: "Mengantarkan pesanan katering dan paket makanan pelanggan di area Lowokwaru dan sekitarnya tepat waktu dengan ramah.",
        perks: [
          "Tunjangan uang bensin & pulsa harian terpisah",
          "Wajib memiliki SIM C aktif & mengenal area Malang",
          "Makan siang gratis setiap hari kerja"
        ]
      },
      {
        id: 4,
        title: "Operator Cuci & Setrika",
        business: "Suka Laundry Malang",
        category: "Jasa & Operasional",
        distanceKm: 2.1,
        salaryType: "Bulanan",
        salaryAmount: "Rp 1.950.000/bulan",
        expiryDays: 10,
        address: "Jl. Bunga Coklat No. 7, Jatimulyo, Malang",
        views: 39,
        postedAgo: "3 hari lalu",
        description: "Mengoperasikan mesin cuci dan pengering, menyetrika pakaian pelanggan dengan rapi menggunakan setrika uap, serta packing.",
        perks: [
          "Lingkungan kerja nyaman dan bersih",
          "Insentif lembur saat pesanan kiloan ramai",
          "Riwayat kerja otomatis tercatat di profil Samben"
        ]
      },
      {
        id: 5,
        title: "Asisten Dapur & Persiapan",
        business: "Warung Makan Bu Tini",
        category: "Kuliner & Kafe",
        distanceKm: 2.8,
        salaryType: "Harian",
        salaryAmount: "Rp 80.000/hari",
        expiryDays: 5,
        address: "Jl. Kerto Pamuji No. 18, Ketawanggede, Malang",
        views: 47,
        postedAgo: "2 hari lalu",
        description: "Membantu persiapan bahan masakan pagi hari, menggoreng lauk, menyiapkan porsi pesanan, dan menjaga kebersihan dapur.",
        perks: [
          "Jam kerja pagi–sore (06.30 – 14.30 WIB)",
          "Makan 2x sehari & kopi/teh bebas",
          "Cocok untuk pencari kerja yang cekatan dan suka memasak"
        ]
      },
      {
        id: 6,
        title: "Penjaga Stand Minuman",
        business: "Teh Nusantara Soekarno Hatta",
        category: "Toko & Ritel",
        distanceKm: 3.6,
        salaryType: "Bulanan",
        salaryAmount: "Rp 1.850.000/bulan",
        expiryDays: 12,
        address: "Jl. Soekarno Hatta Indah No. 3, Mojolangu, Malang",
        views: 62,
        postedAgo: "4 hari lalu",
        description: "Menyiapkan racikan es teh dan minuman segar di booth pinggir jalan, melayani pembeli, dan mencatat stok cup & bahan baku.",
        perks: [
          "Bonus target penjualan cup harian",
          "Seragam booth disediakan lengkap",
          "Proses seleksi cepat via WhatsApp Direct Bridge"
        ]
      }
    ];

    // 2. Application State
    const appState = {
      keyword: "",
      location: "Lowokwaru, Malang",
      radius: "all",       // 'all' | '1' | '3' | '5'
      category: "all",     // 'all' | 'Kuliner & Kafe' | 'Toko & Ritel' | 'Kurir & Logistik' | 'Jasa & Operasional'
      quickPill: "all",    // 'all' | 'Harian' | 'Bulanan' | 'near2km'
      selectedJobId: null,
      appliedJobIds: new Set(),
      demoUser: null,      // null or { name, role: 'seeker' | 'employer' }
      authTab: "login",
      authRole: "seeker"
    };

    // 3. Render Job Cards
    function renderJobs() {
      const grid = document.getElementById("jobCardsGrid");
      const emptyState = document.getElementById("emptyJobsState");
      const countText = document.getElementById("liveJobCountText");
      const statusBar = document.getElementById("activeFilterStatusBar");
      const statusSummary = document.getElementById("activeFilterSummary");

      // Filter jobs based on current state
      const filtered = JOBS_DATA.filter((job) => {
        // Keyword check
        if (appState.keyword.trim() !== "") {
          const q = appState.keyword.toLowerCase();
          const matchTitle = job.title.toLowerCase().includes(q);
          const matchBusiness = job.business.toLowerCase().includes(q);
          const matchCategory = job.category.toLowerCase().includes(q);
          if (!matchTitle && !matchBusiness && !matchCategory) return false;
        }

        // Radius dropdown check
        if (appState.radius !== "all") {
          const maxKm = parseFloat(appState.radius);
          if (job.distanceKm > maxKm) return false;
        }

        // Category card check
        if (appState.category !== "all") {
          if (job.category !== appState.category) return false;
        }

        // Quick pill check
        if (appState.quickPill === "Harian" && job.salaryType !== "Harian") return false;
        if (appState.quickPill === "Bulanan" && job.salaryType !== "Bulanan") return false;
        if (appState.quickPill === "near2km" && job.distanceKm > 2.0) return false;

        return true;
      }).sort((a, b) => a.distanceKm - b.distanceKm); // Always sorted nearest first per Samben spec

      // Update live count
      countText.textContent = `${filtered.length} lowongan aktif`;

      // Update active filter status bar
      const activeFilters = [];
      if (appState.keyword.trim()) activeFilters.push(`Kata kunci "${appState.keyword.trim()}"`);
      if (appState.category !== "all") activeFilters.push(`Kategori: ${appState.category}`);
      if (appState.radius !== "all") activeFilters.push(`Radius ≤ ${appState.radius} km`);
      if (appState.quickPill === "Harian") activeFilters.push("Gaji Harian");
      if (appState.quickPill === "Bulanan") activeFilters.push("Gaji Bulanan");
      if (appState.quickPill === "near2km") activeFilters.push("Jarak ≤ 2 km");

      if (activeFilters.length > 0) {
        statusBar.classList.remove("hidden");
        statusSummary.textContent = activeFilters.join(" • ");
      } else {
        statusBar.classList.add("hidden");
      }

      // Render cards or empty state
      if (filtered.length === 0) {
        grid.innerHTML = "";
        emptyState.classList.remove("hidden");
        return;
      }

      emptyState.classList.add("hidden");
      grid.innerHTML = filtered.map((job) => {
        const isApplied = appState.appliedJobIds.has(job.id);
        const formattedDistance = job.distanceKm.toFixed(1).replace(".", ",");
        const initials = job.business
          .split(" ")
          .slice(0, 2)
          .map((w) => w[0])
          .join("")
          .toUpperCase();

        const salaryBadgeClass = job.salaryType === "Harian"
          ? "bg-[#FFF8F3] text-[#103F36] border-[#F28A45]/30"
          : "bg-[#F6F9F8] text-[#103F36] border-gray-200";

        return `
          <article class="group bg-white rounded-2xl p-6 border border-gray-200/90 hover:border-[#168C87] shadow-card hover:shadow-soft transition-all flex flex-col justify-between gap-5">
            <div>
              <!-- Top Row: Business Avatar + Title + Distance Badge -->
              <div class="flex items-start justify-between gap-4">
                <div class="flex items-start gap-3.5">
                  <div class="w-12 h-12 rounded-2xl bg-[#103F36] text-white font-extrabold text-sm flex items-center justify-center shrink-0 group-hover:bg-[#168C87] transition-colors">
                    ${initials}
                  </div>
                  <div>
                    <h3 class="text-lg font-extrabold text-[#103F36] group-hover:text-[#168C87] transition-colors leading-snug">
                      ${job.title}
                    </h3>
                    <p class="text-xs sm:text-sm font-semibold text-[#103F36]/70 mt-0.5">
                      ${job.business} <span class="text-[#103F36]/35">•</span> <span class="text-[#168C87]">${job.category}</span>
                    </p>
                  </div>
                </div>

                <!-- Distance Pill in Teal -->
                <span class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full bg-[#EFF7F6] text-[#168C87] text-xs font-extrabold shrink-0">
                  <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                  </svg>
                  <span>${formattedDistance} km dari lokasimu</span>
                </span>
              </div>

              <!-- Middle Row: Salary Type & Amount + Expiry Countdown -->
              <div class="mt-4 flex flex-wrap items-center gap-2.5">
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border text-xs font-extrabold ${salaryBadgeClass}">
                  <span class="w-1.5 h-1.5 rounded-full ${job.salaryType === "Harian" ? "bg-[#F28A45]" : "bg-[#168C87]"}"></span>
                  Gaji ${job.salaryType}: ${job.salaryAmount}
                </span>
                <span class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-gray-50 text-[#103F36]/65 text-xs font-semibold">
                  <svg class="w-3.5 h-3.5 text-[#F28A45]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                  </svg>
                  Tayang ${job.expiryDays} hari lagi
                </span>
              </div>
            </div>

            <!-- Bottom Row: Address Snippet + Detail & Lamar Button -->
            <div class="pt-4 border-t border-gray-100 flex items-center justify-between gap-3">
              <span class="text-xs text-[#103F36]/60 truncate">
                ${job.address}
              </span>
              <button
                type="button"
                onclick="openJobDetailModal(${job.id})"
                class="px-4 py-2.5 rounded-xl text-xs sm:text-sm font-extrabold transition-all shrink-0 cursor-pointer ${
                  isApplied
                    ? "bg-[#EFF7F6] text-[#168C87] border border-[#168C87]/30"
                    : "bg-[#103F36] hover:bg-[#0B2E27] text-white shadow-xs"
                }"
              >
                ${isApplied ? "✓ Sudah Dilamar" : "Detail & Lamar"}
              </button>
            </div>
          </article>
        `;
      }).join("");
    }

    // 4. Hero Search & Filter Handlers
    function handleHeroSearch(event) {
      event.preventDefault();
      appState.keyword = document.getElementById("searchKeyword").value;
      appState.location = document.getElementById("searchLocation").value || "Lowokwaru, Malang";
      appState.radius = document.getElementById("searchRadius").value;

      document.getElementById("activeLocationLabel").textContent = appState.location;
      renderJobs();

      const lowonganSection = document.getElementById("lowongan");
      if (lowonganSection) {
        lowonganSection.scrollIntoView({ behavior: "smooth" });
      }
    }

    function applyQuickKeyword(word) {
      document.getElementById("searchKeyword").value = word;
      appState.keyword = word;
      renderJobs();
      document.getElementById("lowongan").scrollIntoView({ behavior: "smooth" });
    }

    function detectUserLocation() {
      const locationInput = document.getElementById("searchLocation");
      locationInput.value = "Mendeteksi lokasi...";
      setTimeout(() => {
        const detected = "Lowokwaru, Kota Malang (GPS Akurat)";
        locationInput.value = detected;
        appState.location = detected;
        document.getElementById("activeLocationLabel").textContent = detected;
        showToast("Lokasi terdekat diperbarui: Lowokwaru, Malang", "teal");
      }, 500);
    }

    function selectCategory(categoryName) {
      if (appState.category === categoryName) {
        appState.category = "all";
      } else {
        appState.category = categoryName;
      }

      // Highlight selected category card
      document.querySelectorAll(".category-card").forEach((card) => {
        if (card.dataset.category === appState.category) {
          card.classList.add("ring-2", "ring-[#168C87]", "bg-[#EFF7F6]/40");
        } else {
          card.classList.remove("ring-2", "ring-[#168C87]", "bg-[#EFF7F6]/40");
        }
      });

      renderJobs();
      document.getElementById("lowongan").scrollIntoView({ behavior: "smooth" });
    }

    function selectQuickPill(pillValue) {
      appState.quickPill = pillValue;

      document.querySelectorAll(".filter-pill").forEach((btn) => {
        if (btn.dataset.pill === pillValue) {
          btn.className = "filter-pill px-4 py-2 rounded-xl text-xs sm:text-sm font-bold bg-[#103F36] text-white transition-all cursor-pointer";
        } else {
          btn.className = "filter-pill px-4 py-2 rounded-xl text-xs sm:text-sm font-bold bg-[#F6F9F8] text-[#103F36] hover:bg-[#EFF7F6] border border-gray-200 transition-all cursor-pointer";
        }
      });

      renderJobs();
    }

    function resetAllFilters() {
      appState.keyword = "";
      appState.radius = "all";
      appState.category = "all";
      appState.quickPill = "all";

      document.getElementById("searchKeyword").value = "";
      document.getElementById("searchRadius").value = "all";

      document.querySelectorAll(".category-card").forEach((card) => {
        card.classList.remove("ring-2", "ring-[#168C87]", "bg-[#EFF7F6]/40");
      });

      selectQuickPill("all");
      showToast("Semua filter telah direset.", "teal");
    }

    // 5. Job Detail Modal Logic
    function openJobDetailModal(jobId) {
      const job = JOBS_DATA.find((item) => item.id === jobId);
      if (!job) return;

      appState.selectedJobId = jobId;
      const formattedDist = job.distanceKm.toFixed(1).replace(".", ",");

      document.getElementById("modalJobCategoryBadge").textContent = job.category;
      document.getElementById("modalJobExpiryBadge").textContent = `Tayang ${job.expiryDays} hari lagi`;
      document.getElementById("modalJobTitle").textContent = job.title;
      document.getElementById("modalBusinessName").textContent = job.business;
      document.getElementById("modalJobSalary").textContent = `${job.salaryAmount} (${job.salaryType})`;
      document.getElementById("modalJobDistance").textContent = `${formattedDist} km dari lokasimu`;
      document.getElementById("modalJobStats").textContent = `Dilihat ${job.views}x • ${job.postedAgo}`;
      document.getElementById("modalJobDesc").textContent = job.description;
      document.getElementById("modalJobAddress").textContent = job.address;
      document.getElementById("modalMapDistanceLabel").textContent = `${formattedDist} km`;

      const perksList = document.getElementById("modalJobPerks");
      perksList.innerHTML = job.perks
        .map(
          (perk) => `
          <li class="flex items-start gap-2">
            <span class="text-[#168C87] font-extrabold">✓</span>
            <span>${perk}</span>
          </li>`
        )
        .join("");

      const applyBtn = document.getElementById("modalApplyBtn");
      if (appState.appliedJobIds.has(job.id)) {
        applyBtn.innerHTML = `<span>✓ Lamaran Terkirim</span>`;
        applyBtn.className = "px-6 py-3 rounded-xl text-sm font-extrabold text-[#168C87] bg-[#EFF7F6] border border-[#168C87]/30 flex items-center justify-center gap-2 cursor-default";
      } else {
        applyBtn.innerHTML = `
          <span>Lamar 1-Tombol Sekarang</span>
          <svg class="w-4 h-4 text-[#F28A45]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
          </svg>
        `;
        applyBtn.className = "px-6 py-3 rounded-xl text-sm font-extrabold text-white bg-[#103F36] hover:bg-[#0B2E27] shadow-sm transition-all flex items-center justify-center gap-2 cursor-pointer";
      }

      const modal = document.getElementById("jobDetailModal");
      modal.classList.remove("hidden");
      modal.classList.add("flex");
    }

    function closeJobDetailModal() {
      const modal = document.getElementById("jobDetailModal");
      modal.classList.add("hidden");
      modal.classList.remove("flex");
    }

    function handleOneClickApply() {
      const jobId = appState.selectedJobId;
      if (!jobId) return;

      if (appState.appliedJobIds.has(jobId)) {
        showToast("Anda sudah melamar lowongan ini.", "teal");
        return;
      }

      // If user hasn't signed in yet, prompt login/register with seeker role
      if (!appState.demoUser) {
        closeJobDetailModal();
        openAuthModal("register", "seeker");
        showToast("Masuk atau daftar singkat dengan WhatsApp untuk melamar 1-tombol.", "orange");
        return;
      }

      // Mark job as applied
      appState.appliedJobIds.add(jobId);
      const job = JOBS_DATA.find((j) => j.id === jobId);
      renderJobs();
      openJobDetailModal(jobId);
      showToast(`Lamaran ke ${job.business} berhasil dikirim! Tunggu undangan via WhatsApp.`, "teal");
    }

    function reportSuspiciousJob() {
      closeJobDetailModal();
      showToast("Terima kasih. Laporan lowongan telah dicatat untuk ditinjau tim keamanan SAMBEN.", "orange");
    }

    // 6. Auth / Onboarding Modal Logic
    function openAuthModal(tab = "login", role = "seeker") {
      switchAuthTab(tab);
      selectAuthRole(role);

      const modal = document.getElementById("authModal");
      modal.classList.remove("hidden");
      modal.classList.add("flex");
    }

    function closeAuthModal() {
      const modal = document.getElementById("authModal");
      modal.classList.add("hidden");
      modal.classList.remove("flex");
    }

    function switchAuthTab(tab) {
      appState.authTab = tab;
      const loginTab = document.getElementById("tabLoginBtn");
      const registerTab = document.getElementById("tabRegisterBtn");
      const nameField = document.getElementById("registerNameField");
      const heading = document.getElementById("authModalHeading");
      const submitBtn = document.getElementById("authSubmitBtn");
      const helperNote = document.getElementById("authHelperNote");

      if (tab === "login") {
        loginTab.className = "py-2.5 rounded-xl text-xs sm:text-sm font-extrabold bg-white text-[#103F36] shadow-xs transition-all cursor-pointer";
        registerTab.className = "py-2.5 rounded-xl text-xs sm:text-sm font-bold text-[#103F36]/65 hover:text-[#103F36] transition-all cursor-pointer";
        nameField.classList.add("hidden");
        heading.textContent = "Masuk ke SAMBEN";
        submitBtn.textContent = "Masuk Sekarang";
        helperNote.textContent = "OTP hanya diminta pada perangkat baru atau saat lupa kata sandi.";
      } else {
        registerTab.className = "py-2.5 rounded-xl text-xs sm:text-sm font-extrabold bg-white text-[#103F36] shadow-xs transition-all cursor-pointer";
        loginTab.className = "py-2.5 rounded-xl text-xs sm:text-sm font-bold text-[#103F36]/65 hover:text-[#103F36] transition-all cursor-pointer";
        nameField.classList.remove("hidden");
        heading.textContent = "Daftar Akun Baru SAMBEN";
        submitBtn.textContent = "Kirim Kode OTP & Daftar";
        helperNote.textContent = "Verifikasi nomor WhatsApp 1x dengan kode OTP untuk keamanan akun Anda.";
      }
    }

    function selectAuthRole(role) {
      appState.authRole = role;
      const seekerBtn = document.getElementById("roleSeekerBtn");
      const employerBtn = document.getElementById("roleEmployerBtn");
      const seekerDot = document.getElementById("roleSeekerDot");
      const employerDot = document.getElementById("roleEmployerDot");

      if (role === "seeker") {
        seekerBtn.className = "p-3.5 rounded-2xl border-2 border-[#168C87] bg-[#EFF7F6] text-left transition-all cursor-pointer";
        seekerDot.className = "w-3 h-3 rounded-full bg-[#168C87]";
        employerBtn.className = "p-3.5 rounded-2xl border-2 border-gray-200 bg-white text-left transition-all cursor-pointer";
        employerDot.className = "w-3 h-3 rounded-full bg-gray-200";
      } else {
        employerBtn.className = "p-3.5 rounded-2xl border-2 border-[#F28A45] bg-[#FFF8F3] text-left transition-all cursor-pointer";
        employerDot.className = "w-3 h-3 rounded-full bg-[#F28A45]";
        seekerBtn.className = "p-3.5 rounded-2xl border-2 border-gray-200 bg-white text-left transition-all cursor-pointer";
        seekerDot.className = "w-3 h-3 rounded-full bg-gray-200";
      }
    }

    function submitAuthDemo(event) {
      event.preventDefault();
      const waInput = document.getElementById("authWaNumber").value.trim();
      const nameInput = document.getElementById("authFullName").value.trim();
      const roleLabel = appState.authRole === "seeker" ? "Pencari Kerja" : "Pemilik Usaha";

      appState.demoUser = {
        name: nameInput || `+62 ${waInput}`,
        role: appState.authRole
      };

      // Update navbar session indicator
      document.getElementById("navLoginBtn").classList.add("hidden");
      const sessionBadge = document.getElementById("userSessionBadge");
      sessionBadge.classList.remove("hidden");
      sessionBadge.classList.add("inline-flex");
      document.getElementById("userSessionLabel").textContent = `${roleLabel} Aktif`;

      closeAuthModal();

      // If user came from a job modal, automatically apply or reopen
      if (appState.selectedJobId && appState.authRole === "seeker") {
        appState.appliedJobIds.add(appState.selectedJobId);
        const job = JOBS_DATA.find((j) => j.id === appState.selectedJobId);
        renderJobs();
        showToast(`Selamat datang! Lamaran 1-tombol ke ${job.business} berhasil dikirim.`, "teal");
        appState.selectedJobId = null;
      } else if (appState.authRole === "employer") {
        showToast("Berhasil masuk sebagai Pemilik Usaha. Siap memasang lowongan UMKM!", "orange");
      } else {
        showToast("Berhasil masuk sebagai Pencari Kerja. Silakan pilih lowongan terdekat!", "teal");
      }
    }

    function logoutDemo() {
      appState.demoUser = null;
      document.getElementById("navLoginBtn").classList.remove("hidden");
      const sessionBadge = document.getElementById("userSessionBadge");
      sessionBadge.classList.add("hidden");
      sessionBadge.classList.remove("inline-flex");
      showToast("Anda telah keluar dari sesi demo.", "teal");
    }

    // 7. FAQ Accordion & Mobile Menu
    function toggleFaq(button) {
      const item = button.closest(".faq-item");
      const content = item.querySelector(".faq-content");
      const icon = item.querySelector(".faq-icon");
      const isExpanded = button.getAttribute("aria-expanded") === "true";

      button.setAttribute("aria-expanded", String(!isExpanded));
      content.classList.toggle("hidden");
      icon.classList.toggle("rotate-180");
    }

    function toggleMobileMenu() {
      const drawer = document.getElementById("mobileMenuDrawer");
      const openIcon = document.getElementById("menuIconOpen");
      const closeIcon = document.getElementById("menuIconClose");
      const btn = document.getElementById("mobileMenuBtn");

      const isHidden = drawer.classList.contains("hidden");
      drawer.classList.toggle("hidden");
      openIcon.classList.toggle("hidden");
      closeIcon.classList.toggle("hidden");
      btn.setAttribute("aria-expanded", String(isHidden));
    }

    // 8. Custom Toast Notification (No alert() used)
    function showToast(message, variant = "teal") {
      const container = document.getElementById("toastContainer");
      const toast = document.createElement("div");

      const dotColor = variant === "orange" ? "bg-[#F28A45]" : "bg-[#168C87]";
      toast.className = "pointer-events-auto bg-[#103F36] text-white px-4 py-3.5 rounded-2xl shadow-float border border-white/10 flex items-center gap-3 text-xs sm:text-sm font-semibold transition-all duration-300 translate-y-2 opacity-0";
      toast.innerHTML = `
        <span class="w-2.5 h-2.5 rounded-full ${dotColor} shrink-0"></span>
        <span class="leading-snug">${message}</span>
      `;

      container.appendChild(toast);
      requestAnimationFrame(() => {
        toast.classList.remove("translate-y-2", "opacity-0");
      });

      setTimeout(() => {
        toast.classList.add("opacity-0", "translate-y-2");
        setTimeout(() => toast.remove(), 300);
      }, 3800);
    }

    // Close modals on Escape key or backdrop click
    document.addEventListener("keydown", (e) => {
      if (e.key === "Escape") {
        closeJobDetailModal();
        closeAuthModal();
      }
    });

    document.getElementById("jobDetailModal").addEventListener("click", (e) => {
      if (e.target === e.currentTarget) closeJobDetailModal();
    });

    document.getElementById("authModal").addEventListener("click", (e) => {
      if (e.target === e.currentTarget) closeAuthModal();
    });

    // Initialize initial job list on load
    window.addEventListener("DOMContentLoaded", () => {
      renderJobs();
    });
  </script>
</body>
</html>