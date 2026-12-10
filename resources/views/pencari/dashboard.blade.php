@extends('layouts.samben')

@section('title', 'Dashboard Pencari Kerja')

@section('content')
<div class="space-y-8">

    {{-- Welcome Section --}}
    <section class="rounded-3xl bg-samben-green p-6 sm:p-8 text-white">
        <p class="text-sm font-semibold text-white/70">
            Dashboard pencari kerja
        </p>

        <h1 class="mt-2 text-2xl sm:text-3xl font-extrabold">
            Halo, {{ $user->nama }}!
        </h1>

        <p class="mt-2 max-w-2xl text-sm sm:text-base text-white/80">
            Selamat datang di SAMBEN. Temukan pekerjaan di sekitar
            tempat tinggalmu dan pantau proses lamaranmu dari sini.
        </p>
    </section>

    {{-- Ringkasan Aktivitas --}}
    <section>
        <div class="mb-4">
            <h2 class="text-xl font-extrabold">
                Ringkasan Aktivitas
            </h2>

            <p class="mt-1 text-sm text-samben-green/70">
                Pantau perkembangan lamaran pekerjaanmu.
            </p>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">

            @foreach ([
                ['Total Lamaran', $totalApplications],
                ['Menunggu', $waitingApplications],
                ['Wawancara', $interviewApplications],
                ['Diterima', $acceptedApplications]
            ] as [$label, $value])

                <div class="rounded-2xl border border-gray-100
                            bg-white p-4 sm:p-5 shadow-card">

                    <p class="text-xs sm:text-sm font-semibold
                              text-samben-green/65">
                        {{ $label }}
                    </p>

                    <p class="font-heading mt-2 text-2xl sm:text-3xl font-extrabold">
                        {{ $value }}
                    </p>
                </div>

            @endforeach

        </div>

        <a href="{{ route('pencari.applications') }}"
           class="mt-4 inline-flex text-sm font-bold
                  text-samben-tealDark hover:underline">
            Lihat semua lamaran →
        </a>
    </section>

    {{-- Lowongan Terbaru --}}
    <section>

        <div class="mb-4 flex flex-wrap items-end justify-between gap-3">
            <div>
                <h2 class="text-xl font-extrabold">
                    Lowongan Terbaru
                </h2>

                <p class="mt-1 text-sm text-samben-green/70">
                    Beberapa peluang kerja yang masih tersedia.
                </p>
            </div>

            <a href="{{ route('home') }}#lowongan"
               class="text-sm font-bold text-samben-tealDark hover:underline">
                Jelajahi semua →
            </a>
        </div>

        <div class="grid gap-4 md:grid-cols-2">

            @forelse ($recentJobs as $job)

                <article class="rounded-2xl border border-gray-100
                                bg-white p-5 shadow-card">

                    <div class="flex items-start justify-between gap-3">

                        <div class="min-w-0">

                            <h3 class="font-extrabold">
                                {{ $job->judul }}
                            </h3>

                            <p class="mt-1 text-sm text-samben-green/70">
                                {{ $job->business->nama_usaha }}
                            </p>

                            <p class="mt-2 text-xs text-samben-green/60">
                                {{ $job->business->category?->nama ?? 'Lainnya' }}
                                ·
                                {{ $job->tipe_gaji === 'harian' ? 'Harian' : 'Bulanan' }}
                            </p>

                        </div>

                        @if ($job->is_urgent)
                            <span class="shrink-0 rounded-full bg-red-50
                                         px-2.5 py-1 text-xs font-bold text-red-700">
                                Butuh cepat
                            </span>
                        @endif

                    </div>

                    <p class="mt-3 text-sm font-bold">
                        Rp {{ number_format($job->besaran_gaji, 0, ',', '.') }}
                        /{{ $job->tipe_gaji === 'harian' ? 'hari' : 'bulan' }}
                    </p>

                    <a href="{{ route('jobs.show', $job) }}"
                       class="mt-4 inline-flex rounded-xl border
                              border-samben-teal px-4 py-2 text-sm
                              font-bold text-samben-tealDark">
                        Lihat Detail
                    </a>

                </article>

            @empty

                <div class="rounded-2xl border border-dashed
                            border-gray-300 bg-white p-8 text-center
                            md:col-span-2">

                    <p class="font-bold">
                        Belum ada lowongan aktif.
                    </p>

                    <p class="mt-1 text-sm text-samben-green/70">
                        Silakan periksa kembali nanti.
                    </p>

                </div>

            @endforelse

        </div>
    </section>

</div>
@endsection
