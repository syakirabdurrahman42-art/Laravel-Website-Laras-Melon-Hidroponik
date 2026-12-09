@extends('layouts.app')

@section('title', 'Panen')

@section('content')
<div class="kepala-halaman">
    <h2>Panen</h2>
    <a href="{{ route('panen.create') }}" class="tombol tombol-primer">{!! icon('plus', 16) !!} Catat panen</a>
</div>

<section class="kartu tabel-kartu">
    <div class="tabel-wrap">
        <table class="tabel">
            <thead><tr><th>Tanggal</th><th>Rumah tanam</th><th>Berat</th><th>Catatan</th><th class="aksi">Aksi</th></tr></thead>
            <tbody>
            @forelse ($data as $item)
                <tr>
                    <td>{{ $item->tanggal->format('d/m/Y') }}</td>
                    <td>{{ $item->rumahTanam->kode }}</td>
                    <td>{{ angka($item->berat_kg, 2) }} kg</td>
                    <td>{{ $item->catatan ?? '-' }}</td>
                    @include('partials.aksi', ['rute' => 'panen'])
                </tr>
            @empty
                <tr><td colspan="5">Belum ada data panen.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @include('partials.halaman')
</section>
@endsection
