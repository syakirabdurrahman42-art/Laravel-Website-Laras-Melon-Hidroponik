@extends('layouts.base')

@section('title', 'Masuk')
@section('body', 'halaman-auth')

@section('isi')
<div class="auth-layout">
    <aside class="auth-visual">
        <div class="auth-brand">
            <span class="brand-ikon">{!! icon('leaf', 20) !!}</span>
            <div>
                <p class="brand-nama">Lara’s Melon</p>
                <p class="brand-slogan">Hidroponik yang tumbuh bersama</p>
            </div>
        </div>
        <div class="auth-visual-teks">
            <h2>Kebun yang terawat, panen yang terbaik.</h2>
            <p>Pantau nutrisi, jadwal, dan hasil panen rumah tanam melon hidroponik dalam satu tempat.</p>
        </div>
    </aside>
    <section class="auth-panel">
        <main class="auth-form">
            <h2 class="judul-halaman">Selamat datang kembali.</h2>
            @include('partials.pesan')
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="field">
                    <label for="email">Alamat email <span class="wajib">*</span></label>
                    <div class="input-wrap">
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                        <span class="input-ikon">{!! icon('mail', 18) !!}</span>
                    </div>
                </div>
                <div class="field">
                    <label for="password">Kata sandi <span class="wajib">*</span></label>
                    <div class="input-wrap">
                        <input type="password" id="password" name="password" required>
                        <button type="button" class="input-ikon tombol-ikon" data-toggle-password="password" aria-label="Tampilkan kata sandi">
                            <span class="ikon-tampil">{!! icon('eye', 18) !!}</span>
                            <span class="ikon-sembunyi" hidden>{!! icon('eye-off', 18) !!}</span>
                        </button>
                    </div>
                </div>
                <div class="baris-opsi">
                    <label class="cek"><input type="checkbox" name="ingat" value="1"> <span>Ingat saya</span></label>
                </div>
                <button type="submit" class="btn btn-primary">{!! icon('arrow-right', 18) !!} Masuk</button>
            </form>
            <p class="teks-tengah teks-redup">Belum punya akun? <a href="{{ route('register') }}" class="tautan">Daftar sekarang</a></p>
        </main>
    </section>
</div>
@endsection
