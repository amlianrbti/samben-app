@extends('layouts.auth')

@section('title', 'Masuk')

@section('content')
    <h1 class="auth__title">Masuk ke SAMBEN</h1>
    <p class="auth__subtitle">Selamat datang kembali.</p>

    @if (session('status'))
        <div class="alert alert--success" role="status">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert--error" role="alert">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ url('/masuk') }}" data-auth-form>
        @csrf

        <x-auth.field name="no_wa" label="Nomor WhatsApp" type="tel"
            placeholder="Masukkan nomor WhatsApp" autocomplete="tel" inputmode="numeric"
            :autofocus="true" :invalid="$errors->any()" :show-error="false" />

        <x-auth.field name="password" label="Kata Sandi" type="password"
            placeholder="Masukkan kata sandi" autocomplete="current-password"
            :invalid="$errors->any()" :show-error="false" />

        <div class="field__aside">
            <a class="link" href="{{ route('password.help') }}">Lupa kata sandi?</a>
        </div>

        <x-auth.button label="Masuk" />
    </form>

    <p class="auth__switch">
        Belum punya akun? <a class="link" href="{{ route('register') }}">Daftar sekarang</a>
    </p>

@endsection