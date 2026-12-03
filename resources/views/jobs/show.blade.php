@extends('layouts.samben')
@section('title', $job->judul)
@section('content')
@php
  $b = $job->business;
  $harian = $job->tipe_gaji === 'harian';
  $foto = $b->foto_toko ?: $job->foto;
  $user = auth()->user();
@endphp
<div class="max-w-3xl mx-auto">
  <a href="{{ route('home') }}" class="text-sm font-bold text-samben-tealDark hover:underline">&larr; Kembali ke lowongan</a>

  @if (session('status'))
    <div role="status" class="mt-4 rounded-xl border border-samben-teal/30 bg-samben-tealBg px-4 py-3 text-sm font-semibold text-samben-tealDark">{{ session('status') }}</div>
  @endif

  <article class="mt-4 bg-white rounded-2xl border border-gray-100 shadow-card overflow-hidden">
    @if ($foto)
      <img src="{{ asset('storage/'.$foto) }}" alt="Foto {{ $b->nama_usaha }}" onerror="this.remove()" class="h-56 w-full object-cover">
    @endif
    <div class="p-5 sm:p-8">
      <div class="flex flex-wrap items-center gap-2 text-xs font-extrabold">
        <span class="rounded-full bg-samben-tealBg px-3 py-1 text-samben-tealDark">{{ $b->category?->nama ?? 'Lainnya' }}</span>
        @if ($job->is_urgent) <span class="rounded-full bg-red-50 px-3 py-1 text-red-700 border border-red-200">Butuh cepat</span> @endif
        @if ($b->foto_toko) <span class="rounded-full bg-samben-tealBg px-3 py-1 text-samben-tealDark">Profil lengkap</span> @endif
      </div>
      <h1 class="mt-3 text-2xl sm:text-3xl font-extrabold leading-tight">{{ $job->judul }}</h1>
      <p class="mt-1 font-semibold text-samben-green/75">{{ $b->nama_usaha }}</p>

      <dl class="mt-6 grid grid-cols-2 gap-4 text-sm">
        <div class="rounded-xl bg-samben-tint p-4"><dt class="font-bold text-samben-green/70">Gaji {{ $harian ? 'harian' : 'bulanan' }}</dt>
          <dd class="mt-1 text-lg font-extrabold">Rp {{ number_format($job->besaran_gaji, 0, ',', '.') }}<span class="text-sm font-semibold">/{{ $harian ? 'hari' : 'bulan' }}</span></dd></div>
        <div class="rounded-xl bg-samben-tint p-4"><dt class="font-bold text-samben-green/70">Tayang sampai</dt>
          <dd class="mt-1 text-lg font-extrabold">{{ optional($job->expires_at)->translatedFormat('d M Y') ?? '-' }}</dd></div>
        <div class="col-span-2 rounded-xl bg-samben-tint p-4"><dt class="font-bold text-samben-green/70">Lokasi</dt>
          <dd class="mt-1 font-semibold">{{ $b->alamat }}</dd></div>
      </dl>

      <h2 class="mt-8 text-lg font-extrabold">Deskripsi pekerjaan</h2>
      <div class="mt-2 text-[15px] leading-relaxed text-samben-green/85">{!! nl2br(e($job->deskripsi)) !!}</div>
      <p class="mt-4 text-xs text-samben-green/60">Dilihat {{ $job->views }}x &middot; {{ $total }} pelamar</p>

      <div class="mt-8 border-t border-gray-100 pt-6">
        @if (! $open)
          <div class="rounded-xl bg-gray-100 px-4 py-3 text-sm font-semibold">Lowongan ini sudah {{ $job->status === 'terisi' ? 'terisi' : 'tidak tayang' }}, jadi tidak menerima pelamar baru.</div>
        @elseif (! $user)
          <a href="{{ route('login') }}" class="block w-full rounded-xl bg-samben-green py-3 text-center text-sm font-extrabold text-white hover:bg-samben-greenHover">Masuk untuk melamar</a>
          <p class="mt-3 text-center text-sm text-samben-green/70">Belum punya akun? <a href="{{ route('register', ['role' => 'pencari']) }}" class="font-bold text-samben-tealDark hover:underline">Daftar sebagai pencari kerja</a></p>
        @elseif ($user->role === 'pemilik')
          <div class="rounded-xl bg-samben-orangeBg px-4 py-3 text-sm font-semibold">Kamu masuk sebagai pemilik usaha. Hanya akun pencari kerja yang bisa melamar.</div>
        @elseif ($applied)
          <div class="rounded-xl bg-samben-tealBg px-4 py-3 text-sm font-bold text-samben-tealDark">Lamaranmu sudah terkirim. <a href="{{ route('pencari.applications') }}" class="underline">Lihat status lamaran</a></div>
        @else
          <form method="POST" action="{{ route('jobs.apply', $job) }}">@csrf
            <button class="w-full rounded-xl bg-samben-green py-3 text-sm font-extrabold text-white hover:bg-samben-greenHover focus-visible:ring-2 focus-visible:ring-samben-teal focus-visible:ring-offset-2">Lamar sekarang</button>
          </form>
          <p class="mt-3 text-center text-xs text-samben-green/65">Pemilik usaha menghubungimu lewat WhatsApp tanpa melihat nomor pribadimu dibagikan sembarangan.</p>
        @endif
      </div>
    </div>
  </article>

  <section id="lapor" class="mt-6 text-sm">
    @if ($user && $user->role === 'pencari')
      @if ($reported)
        <p class="text-samben-green/70">Kamu sudah melaporkan lowongan ini. Terima kasih.</p>
      @else
        <details class="rounded-2xl border border-gray-200 bg-white p-4" @if ($errors->any()) open @endif>
          <summary class="cursor-pointer font-bold text-red-700">Laporkan lowongan ini</summary>
          <form method="POST" action="{{ route('jobs.report', $job) }}" class="mt-4 grid gap-3">
            @csrf
            @if ($errors->any()) <p class="text-red-700">{{ $errors->first() }}</p> @endif
            <div>
              <label for="alasan" class="mb-1 block font-bold">Alasan</label>
              <select id="alasan" name="alasan" required class="w-full rounded-xl border border-gray-200 px-3 py-2.5 font-medium">
                @foreach (['Lowongan palsu atau penipuan', 'Diminta membayar biaya', 'Gaji tidak sesuai', 'Informasi tidak jelas', 'Lainnya'] as $r)
                  <option value="{{ $r }}" @selected(old('alasan') === $r)>{{ $r }}</option>
                @endforeach
              </select>
            </div>
            <div>
              <label for="catatan" class="mb-1 block font-bold">Catatan <span class="font-medium text-samben-green/60">(opsional)</span></label>
              <textarea id="catatan" name="catatan" rows="2" maxlength="200" class="w-full rounded-xl border border-gray-200 px-3 py-2.5 font-medium">{{ old('catatan') }}</textarea>
            </div>
            <div><button class="rounded-xl bg-red-700 px-4 py-2.5 font-bold text-white hover:bg-red-800">Kirim laporan</button></div>
          </form>
        </details>
      @endif
    @elseif (! $user)
      <a href="{{ route('login') }}" class="font-semibold text-red-700 hover:underline">Masuk untuk melaporkan lowongan ini</a>
    @endif
  </section>
</div>
<script>if (location.hash === '#lapor') { var d = document.querySelector('#lapor details'); if (d) d.open = true; }</script>
@endsection
