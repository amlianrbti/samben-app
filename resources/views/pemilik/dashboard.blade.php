@extends('layouts.samben')
@section('title', 'Dashboard')
@section('content')
@php $btn = 'inline-flex px-5 py-2.5 rounded-xl text-sm font-bold text-white bg-samben-green hover:bg-samben-greenHover transition focus-visible:ring-2 focus-visible:ring-samben-teal focus-visible:ring-offset-2'; @endphp
@if (session('status'))
  <div role="status" class="mb-6 rounded-xl border border-samben-teal/30 bg-samben-tealBg px-4 py-3 text-sm font-semibold text-samben-tealDark">{{ session('status') }}</div>
@endif
<div class="flex flex-wrap items-center justify-between gap-3 mb-6">
  <div>
    <h1 class="text-2xl font-extrabold">Dashboard pemilik usaha</h1>
    <p class="text-sm text-samben-green/70 mt-1">Halo, {{ auth()->user()->nama }}. Kelola lowongan usahamu di sini.</p>
  </div>
  <a href="{{ route('pemilik.jobs.create') }}" class="{{ $btn }}">+ Pasang lowongan</a>
</div>

<div class="grid gap-4">
@forelse ($posts as $p)
  @php
    $expired = $p->status === 'aktif' && $p->expires_at && $p->expires_at->isPast();
    [$label, $cls] = $p->status === 'terisi' ? ['Terisi', 'bg-gray-100 text-samben-green/70']
        : ($expired || $p->status === 'expired' ? ['Kedaluwarsa', 'bg-red-50 text-red-700'] : ['Aktif', 'bg-samben-tealBg text-samben-tealDark']);
  @endphp
  <article class="bg-white rounded-2xl border border-gray-100 shadow-card p-5 flex flex-wrap items-center justify-between gap-4">
    <div class="min-w-0">
      <div class="flex flex-wrap items-center gap-2">
        <h2 class="text-lg font-extrabold">{{ $p->judul }}</h2>
        <span class="rounded-full px-2.5 py-0.5 text-xs font-extrabold {{ $cls }}">{{ $label }}</span>
        @if ($p->is_urgent) <span class="rounded-full bg-red-50 px-2.5 py-0.5 text-xs font-extrabold text-red-700">Butuh cepat</span> @endif
      </div>
      <p class="text-sm text-samben-green/70 mt-1">{{ $p->business->nama_usaha }} · Rp {{ number_format($p->besaran_gaji, 0, ',', '.') }}/{{ $p->tipe_gaji === 'harian' ? 'hari' : 'bulan' }}</p>
      <p class="text-xs text-samben-green/60 mt-1">
        Tayang sampai {{ optional($p->expires_at)->translatedFormat('d M Y') ?? '-' }} · Dilihat {{ $p->views }}x · {{ $applicants[$p->id] ?? 0 }} pelamar
      </p>
      <a href="{{ route('pemilik.applicants', $p) }}" class="mt-2 inline-block text-sm font-bold text-samben-tealDark hover:underline">Kelola pelamar ({{ $applicants[$p->id] ?? 0 }})</a>
    </div>
    @if ($p->status === 'aktif' && ! $expired)
      <form method="POST" action="{{ route('pemilik.jobs.filled', $p) }}" onsubmit="return confirm('Tandai terisi? Lowongan akan hilang dari beranda dan tidak menerima pelamar baru.')">
        @csrf @method('PATCH')
        <button class="px-4 py-2.5 rounded-xl border border-gray-200 text-sm font-bold hover:border-samben-teal">Tandai terisi</button>
      </form>
    @endif
    @if ($p->status !== 'terisi')
      <form method="POST" action="{{ route('pemilik.jobs.extend', $p) }}" class="flex items-center gap-2">
        @csrf @method('PATCH')
        <label class="sr-only" for="ext{{ $p->id }}">Perpanjang masa tayang</label>
        <select id="ext{{ $p->id }}" name="masa_tayang" class="rounded-xl border border-gray-200 px-2.5 py-2 text-sm font-medium">
          @foreach ([3, 7, 14, 30] as $n) <option value="{{ $n }}" @selected($n === 7)>{{ $n }} hari</option> @endforeach
        </select>
        <button class="px-4 py-2.5 rounded-xl border border-gray-200 text-sm font-bold hover:border-samben-teal">Perpanjang</button>
      </form>
    @endif
  </article>
@empty
  <div class="bg-white rounded-2xl border border-dashed border-gray-300 p-10 text-center">
    <p class="font-bold">Belum ada lowongan.</p>
    <p class="text-sm text-samben-green/70 mt-1 mb-5">Pasang lowongan pertama, cukup satu menit.</p>
    <a href="{{ route('pemilik.jobs.create') }}" class="{{ $btn }}">Pasang lowongan</a>
  </div>
@endforelse
</div>
@endsection
