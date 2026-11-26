@extends('layouts.auth')

@section('title', 'Terlalu Banyak Percobaan')

@section('content')
    <h1 class="auth__title">Terlalu banyak percobaan</h1>
    <p class="auth__text">Silakan tunggu sebentar, lalu coba lagi.</p>
    <a class="btn btn--primary" href="{{ url()->previous() }}">Kembali</a>
@endsection