@extends('layouts.samben')
@section('title', 'Pelamar')
@section('content')
@php
  $in = 'rounded-xl border border-gray-200 bg-white px-3 py-2 text-sm font-medium focus:border-samben-teal focus:ring-2 focus:ring-samben-teal/20 focus:outline-none';
  $map = [
    'baru'      => ['Baru', 'bg-gray-100 text-samben-green/70'],
    'wawancara' => ['Wawancara', 'bg-samben-tealBg text-samben-tealDark'],
    'ditolak'   => ['Ditolak', 'bg-red-50 text-red-700'],
    'diterima'  => ['Diterima', 'bg-samben-orangeBg text-samben-orangeHover'],
  ];
@endphp
<div class="max-w-3xl mx-auto">
  <a href="{{ route('pemilik.dashboard') }}" class="text-sm font-bold text-samben-tealDark hover:underline">&larr; Kembali ke dashboard</a>
  <h1 class="mt-3 text-2xl font-extrabold">Pelamar: {{ $job->judul }}</h1>
  <p class="text-sm text-samben-green/70 mt-1">{{ $job->business->nama_usaha }} &middot; {{ $apps->count() }} pelamar</p>

  @if (session('status'))
    <div role="status" class="mt-4 rounded-xl border border-samben-teal/30 bg-samben-tealBg px-4 py-3 text-sm font-semibold text-samben-tealDark">{{ session('status') }}</div>
  @endif
  @if ($errors->any())
    <ul class="mt-4 rounded-xl bg-red-50 px-4 py-3 text-sm text-red-700 list-disc pl-8">@foreach ($errors->all() as $m)<li>{{ $m }}</li>@endforeach</ul>
  @endif

  <div class="mt-6 grid gap-4">
  @forelse ($apps as $a)
    @php
      $u = $users[$a->user_id] ?? null;
      [$label, $cls] = $map[$a->status] ?? [ucfirst($a->status), 'bg-gray-100'];
      $dt = $a->tanggal_wawancara ? \Illuminate\Support\Carbon::parse($a->tanggal_wawancara) : null;
    @endphp
    @continue(! $u)
    <article class="bg-white rounded-2xl border border-gray-100 shadow-card p-5">
      <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
          <h2 class="text-lg font-extrabold">{{ $u->nama }}</h2>
          <p class="text-sm text-samben-green/70">
            {{ $u->usia ? $u->usia.' tahun' : 'Usia belum diisi' }}
            @if ($u->jenis_kelamin) &middot; {{ $u->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }} @endif
            @if ($u->alamat) &middot; {{ $u->alamat }} @endif
          </p>
        </div>
        <span class="rounded-full px-3 py-1 text-xs font-extrabold {{ $cls }}">{{ $label }}</span>
      </div>

      <div class="mt-3 text-sm">
        <p class="font-bold">Pengalaman</p>
        @forelse (($history[$u->id] ?? collect())->take(3) as $h)
          <p class="text-samben-green/75">{{ $h->posisi }} di {{ $h->nama_tempat }}@if ($h->lama_tahun) ({{ $h->lama_tahun }} tahun)@endif</p>
        @empty
          <p class="text-samben-green/60">Belum mengisi pengalaman.</p>
        @endforelse
      </div>

      <form method="POST" action="{{ route('pemilik.applications.update', $a) }}" class="mt-4 flex flex-wrap items-end gap-3">
        @csrf @method('PATCH')
        <div>
          <label class="block text-xs font-bold mb-1" for="st{{ $a->id }}">Tetapkan status</label>
          <select id="st{{ $a->id }}" name="status" class="{{ $in }}" onchange="this.closest('form').querySelector('.js-dt').classList.toggle('hidden', this.value!=='wawancara')">
            @foreach (['wawancara' => 'Undang wawancara', 'ditolak' => 'Tolak', 'diterima' => 'Terima'] as $v => $t)
              <option value="{{ $v }}" @selected($a->status === $v)>{{ $t }}</option>
            @endforeach
          </select>
        </div>
        <div class="js-dt {{ $a->status === 'wawancara' || $a->status === 'baru' ? '' : 'hidden' }}">
          <label class="block text-xs font-bold mb-1" for="dt{{ $a->id }}">Tanggal dan jam wawancara</label>
          <input id="dt{{ $a->id }}" type="datetime-local" name="tanggal_wawancara" value="{{ $dt ? $dt->format('Y-m-d\TH:i') : '' }}" class="{{ $in }}">
        </div>
        <button class="rounded-xl bg-samben-green px-4 py-2.5 text-sm font-bold text-white hover:bg-samben-greenHover">Simpan</button>
      </form>

      @if ($a->status !== 'baru')
        <div class="mt-4 flex flex-wrap items-center gap-3">
          <a href="{{ route('pemilik.applications.wa', $a) }}" target="_blank" rel="noopener" class="rounded-xl bg-samben-teal px-4 py-2.5 text-sm font-bold text-white hover:bg-samben-tealDark">Kirim lewat WhatsApp</a>
          <details class="text-sm"><summary class="cursor-pointer font-semibold text-samben-tealDark">Lihat pesan</summary>
            <p class="mt-2 max-w-md rounded-xl bg-samben-tint p-3 text-samben-green/80">{{ $messages[$a->id] }}</p></details>
        </div>
      @endif
    </article>
  @empty
    <div class="bg-white rounded-2xl border border-dashed border-gray-300 p-10 text-center">
      <p class="font-bold">Belum ada pelamar.</p>
      <p class="text-sm text-samben-green/70 mt-1">Pelamar akan muncul di sini begitu ada yang menekan tombol Lamar.</p>
    </div>
  @endforelse
  </div>
</div>
@endsection
