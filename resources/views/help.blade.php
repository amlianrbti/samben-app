@extends('layouts.samben')
@section('title', 'Pusat bantuan')
@section('content')
<div class="max-w-3xl mx-auto">
  <h1 class="text-2xl font-extrabold">Pusat bantuan</h1>
  <p class="text-sm text-samben-green/70 mt-1">Jawaban cepat dan tips supaya melamar dan merekrut tetap aman.</p>

  <section class="mt-6 bg-white rounded-2xl border border-gray-100 shadow-card p-5 sm:p-7" aria-labelledby="h-faq">
    <h2 id="h-faq" class="text-lg font-extrabold">Pertanyaan umum</h2>
    <div class="mt-3 divide-y divide-gray-100">
      @forelse ($faqs as $f)
        <details class="py-3 group">
          <summary class="cursor-pointer font-bold">{{ $f->pertanyaan }}</summary>
          <p class="mt-2 text-sm leading-relaxed text-samben-green/80">{{ $f->jawaban }}</p>
        </details>
      @empty
        <p class="py-3 text-sm text-samben-green/70">Belum ada pertanyaan umum. Hubungi admin lewat tombol di bawah.</p>
      @endforelse
    </div>
  </section>

  <section class="mt-6 bg-samben-orangeBg rounded-2xl border border-samben-orange/30 p-5 sm:p-7" aria-labelledby="h-aman">
    <h2 id="h-aman" class="text-lg font-extrabold">Tips melamar dengan aman</h2>
    <ul class="mt-3 space-y-2 text-sm text-samben-green/85 list-disc pl-5">
      <li>Jangan pernah membayar biaya apa pun untuk melamar atau mulai bekerja.</li>
      <li>Bertemu pertama kali di tempat usaha atau tempat ramai, dan beri tahu keluarga.</li>
      <li>Utamakan usaha dengan lencana "Profil lengkap" dan foto toko yang jelas.</li>
      <li>Curiga jika gaji jauh di atas wajar atau pemilik minta pindah ke aplikasi lain.</li>
      <li>Temukan lowongan mencurigakan? Tekan "Laporkan lowongan ini" di halaman detailnya.</li>
    </ul>
  </section>

  @if ($adminWa)
    <div class="mt-6 text-center">
      <a href="https://wa.me/{{ $adminWa }}?text={{ rawurlencode('Halo admin SAMBEN, saya butuh bantuan.') }}" target="_blank" rel="noopener"
         class="inline-flex rounded-xl bg-samben-teal px-6 py-3 text-sm font-bold text-white hover:bg-samben-tealDark">Hubungi admin lewat WhatsApp</a>
    </div>
  @endif
</div>
@endsection
