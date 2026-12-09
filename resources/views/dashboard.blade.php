@extends('layouts.app')

@section('title', 'Ringkasan kebun')

@section('content')
@php
    $jam = now()->hour;
    $sapaan = $jam < 11 ? 'pagi' : ($jam < 15 ? 'siang' : ($jam < 18 ? 'sore' : 'malam'));
    $utama = $rumah->first();
@endphp
<div class="grid-dash">
    <section class="banner c-8">
        <div class="banner-atas">
            <p class="banner-tanggal">{{ mb_strtoupper(now()->locale('id')->translatedFormat('l, j F Y')) }}</p>
            {!! icon('sun', 20) !!}
        </div>
        <h2>Selamat {{ $sapaan }}, {{ strtok(auth()->user()->name, ' ') }} 🌿</h2>
        <p>Rawat yang tumbuh, petik yang terbaik.</p>
        @if ($utama)
            <div class="pil-baris">
                <span class="pil">{{ $utama->kode }} · {{ $utama->varietas }}</span>
                <span class="pil">{{ (int) $utama->tanggal_tanam->diffInDays(today()) }} HST</span>
            </div>
        @endif
    </section>

    <section class="kartu c-4 kartu-jadwal">
        <div class="judul-bagian"><h3>Jadwal terdekat</h3></div>
        @if ($jadwal)
            <p class="jadwal-judul">{{ $jadwal->judul }}</p>
            <p class="teks-redup kecil">{{ $jadwal->tanggal->format('d/m/Y') }} · {{ substr($jadwal->jam, 0, 5) }} · {{ $jadwal->petugas }}</p>
        @else
            <p class="teks-redup kecil">Belum ada jadwal kegiatan kebun.</p>
        @endif
    </section>

    <section class="stat-baris">
        <article class="kartu stat">
            <p class="stat-label">{!! icon('sprout', 16) !!} Tanaman aktif</p>
            <p class="stat-nilai">{{ angka($rumah->sum('jumlah_tanaman'), 0) }}</p>
            <p class="stat-ket">Di {{ $rumah->count() }} rumah tanam</p>
        </article>
        <article class="kartu stat">
            <p class="stat-label">{!! icon('basket', 16) !!} Panen bulan ini</p>
            <p class="stat-nilai">{{ angka($panen['total']) }} kg</p>
            <p class="stat-ket">{{ $panen['jumlah'] }} catatan panen</p>
        </article>
        <article class="kartu stat">
            <p class="stat-label">{!! icon('home', 16) !!} Rumah tanam aktif</p>
            <p class="stat-nilai">{{ $rumah->count() }}</p>
            <p class="stat-ket">{{ $rumah->pluck('kode')->join(' & ') ?: '-' }}</p>
        </article>
    </section>

    <section class="kartu c-8">
        <div class="judul-bagian">
            <h3>Kondisi nutrisi</h3>
            <a href="{{ route('monitoring.index') }}" class="tautan-kecil">Monitoring {!! icon('arrow-right', 14) !!}</a>
        </div>
        @if ($nutrisi)
            <div class="nutrisi-atas">
                <p class="teks-redup kecil">Terakhir dicatat {{ $nutrisi->dicatat_at->format('d/m/Y H.i') }}</p>
                <span class="lencana {{ $nutrisi->masalah() ? 'lencana-kuning' : 'lencana-hijau' }}">{{ $nutrisi->masalah() ? 'Perlu cek' : 'Normal' }}</span>
            </div>
            <dl class="nutrisi-grid">
                <div><dt>pH</dt><dd>{{ angka($nutrisi->ph) }}</dd></div>
                <div><dt>PPM</dt><dd>{{ angka($nutrisi->ppm, 0) }}</dd></div>
                <div><dt>Suhu</dt><dd>{{ angka($nutrisi->suhu) }}°C</dd></div>
            </dl>
        @else
            <p class="teks-redup kecil">Belum ada catatan nutrisi.</p>
        @endif
    </section>

    <section class="kartu c-4">
        <div class="judul-bagian"><h3>Akses cepat</h3></div>
        <div class="akses-cepat">
            @foreach ([['Monitoring', 'activity', 'monitoring.index'], ['Budidaya', 'sprout', 'budidaya.index'], ['Panen', 'basket', 'panen.index'], ['Laporan', 'wallet', 'laporan.index']] as [$label, $ikon, $rute])
                <a href="{{ route($rute) }}" class="akses-item"><span class="akses-ikon">{!! icon($ikon, 22) !!}</span><span>{{ $label }}</span></a>
            @endforeach
        </div>
    </section>
</div>
@endsection
