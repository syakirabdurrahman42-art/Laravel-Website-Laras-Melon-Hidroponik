@extends('layouts.base')

@section('body', 'halaman-dashboard')

@section('isi')
@php
    $menu = [
        ['Beranda', 'home', 'dashboard', 'dashboard'],
        ['Monitoring', 'activity', 'monitoring.index', 'monitoring.*'],
        ['Produk', 'package', 'produk.index', 'produk.*'],
        ['Budidaya', 'sprout', 'budidaya.index', 'budidaya.*'],
        ['Panen', 'basket', 'panen.index', 'panen.*'],
        ['Laporan', 'wallet', 'laporan.index', 'laporan.*'],
    ];
    $user = auth()->user();
@endphp
<div class="shell">
    <aside class="sidebar" aria-label="Menu samping">
        <a href="{{ route('dashboard') }}" class="sidebar-brand">
            <span class="brand-ikon">{!! icon('leaf', 20) !!}</span>
            <span>
                <span class="brand-nama">Lara’s Melon</span>
                <span class="brand-slogan">Hidroponik yang tumbuh bersama</span>
            </span>
        </a>
        <nav class="sidebar-nav">
            @foreach ($menu as [$label, $ikon, $rute, $pola])
                <a href="{{ route($rute) }}" class="sidebar-link {{ request()->routeIs($pola) ? 'aktif' : '' }}">
                    {!! icon($ikon, 18) !!} <span>{{ $label }}</span>
                </a>
            @endforeach
        </nav>
    </aside>

    <div class="konten">
        <header class="topbar-web">
            <div>
                <h1 class="judul-topbar">@yield('title')</h1>
                <p class="subjudul-topbar">{{ ucfirst($user->role) }}</p>
            </div>
            <details class="menu-avatar">
                <summary class="akun" aria-label="Menu akun">
                    <span class="avatar">{{ inisial($user->name) }}</span>
                    <span class="akun-nama">{{ $user->name }}<small>{{ ucfirst($user->role) }}</small></span>
                </summary>
                <div class="menu-avatar-isi">
                    <strong>{{ $user->name }}</strong>
                    <span>{{ $user->email }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="tombol tombol-garis">{!! icon('log-out', 16) !!} Keluar</button>
                    </form>
                </div>
            </details>
        </header>

        <main class="halaman">
            @include('partials.pesan')
            @yield('content')
        </main>
    </div>
</div>

<nav class="nav-bawah" aria-label="Navigasi utama">
    @foreach ($menu as [$label, $ikon, $rute, $pola])
        <a href="{{ route($rute) }}" class="nav-item {{ request()->routeIs($pola) ? 'aktif' : '' }}">
            <span class="nav-ikon">{!! icon($ikon, 20) !!}</span>
            <span>{{ $label }}</span>
        </a>
    @endforeach
</nav>
@endsection
