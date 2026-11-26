@extends('layouts.auth')

@section('title', 'Lupa Kata Sandi')

@section('content')
    @php
        $pesan = "Halo Admin SAMBEN, saya lupa kata sandi.\nNama: [isi nama]\nNomor WhatsApp terdaftar: [isi nomor]";
        $waUrl = 'https://wa.me/'.config('samben.admin_wa').'?text='.rawurlencode($pesan);
    @endphp

    <h1 class="auth__title">Lupa Kata Sandi?</h1>
    <p class="auth__subtitle">Kami bantu pulihkan akun Anda.</p>

    <p class="auth__text">
        Demi keamanan akun, pengaturan ulang kata sandi dibantu admin SAMBEN melalui WhatsApp.
        Siapkan nama dan nomor WhatsApp yang Anda daftarkan.
    </p>

    <a class="btn btn--primary" href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer">
        Hubungi Admin via WhatsApp
    </a>

    <a class="link auth__back" href="{{ route('login') }}">Kembali ke halaman masuk</a>
@endsection