@extends('layouts.app')
@section('title', 'Beranda')
@section('content')
<section class="hero">
    @if ($konten->get('beranda')?->gambar ?? false)
        <img src="{{ asset('storage/'.$konten->get('beranda')->gambar) }}" alt="Greenhouse Lara's Melon Hidroponik">
    @endif
    <span class="eyebrow">MELON HIDROPONIK BANYUMAS</span>
    <h1>{{ $konten->get('beranda')->judul ?? "Lara's Melon Hidroponik" }}</h1>
    <p>{{ $konten->get('beranda')->isi ?? '' }}</p>
</section>

<div class="grid-2">
    <a class="card tile" href="{{ route('publik.tentang') }}">
        <span class="tile-icon" aria-hidden="true">🌱</span>
        <strong>Tentang Kami</strong>
        <small class="muted">Profil, visi, dan misi</small>
    </a>
    <a class="card tile" href="{{ route('publik.hubungi') }}">
        <span class="tile-icon" aria-hidden="true">✉️</span>
        <strong>Hubungi Pemilik</strong>
        <small class="muted">Penelitian, PKL, kunjungan</small>
    </a>
</div>

<section class="card">
    <h2>Visi</h2>
    <p>{{ $konten->get('visi')->isi ?? '-' }}</p>
    <a class="link" href="{{ route('publik.tentang') }}">Selengkapnya di Tentang Kami ›</a>
</section>

<section class="card">
    <h2>Lokasi</h2>
    <p>📍 {{ $konten->get('kontak')->isi ?? '-' }}</p>
</section>
@endsection
