@extends('layouts.samben')
@section('title', 'Pasang lowongan')
@section('content')
@php
  $in  = 'w-full rounded-xl border border-gray-200 bg-white px-3.5 py-2.5 text-sm font-medium focus:border-samben-teal focus:ring-2 focus:ring-samben-teal/20 focus:outline-none';
  $lb  = 'block text-sm font-bold mb-1.5';
@endphp
<div class="max-w-2xl mx-auto">
  <a href="{{ route('pemilik.dashboard') }}" class="text-sm font-bold text-samben-tealDark hover:underline">&larr; Kembali ke dashboard</a>
  <h1 class="text-2xl font-extrabold mt-3">Pasang lowongan</h1>
  <p class="text-sm text-samben-green/70 mt-1">Isi singkat saja. Lowongan langsung tampil di beranda dan diurutkan dari jarak terdekat pelamar.</p>

  <form method="POST" action="{{ route('pemilik.jobs.store') }}" enctype="multipart/form-data"
        class="mt-6 bg-white rounded-2xl border border-gray-100 shadow-card p-5 sm:p-7 grid grid-cols-1 sm:grid-cols-2 gap-4">
    @csrf
    @if ($errors->any())
      <ul class="sm:col-span-2 rounded-xl bg-red-50 px-4 py-3 text-sm text-red-700 list-disc pl-8">@foreach ($errors->all() as $m)<li>{{ $m }}</li>@endforeach</ul>
    @endif
    <div class="sm:col-span-2">
      <label for="business_id" class="{{ $lb }}">Usaha</label>
      <select id="business_id" name="business_id" required class="{{ $in }}">
        @foreach ($businesses as $b) <option value="{{ $b->id }}" @selected(old('business_id', $businesses->count() === 1 ? $b->id : null) == $b->id)>{{ $b->nama_usaha }}</option> @endforeach
      </select>
    </div>
    <div class="sm:col-span-2">
      <label for="judul" class="{{ $lb }}">Posisi yang dicari</label>
      <input id="judul" name="judul" value="{{ old('judul') }}" required maxlength="100" placeholder="Contoh: Kasir dan pramuniaga" class="{{ $in }}">
    </div>
    <div class="sm:col-span-2">
      <label for="deskripsi" class="{{ $lb }}">Deskripsi singkat</label>
      <textarea id="deskripsi" name="deskripsi" rows="4" required maxlength="1000" placeholder="Tugas, jam kerja, dan syarat sederhana" class="{{ $in }}">{{ old('deskripsi') }}</textarea>
    </div>
    <div>
      <label for="tipe_gaji" class="{{ $lb }}">Tipe gaji</label>
      <select id="tipe_gaji" name="tipe_gaji" class="{{ $in }}">
        <option value="harian" @selected(old('tipe_gaji') === 'harian')>Harian</option>
        <option value="bulanan" @selected(old('tipe_gaji') === 'bulanan')>Bulanan</option>
      </select>
    </div>
    <div>
      <label for="besaran_gaji" class="{{ $lb }}">Besaran gaji (Rp)</label>
      <input id="besaran_gaji" name="besaran_gaji" type="number" inputmode="numeric" min="10000" step="1000" value="{{ old('besaran_gaji') }}" required placeholder="85000" class="{{ $in }}">
    </div>
    <fieldset class="sm:col-span-2">
      <legend class="{{ $lb }}">Masa tayang</legend>
      <div class="grid grid-cols-4 gap-3">
        @foreach ([3, 7, 14, 30] as $d)
          <label class="cursor-pointer">
            <input type="radio" name="masa_tayang" value="{{ $d }}" class="peer sr-only" @checked((int) old('masa_tayang', 7) === $d)>
            <span class="block text-center rounded-xl border border-gray-200 py-2.5 text-sm font-semibold peer-checked:border-samben-teal peer-checked:bg-samben-tealBg peer-checked:text-samben-tealDark peer-focus-visible:ring-2 peer-focus-visible:ring-samben-teal">{{ $d }} hari</span>
          </label>
        @endforeach
      </div>
      <p class="mt-1 text-xs text-samben-green/65">Setelah masa tayang habis, lowongan otomatis kedaluwarsa dan hilang dari beranda.</p>
    </fieldset>
    <label class="sm:col-span-2 flex items-start gap-3 rounded-xl bg-samben-orangeBg border border-samben-orange/30 p-3.5 cursor-pointer">
      <input type="checkbox" name="is_urgent" value="1" class="mt-1 rounded border-gray-300 text-samben-orange focus:ring-samben-orange" @checked(old('is_urgent'))>
      <span class="text-sm"><b>Butuh cepat / kerja hari ini</b><br><span class="text-samben-green/70">Lowongan diberi badge merah agar cepat terlihat.</span></span>
    </label>
    <div class="sm:col-span-2">
      <label for="foto" class="{{ $lb }}">Foto bukti <span class="font-medium text-samben-green/60">(opsional, kertas lowongan atau tampak toko, maks. 2 MB)</span></label>
      <input id="foto" type="file" name="foto" accept="image/jpeg,image/png,image/webp" class="block w-full text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-samben-tealBg file:px-4 file:py-2 file:font-bold file:text-samben-tealDark">
    </div>
    <div class="sm:col-span-2"><button class="px-6 py-3 rounded-xl text-sm font-bold text-white bg-samben-green hover:bg-samben-greenHover transition">Pasang lowongan</button></div>
  </form>
</div>
@endsection
