@extends('layouts.samben')
@section('title', 'Profil')
@section('content')
@php
    $in   = 'w-full rounded-xl border border-gray-200 bg-white px-3.5 py-2.5 text-sm font-medium placeholder-samben-green/40 focus:border-samben-teal focus:ring-2 focus:ring-samben-teal/20 focus:outline-none';
    $lb   = 'block text-sm font-bold mb-1.5';
    $btn  = 'px-5 py-2.5 rounded-xl text-sm font-bold text-white bg-samben-green hover:bg-samben-greenHover transition focus-visible:ring-2 focus-visible:ring-samben-teal focus-visible:ring-offset-2';
    $card = 'bg-white rounded-2xl border border-gray-100 shadow-card p-5 sm:p-7';
    $pemilik = $user->role === 'pemilik';
    $wa = '+'.chunk_split(substr($user->no_wa, 0, 2), 2, '').' '.substr($user->no_wa, 2);
    $fields = $pemilik ? [$user->alamat, $businesses->isNotEmpty(), $businesses->contains(fn ($b) => $b->foto_toko)] : [$user->usia, $user->jenis_kelamin, $user->alamat, $histories->isNotEmpty()];
    $pct = (int) round(collect($fields)->filter()->count() / count($fields) * 100);
@endphp

@if (session('status'))
    <div role="status" class="mb-6 rounded-xl border border-samben-teal/30 bg-samben-tealBg px-4 py-3 text-sm font-semibold text-samben-tealDark">{{ session('status') }}</div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

  {{-- RINGKASAN --}}
  <aside class="lg:col-span-4 lg:sticky lg:top-24 {{ $card }}">
    <div class="flex items-center gap-4">
      <div class="w-16 h-16 rounded-2xl bg-samben-orange text-white grid place-items-center font-heading text-2xl font-extrabold" aria-hidden="true">{{ mb_strtoupper(mb_substr($user->nama, 0, 1)) }}</div>
      <div class="min-w-0">
        <h1 class="text-xl font-extrabold leading-tight break-words">{{ $user->nama }}</h1>
        <p class="text-sm font-semibold text-samben-tealDark">{{ $pemilik ? 'Pemilik usaha' : 'Pencari kerja' }}</p>
      </div>
    </div>
    <dl class="mt-6 space-y-3 text-sm">
      <div><dt class="font-bold">Nomor WhatsApp</dt><dd class="text-samben-green/75">{{ $wa }}</dd></div>
      <div><dt class="font-bold">Domisili</dt><dd class="text-samben-green/75">{{ $user->alamat ?: 'Belum diisi' }}</dd></div>
      @unless ($pemilik)
        <div><dt class="font-bold">Usia</dt><dd class="text-samben-green/75">{{ $user->usia ? $user->usia.' tahun' : 'Belum diisi' }}</dd></div>
      @endunless
    </dl>
    <div class="mt-6">
      <div class="flex justify-between text-sm font-bold"><span>Kelengkapan profil</span><span>{{ $pct }}%</span></div>
      <div class="mt-2 h-2 rounded-full bg-samben-tealBg overflow-hidden" role="progressbar" aria-valuenow="{{ $pct }}" aria-valuemin="0" aria-valuemax="100">
        <div class="h-full rounded-full bg-samben-teal" style="width: {{ $pct }}%"></div>
      </div>
      <p class="mt-2 text-xs text-samben-green/65">{{ $pemilik ? 'Tambahkan foto toko agar lowonganmu tampil dengan foto dan lencana "Profil lengkap".' : 'Pemilik usaha melihat data ini saat kamu melamar.' }}</p>
    </div>
  </aside>

  <div class="lg:col-span-8 space-y-6">

    {{-- DATA DIRI --}}
    <section class="{{ $card }}" aria-labelledby="h-diri">
      <h2 id="h-diri" class="text-lg font-extrabold">Data diri</h2>
      <p class="text-sm text-samben-green/65 mt-1">Nomor WhatsApp tidak bisa diubah karena dipakai untuk masuk.</p>
      <form method="POST" action="{{ route('profile.update') }}" class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-4">
        @csrf @method('PATCH')
        <div class="sm:col-span-2">
          <label for="nama" class="{{ $lb }}">Nama lengkap</label>
          <input id="nama" name="nama" value="{{ old('nama', $user->nama) }}" required class="{{ $in }}">
          @error('nama') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
        </div>
        <div>
          <label for="usia" class="{{ $lb }}">Usia</label>
          <input id="usia" name="usia" type="number" inputmode="numeric" min="14" max="80" value="{{ old('usia', $user->usia) }}" class="{{ $in }}">
          @error('usia') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
        </div>
        <fieldset>
          <legend class="{{ $lb }}">Jenis kelamin</legend>
          <div class="flex gap-3">
            @foreach (['L' => 'Laki-laki', 'P' => 'Perempuan'] as $v => $t)
              <label class="flex-1 cursor-pointer">
                <input type="radio" name="jenis_kelamin" value="{{ $v }}" class="peer sr-only" @checked(old('jenis_kelamin', $user->jenis_kelamin) === $v)>
                <span class="block text-center rounded-xl border border-gray-200 py-2.5 text-sm font-semibold peer-checked:border-samben-teal peer-checked:bg-samben-tealBg peer-checked:text-samben-tealDark peer-focus-visible:ring-2 peer-focus-visible:ring-samben-teal">{{ $t }}</span>
              </label>
            @endforeach
          </div>
        </fieldset>
        <div class="sm:col-span-2">
          <label for="alamat" class="{{ $lb }}">Alamat domisili</label>
          <input id="alamat" name="alamat" value="{{ old('alamat', $user->alamat) }}" placeholder="Contoh: Jl. Veteran, Malang" class="{{ $in }}">
          @error('alamat') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
        </div>
        <div class="sm:col-span-2">
          <label for="kontak_pemulihan" class="{{ $lb }}">Kontak pemulihan <span class="font-medium text-samben-green/60">(opsional)</span></label>
          <input id="kontak_pemulihan" name="kontak_pemulihan" value="{{ old('kontak_pemulihan', $user->kontak_pemulihan) }}" placeholder="Nomor keluarga atau teman, untuk bantu pulihkan akun" class="{{ $in }}">
        </div>
        <div class="sm:col-span-2"><button class="{{ $btn }}">Simpan data diri</button></div>
      </form>
    </section>

    @if ($pemilik)
      {{-- PROFIL USAHA --}}
      @foreach ($businesses->concat([new \App\Models\Business]) as $b)
        @php $isNew = ! $b->exists; $bag = $errors->business; $mine = ! $b->exists || old('_biz') == $b->id; @endphp
        <section class="{{ $card }}" aria-labelledby="h-biz-{{ $b->id ?? 'baru' }}">
          @if ($isNew) <details @if($businesses->isEmpty() || ($bag->any() && old('_biz') === 'baru')) open @endif>
            <summary class="cursor-pointer font-heading text-lg font-extrabold">{{ $businesses->isEmpty() ? 'Lengkapi profil usaha' : 'Tambah usaha lain' }}</summary>
          @else <h2 id="h-biz-{{ $b->id }}" class="text-lg font-extrabold">{{ $b->nama_usaha }}</h2> @endif
          <form method="POST" action="{{ route('profile.business', $isNew ? [] : ['business' => $b->id]) }}" enctype="multipart/form-data" class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-4">
            @csrf @method('PATCH')
            <input type="hidden" name="_biz" value="{{ $b->id ?? 'baru' }}">
            @php $o = fn ($k) => $mine && old('_biz') == ($b->id ?? 'baru') ? old($k, $b->$k) : $b->$k; @endphp
            <div><label class="{{ $lb }}">Nama usaha</label><input name="nama_usaha" value="{{ $o('nama_usaha') }}" required class="{{ $in }}"></div>
            <div><label class="{{ $lb }}">Kategori</label>
              <select name="category_id" required class="{{ $in }}">
                <option value="">Pilih kategori</option>
                @foreach ($categories as $c) <option value="{{ $c->id }}" @selected($o('category_id') == $c->id)>{{ $c->nama }}</option> @endforeach
              </select></div>
            <div class="sm:col-span-2"><label class="{{ $lb }}">Alamat lengkap</label><input name="alamat" value="{{ $o('alamat') }}" required class="{{ $in }}"></div>
            <div class="sm:col-span-2">
              <div class="flex items-center justify-between mb-1.5">
                <span class="text-sm font-bold">Lokasi toko di peta</span>
                <button type="button" class="js-locate text-sm font-bold text-samben-tealDark hover:underline">Gunakan lokasiku</button>
              </div>
              <div class="js-map relative z-0 isolate h-64 rounded-xl border border-gray-200 overflow-hidden" data-lat="{{ $o('latitude') }}" data-lng="{{ $o('longitude') }}" role="application" aria-label="Peta untuk memilih lokasi toko"></div>
              <p class="mt-1 text-xs text-samben-green/65">Klik peta atau geser pin ke lokasi tokomu. Titik ini dipakai untuk menghitung jarak pelamar.</p>
            </div>
            <div><label class="{{ $lb }}">Latitude</label><input name="latitude" value="{{ $o('latitude') }}" required inputmode="decimal" placeholder="-7.9525" class="{{ $in }}"></div>
            <div><label class="{{ $lb }}">Longitude</label><input name="longitude" value="{{ $o('longitude') }}" required inputmode="decimal" placeholder="112.6128" class="{{ $in }}"></div>
            <div class="sm:col-span-2">
              <label class="{{ $lb }}">Foto toko <span class="font-medium text-samben-green/60">(opsional, JPG/PNG/WebP, maks. 2 MB)</span></label>
              @if ($b->foto_toko) <img src="{{ asset('storage/'.$b->foto_toko) }}" alt="Foto {{ $b->nama_usaha }}" class="mb-3 h-32 w-auto rounded-xl border border-gray-200 object-cover"> @endif
              <input type="file" name="foto_toko" accept="image/jpeg,image/png,image/webp" class="block w-full text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-samben-tealBg file:px-4 file:py-2 file:font-bold file:text-samben-tealDark">
            </div>
            <div class="sm:col-span-2"><label class="{{ $lb }}">Pesan undangan wawancara</label>
              <textarea name="template_wawancara" rows="3" class="{{ $in }}">{{ $o('template_wawancara') }}</textarea>
              <p class="mt-1 text-xs text-samben-green/65">Sapaan, nama, posisi, dan toko ditambahkan otomatis oleh Samben. Tulis lanjutannya di sini.</p></div>
            <div class="sm:col-span-2"><label class="{{ $lb }}">Pesan jika lamaran ditolak</label>
              <textarea name="template_ditolak" rows="3" class="{{ $in }}">{{ $o('template_ditolak') }}</textarea></div>
            @if ($bag->any() && old('_biz') == ($b->id ?? 'baru'))
              <ul class="sm:col-span-2 text-sm text-red-700 list-disc pl-5">@foreach ($bag->all() as $m)<li>{{ $m }}</li>@endforeach</ul>
            @endif
            <div class="sm:col-span-2"><button class="{{ $btn }}">{{ $isNew ? 'Simpan usaha' : 'Simpan perubahan' }}</button></div>
          </form>
          @if ($isNew) </details> @endif
        </section>
      @endforeach
    @else
      {{-- PENGALAMAN KERJA --}}
      <section class="{{ $card }}" aria-labelledby="h-kerja">
        <h2 id="h-kerja" class="text-lg font-extrabold">Pengalaman kerja</h2>
        <p class="text-sm text-samben-green/65 mt-1">CV sederhana: tulis apa saja yang pernah kamu kerjakan. Pengalaman dari usaha di Samben tercatat otomatis.</p>
        <ul class="mt-5 divide-y divide-gray-100">
          @forelse ($histories as $h)
            <li class="py-3 flex items-start justify-between gap-3">
              <div>
                <p class="font-bold">{{ $h->posisi }} <span class="font-medium text-samben-green/70">di {{ $h->nama_tempat }}</span></p>
                <p class="text-sm text-samben-green/65">
                  {{ $h->lama_tahun !== null ? $h->lama_tahun.' tahun' : 'Lama kerja belum diisi' }}
                  @if ($h->business_id) <span class="ml-2 rounded-full bg-samben-tealBg px-2 py-0.5 text-xs font-bold text-samben-tealDark">Dicatat oleh usaha</span> @endif
                </p>
              </div>
              @unless ($h->business_id)
                <form method="POST" action="{{ route('profile.history.destroy', $h) }}" onsubmit="return confirm('Hapus pengalaman ini?')">@csrf @method('DELETE')
                  <button class="text-sm font-bold text-red-700 hover:underline" aria-label="Hapus pengalaman {{ $h->posisi }}">Hapus</button></form>
              @endunless
            </li>
          @empty
            <li class="py-3 text-sm text-samben-green/70">Belum ada pengalaman. Tambahkan satu, misalnya pernah jaga fotokopian atau jadi pengasuh anak.</li>
          @endforelse
        </ul>
        <form method="POST" action="{{ route('profile.history.store') }}" class="mt-4 grid grid-cols-1 sm:grid-cols-6 gap-3 items-end">
          @csrf
          <div class="sm:col-span-2"><label for="posisi" class="{{ $lb }}">Posisi</label><input id="posisi" name="posisi" value="{{ old('posisi') }}" required class="{{ $in }}"></div>
          <div class="sm:col-span-2"><label for="nama_tempat" class="{{ $lb }}">Tempat</label><input id="nama_tempat" name="nama_tempat" value="{{ old('nama_tempat') }}" required class="{{ $in }}"></div>
          <div><label for="lama_tahun" class="{{ $lb }}">Lama (tahun)</label><input id="lama_tahun" name="lama_tahun" type="number" min="0" max="60" value="{{ old('lama_tahun') }}" class="{{ $in }}"></div>
          <button class="{{ $btn }}">Tambah</button>
          @if ($errors->history->any()) <p class="sm:col-span-6 text-sm text-red-700">{{ $errors->history->first() }}</p> @endif
        </form>
      </section>
    @endif

    {{-- KEAMANAN --}}
    <section class="{{ $card }}" aria-labelledby="h-aman">
      <h2 id="h-aman" class="text-lg font-extrabold">Ganti kata sandi</h2>
      <form method="POST" action="{{ route('profile.password') }}" class="mt-5 grid grid-cols-1 sm:grid-cols-3 gap-4">
        @csrf @method('PUT')
        <div><label for="current_password" class="{{ $lb }}">Kata sandi saat ini</label><input id="current_password" name="current_password" type="password" autocomplete="current-password" required class="{{ $in }}"></div>
        <div><label for="password" class="{{ $lb }}">Kata sandi baru</label><input id="password" name="password" type="password" autocomplete="new-password" required class="{{ $in }}"></div>
        <div><label for="password_confirmation" class="{{ $lb }}">Ulangi kata sandi baru</label><input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required class="{{ $in }}"></div>
        @if ($errors->updatePassword->any()) <p class="sm:col-span-3 text-sm text-red-700">{{ $errors->updatePassword->first() }}</p> @endif
        <div class="sm:col-span-3"><button class="{{ $btn }}">Ganti kata sandi</button></div>
      </form>
    </section>

    {{-- HAPUS AKUN --}}
    <section class="{{ $card }} border-red-100">
      <details @if($errors->userDeletion->any()) open @endif>
        <summary class="cursor-pointer font-heading text-lg font-extrabold text-red-800">Hapus akun</summary>
        <p class="mt-2 text-sm text-samben-green/70">Semua data profil{{ $pemilik ? ', usaha, dan lowongan' : ', pengalaman, dan lamaran' }} ikut terhapus dan tidak bisa dikembalikan.</p>
        <form method="POST" action="{{ route('profile.destroy') }}" class="mt-4 flex flex-col sm:flex-row gap-3 sm:items-end" onsubmit="return confirm('Yakin hapus akun?')">
          @csrf @method('DELETE')
          <div class="flex-1"><label for="del_password" class="{{ $lb }}">Masukkan kata sandi untuk konfirmasi</label>
            <input id="del_password" name="password" type="password" required class="{{ $in }}">
            @if ($errors->userDeletion->any()) <p class="mt-1 text-sm text-red-700">{{ $errors->userDeletion->first() }}</p> @endif</div>
          <button class="px-5 py-2.5 rounded-xl text-sm font-bold text-white bg-red-700 hover:bg-red-800">Hapus akun saya</button>
        </form>
      </details>
    </section>
  </div>
