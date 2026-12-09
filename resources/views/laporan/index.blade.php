@extends('layouts.app')

@section('title', 'Laporan panen')

@section('content')
<form method="GET" action="{{ route('laporan.index') }}" class="toolbar">
    <label class="toolbar-field">
        <span>Bulan</span>
        <input type="month" name="bulan" class="kontrol" value="{{ $bulan }}">
    </label>
    <button type="submit" class="tombol tombol-garis">Tampilkan</button>
</form>

<p><strong>Total: {{ angka($data['total'], 2) }} kg</strong> dari {{ $data['jumlah'] }} catatan panen</p>

<section class="kartu tabel-kartu">
    <div class="tabel-wrap">
        <table class="tabel">
            <thead><tr><th>Rumah tanam</th><th>Varietas</th><th>Catatan</th><th>Total berat</th></tr></thead>
            <tbody>
            @forelse ($data['perRumah'] as $r)
                <tr><td>{{ $r['kode'] }}</td><td>{{ $r['varietas'] }}</td><td>{{ $r['jumlah'] }}</td><td>{{ angka($r['total'], 2) }} kg</td></tr>
            @empty
                <tr><td colspan="4">Belum ada panen di bulan ini.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
