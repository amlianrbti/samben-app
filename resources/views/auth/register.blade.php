@extends('layouts.auth')

@section('title', 'Daftar')

@section('content')
    <h1 class="auth__title">Daftar Akun SAMBEN</h1>
    <p class="auth__subtitle">Mulai temukan peluang dan tumbuh bersama.</p>

    <form method="POST" action="{{ url('/daftar') }}" data-auth-form>
        @csrf

        @php $role = old('role', in_array(request('role'), ['pencari', 'pemilik']) ? request('role') : 'pemilik'); @endphp
        <fieldset class="roles">
            <legend>Pilih peran Anda</legend>
            <div class="roles__grid">
                <label class="role">
                    <input class="role__input" type="radio" name="role" value="pemilik" {{ $role === 'pemilik' ? 'checked' : '' }}>
                    <span class="role__card">
                        <span class="role__title">PEMILIK USAHA</span>
                        <span class="role__desc">Cari dan rekrut karyawan untuk UMKM Anda</span>
                        <span class="role__check" aria-hidden="true">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                        </span>
                    </span>
                </label>

                <label class="role">
                    <input class="role__input" type="radio" name="role" value="pencari" {{ $role === 'pencari' ? 'checked' : '' }}>
                    <span class="role__card">
                        <span class="role__title">PENCARI KERJA</span>
                        <span class="role__desc">Temukan dan lamar lowongan kerja UMKM</span>
                        <span class="role__check" aria-hidden="true">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                        </span>
                    </span>
                </label>
            </div>
            @error('role')
                <p class="field__error" role="alert"><span>{{ $message }}</span></p>
            @enderror
        </fieldset>

        <x-auth.field name="nama" label="Nama Lengkap"
            placeholder="Masukkan nama lengkap" autocomplete="nama" />

        <x-auth.field name="no_wa" label="Nomor WhatsApp" type="tel"
            placeholder="Contoh: 0812 3456 7890" autocomplete="tel" inputmode="numeric"
            hint="Pastikan nomor aktif di WhatsApp. Nomor Anda tidak ditampilkan ke publik." />

        <x-auth.field name="password" label="Kata Sandi" type="password"
            placeholder="Buat kata sandi" autocomplete="new-password"
            hint="Minimal 6 karakter." />

        <x-auth.field name="password_confirmation" label="Masukkan Kembali Kata Sandi" type="password"
            placeholder="Masukkan kembali kata sandi sebelumnya" autocomplete="new-password" />

        <x-auth.button label="Daftar" />

        {{-- TODO: tautkan ke halaman Syarat dan Kebijakan Privasi bila sudah ada --}}
        <p class="auth__legal">Dengan mendaftar, Anda menyetujui Syarat dan Kebijakan Privasi SAMBEN.</p>
    </form>

    <p class="auth__switch">
        Sudah punya akun? <a class="link" href="{{ route('login') }}">Masuk di sini</a>
    </p>
@endsection