</div>
@if ($pemilik)
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>
<script>
document.querySelectorAll('.js-map').forEach(function (el) {
  var form = el.closest('form'), latI = form.querySelector('[name=latitude]'), lngI = form.querySelector('[name=longitude]');
  var lat = parseFloat(el.dataset.lat), lng = parseFloat(el.dataset.lng), has = !isNaN(lat) && !isNaN(lng), marker = null;
  var map = L.map(el).setView(has ? [lat, lng] : [-7.9666, 112.6326], has ? 16 : 13);
  L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {maxZoom: 19, attribution: '&copy; OpenStreetMap'}).addTo(map);
  function fill(a, b) { latI.value = a.toFixed(7); lngI.value = b.toFixed(7); }
  function place(a, b, pan) {
    if (!marker) {
      marker = L.marker([a, b], {draggable: true}).addTo(map);
      marker.on('dragend', function () { var p = marker.getLatLng(); fill(p.lat, p.lng); });
    } else { marker.setLatLng([a, b]); }
    if (pan) map.setView([a, b], 16);
  }
  if (has) place(lat, lng, false);
  map.on('click', function (e) { place(e.latlng.lat, e.latlng.lng, false); fill(e.latlng.lat, e.latlng.lng); });
  [latI, lngI].forEach(function (i) { i.addEventListener('change', function () {
    var a = parseFloat(latI.value), b = parseFloat(lngI.value); if (!isNaN(a) && !isNaN(b)) place(a, b, true);
  }); });
  form.querySelector('.js-locate').addEventListener('click', function () {
    if (!navigator.geolocation) { alert('Browser ini tidak mendukung lokasi.'); return; }
    navigator.geolocation.getCurrentPosition(function (p) {
      place(p.coords.latitude, p.coords.longitude, true); fill(p.coords.latitude, p.coords.longitude);
    }, function () { alert('Lokasi tidak bisa diakses. Klik peta untuk memilih manual.'); });
  });
  var d = el.closest('details');
  if (d) d.addEventListener('toggle', function () { setTimeout(function () { map.invalidateSize(); }, 50); });
});
</script>
@endif
@endsection
