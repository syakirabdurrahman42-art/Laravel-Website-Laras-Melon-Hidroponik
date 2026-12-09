@extends('layouts.app')
@section('title', 'Hubungi Pemilik')
@section('content')
<section class="card">
    <h1>Hubungi Pemilik</h1>
    <p class="muted">Untuk permohonan penelitian, PKL, kunjungan, pembelian, atau keperluan lain. Pesan akan dibaca langsung oleh pemilik.</p>
    <form method="POST" action="{{ route('publik.hubungi.store') }}">
        @csrf
        <label>Nama Lengkap*<input name="nama" value="{{ old('nama') }}" maxlength="120" required></label>
        <label>Asal Instansi / Kampus<input name="instansi" value="{{ old('instansi') }}" maxlength="150" placeholder="Opsional"></label>
        <label>Email atau No. WhatsApp*<input name="kontak" value="{{ old('kontak') }}" maxlength="120" required></label>
        <label>Keperluan*
            <select name="keperluan" required>
                <option value="">Pilih keperluan</option>
                @foreach ($keperluan as $k)<option value="{{ $k }}" @selected(old('keperluan') === $k)>{{ $k }}</option>@endforeach
            </select>
        </label>
        <label>Isi Pesan*<textarea name="isi" rows="5" minlength="10" maxlength="2000" required>{{ old('isi') }}</textarea></label>
        <button class="btn btn-block">Kirim Pesan</button>
    </form>
</section>
<section class="card">
    <h2>Alamat</h2>
    <p>📍 {{ $konten->get('kontak')->isi ?? '-' }}</p>
</section>
@endsection
