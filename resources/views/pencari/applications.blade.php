@extends('layouts.samben')
@section('title', 'Lamaran saya')
@section('content')
@php
  $map = [
    'baru'      => ['Terkirim', 'bg-gray-100 text-samben-green/70'],
    'wawancara' => ['Diundang wawancara', 'bg-samben-tealBg text-samben-tealDark'],
    'ditolak'   => ['Belum cocok', 'bg-red-50 text-red-700'],
    'diterima'  => ['Diterima', 'bg-samben-orangeBg text-samben-orangeHover'],
  ];
@endphp
<div class="max-w-3xl mx-auto">
  <h1 class="text-2xl font-extrabold">Lamaran saya</h1>
  <p class="text-sm text-samben-green/70 mt-1">Pantau status lamaran di sini. Kabar wawancara juga dikirim lewat WhatsApp.</p>

  <div class="mt-6 grid gap-4">
  @forelse ($apps as $a)
    @php
      $job = $jobs[$a->job_post_id] ?? null;
      [$label, $cls] = $map[$a->status] ?? [ucfirst($a->status), 'bg-gray-100 text-samben-green/70'];
    @endphp
    <article class="bg-white rounded-2xl border border-gray-100 shadow-card p-5">
      <div class="flex flex-wrap items-start justify-between gap-3">
        <div class="min-w-0">
          @if ($job)
            <a href="{{ route('jobs.show', $job) }}" class="font-heading text-lg font-extrabold hover:underline">{{ $job->judul }}</a>
            <p class="text-sm text-samben-green/70 mt-0.5">{{ $job->business->nama_usaha ?? '-' }}</p>
          @else
            <p class="font-heading text-lg font-extrabold">Lowongan sudah dihapus</p>
          @endif
        </div>
        <span class="rounded-full px-3 py-1 text-xs font-extrabold {{ $cls }}">{{ $label }}</span>
      </div>
      <p class="mt-3 text-xs text-samben-green/60">Dikirim {{ $a->created_at->translatedFormat('d M Y') }}
        @if ($a->tanggal_wawancara) &middot; Wawancara: {{ \Illuminate\Support\Carbon::parse($a->tanggal_wawancara)->translatedFormat('d M Y, H:i') }} @endif
      </p>
    </article>
  @empty
    <div class="bg-white rounded-2xl border border-dashed border-gray-300 p-10 text-center">
      <p class="font-bold">Belum ada lamaran.</p>
      <p class="text-sm text-samben-green/70 mt-1 mb-5">Cari lowongan terdekat dan lamar dengan satu tombol.</p>
      <a href="{{ route('home') }}" class="inline-flex px-5 py-2.5 rounded-xl text-sm font-bold text-white bg-samben-green hover:bg-samben-greenHover">Cari lowongan</a>
    </div>
  @endforelse
  </div>
</div>
@endsection
