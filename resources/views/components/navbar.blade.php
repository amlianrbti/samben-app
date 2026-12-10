@php
    $on = 'bg-samben-tint text-samben-tealDark';
    $off = 'text-samben-green/80 hover:bg-samben-tint hover:text-samben-tealDark';
@endphp

<header class="sticky top-0 z-40 h-16 bg-white/95 backdrop-blur-md border-b border-gray-100">

    <div class="max-w-6xl mx-auto px-4 sm:px-6 h-full flex items-center justify-between">

        {{-- LOGO --}}
        <a href="{{ route('home') }}"
           class="flex items-center gap-2.5 shrink-0"
           aria-label="Beranda SAMBEN">

            <img src="{{ asset('images/sambenLogo.png') }}"
                 alt="Logo SAMBEN"
                 class="w-9 h-9 object-contain">

            <span class="font-heading text-xl font-extrabold tracking-tight">
                SAMBEN
            </span>
        </a>

        {{-- DESKTOP NAVBAR --}}
        <nav class="hidden lg:flex items-center gap-1 text-sm font-semibold text-samben-green/80">

            @guest

                {{-- NAVBAR PENGUNJUNG --}}
                <a href="{{ route('home') }}#lowongan"
                   class="px-3 py-2 rounded-lg hover:bg-samben-tint">
                    Cari Lowongan
                </a>

                <a href="{{ route('home') }}#kategori"
                   class="px-3 py-2 rounded-lg hover:bg-samben-tint">
                    Kategori Usaha
                </a>

                <a href="{{ route('home') }}#keunggulan"
                   class="px-3 py-2 rounded-lg hover:bg-samben-tint">
                    Keunggulan
                </a>

                <a href="{{ route('home') }}#faq"
                   class="px-3 py-2 rounded-lg hover:bg-samben-tint">
                    Bantuan (FAQ)
                </a>

                <a href="{{ route('login') }}"
                   class="ml-2 px-5 py-2.5 rounded-xl border border-samben-green/20 hover:bg-samben-tint">
                    Masuk
                </a>

                <a href="{{ route('register', ['role' => 'pencari']) }}"
                   class="px-5 py-2.5 rounded-xl text-white bg-samben-green hover:bg-samben-greenHover">
                    Daftar
                </a>

            @endguest

            @auth

                {{-- NAVBAR PENGGUNA LOGIN --}}

                @if (auth()->user()->role === 'pencari')

                    <a href="{{ route('pencari.dashboard') }}"
                       class="px-3 py-2 rounded-lg {{ request()->routeIs('pencari.dashboard') ? $on : $off }}">
                        Dashboard
                    </a>

                    <a href="{{ route('home') }}#lowongan"
                       class="px-3 py-2 rounded-lg {{ request()->routeIs('home', 'jobs.show') ? $on : $off }}">
                        Cari Lowongan
                    </a>

                    <a href="{{ route('pencari.applications') }}"
                       class="px-3 py-2 rounded-lg {{ request()->routeIs('pencari.applications') ? $on : $off }}">
                        Lamaran Saya
                    </a>

                @elseif (auth()->user()->role === 'pemilik')

                    <a href="{{ route('pemilik.dashboard') }}"
                       class="px-3 py-2 rounded-lg {{ request()->routeIs('pemilik.dashboard') ? $on : $off }}">
                        Dashboard
                    </a>

                    <a href="{{ route('pemilik.jobs.create') }}"
                       class="px-3 py-2 rounded-lg {{ request()->routeIs('pemilik.jobs.create') ? $on : $off }}">
                        Pasang Lowongan
                    </a>

                @endif

                <a href="{{ route('help') }}"
                   class="px-3 py-2 rounded-lg {{ request()->routeIs('help') ? $on : $off }}">
                    Bantuan
                </a>

                <a href="{{ route('profile.edit') }}"
                   class="px-3 py-2 rounded-lg {{ request()->routeIs('profile.*') ? $on : $off }}">
                    Profil
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit"
                            class="px-3 py-2 rounded-lg hover:bg-samben-tint">
                        Keluar
                    </button>
                </form>

            @endauth

        </nav>

        {{-- MOBILE MENU --}}
        <details class="lg:hidden relative">

            <summary class="list-none cursor-pointer p-2.5 rounded-xl border border-gray-200 hover:bg-samben-tint">

                <svg class="w-6 h-6" fill="none"
                     stroke="currentColor" stroke-width="2"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round"
                          d="M4 6h16M4 12h16M4 18h16"/>
                </svg>

            </summary>

            <div class="absolute right-0 top-14 w-72 max-w-[calc(100vw-2rem)]
                        bg-white border border-gray-100 rounded-2xl
                        shadow-xl p-3 space-y-1 z-50">

                @guest

                    <a href="{{ route('home') }}#lowongan"
                       class="block px-4 py-3 rounded-xl hover:bg-samben-tint">
                        Cari Lowongan
                    </a>

                    <a href="{{ route('home') }}#kategori"
                       class="block px-4 py-3 rounded-xl hover:bg-samben-tint">
                        Kategori Usaha
                    </a>

                    <a href="{{ route('home') }}#keunggulan"
                       class="block px-4 py-3 rounded-xl hover:bg-samben-tint">
                        Keunggulan
                    </a>

                    <a href="{{ route('home') }}#faq"
                       class="block px-4 py-3 rounded-xl hover:bg-samben-tint">
                        Bantuan (FAQ)
                    </a>

                    <div class="pt-3 border-t border-gray-100 grid grid-cols-2 gap-2">

                        <a href="{{ route('login') }}"
                           class="py-3 rounded-xl text-sm font-bold text-center border border-samben-green/20">
                            Masuk
                        </a>

                        <a href="{{ route('register', ['role' => 'pencari']) }}"
                           class="py-3 rounded-xl text-sm font-bold text-center text-white bg-samben-green">
                            Daftar
                        </a>

                    </div>

                @endguest

                @auth

                    @if (auth()->user()->role === 'pencari')

                        <a href="{{ route('pencari.dashboard') }}"
                           class="block px-4 py-3 rounded-xl hover:bg-samben-tint">
                            Dashboard
                        </a>

                        <a href="{{ route('home') }}#lowongan"
                           class="block px-4 py-3 rounded-xl hover:bg-samben-tint">
                            Cari Lowongan
                        </a>

                        <a href="{{ route('pencari.applications') }}"
                           class="block px-4 py-3 rounded-xl hover:bg-samben-tint">
                            Lamaran Saya
                        </a>

                    @elseif (auth()->user()->role === 'pemilik')

                        <a href="{{ route('pemilik.dashboard') }}"
                           class="block px-4 py-3 rounded-xl hover:bg-samben-tint">
                            Dashboard
                        </a>

                        <a href="{{ route('pemilik.jobs.create') }}"
                           class="block px-4 py-3 rounded-xl hover:bg-samben-tint">
                            Pasang Lowongan
                        </a>

                    @endif

                    <a href="{{ route('home') }}#faq"
                       class="block px-4 py-3 rounded-xl hover:bg-samben-tint">
                        Bantuan
                    </a>

                    <a href="{{ route('profile.edit') }}"
                       class="block px-4 py-3 rounded-xl hover:bg-samben-tint">
                        Profil
                    </a>

                    <div class="pt-2 border-t border-gray-100">

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <button type="submit"
                                    class="w-full text-left px-4 py-3 rounded-xl text-red-600 font-semibold hover:bg-red-50">
                                Keluar
                            </button>
                        </form>

                    </div>

                @endauth

            </div>

        </details>

    </div>
</header>
