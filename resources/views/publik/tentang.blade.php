@extends('layouts.app')
@section('title', 'Tentang Kami')
@section('content')
@php($tentang = $konten->get('tentang_kami') ?? null)
@if (! $tentang)
    <div class="card empty">Informasi belum tersedia.</div>
@else
    <section class="card">
        @if ($tentang->gambar)<img class="cover" src="{{ asset('storage/'.$tentang->gambar) }}" alt="Foto Lara's Melon Hidroponik">@endif
        <h1>{{ $tentang->judul }}</h1>
        {!! nl2br(e($tentang->isi)) !!}
    </section>
    <section class="card">
        <h2>{{ $konten->get('visi')->judul ?? 'Visi' }}</h2>
        <p>{{ $konten->get('visi')->isi ?? '-' }}</p>
        <h2>{{ $konten->get('misi')->judul ?? 'Misi' }}</h2>
        <ol>
            @foreach (preg_split('/\r\n|\n/', $konten->get('misi')->isi ?? '') as $misi)
                @if (trim($misi) !== '')<li>{{ $misi }}</li>@endif
            @endforeach
        </ol>
    </section>
    <a class="btn btn-block" href="{{ route('publik.hubungi') }}">Hubungi Pemilik</a>
@endif
@endsection
