@extends('layouts.base')

@section('isi')
<main class="halaman">
    <h1>Halo, {{ auth()->user()->name }}</h1>
    <p>Akun kamu terdaftar sebagai pengunjung. Halaman katalog publik belum dibuat.</p>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="tombol tombol-garis">Keluar</button>
    </form>
</main>
@endsection
