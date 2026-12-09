@extends('layouts.app')

@section('title', 'Monitoring nutrisi')

@section('content')
<div class="kepala-halaman">
    <h2>Monitoring nutrisi</h2>
    <a href="{{ route('monitoring.create') }}" class="tombol tombol-primer">{!! icon('plus', 16) !!} Catat nutrisi</a>
</div>

<section class="kartu tabel-kartu">
    <div class="tabel-wrap">
        <table class="tabel">
            <thead><tr><th>Waktu</th><th>Rumah tanam</th><th>pH</th><th>PPM</th><th>Suhu</th><th>Status</th><th class="aksi">Aksi</th></tr></thead>
            <tbody>
            @forelse ($data as $item)
                <tr>
                    <td>{{ $item->dicatat_at->format('d/m/Y H.i') }}</td>
                    <td>{{ $item->rumahTanam->kode }}</td>
                    <td>{{ angka($item->ph) }}</td>
                    <td>{{ angka($item->ppm, 0) }}</td>
                    <td>{{ angka($item->suhu) }}°C</td>
                    <td>
                        <span class="lencana {{ $item->masalah() ? 'lencana-kuning' : 'lencana-hijau' }}">{{ $item->masalah() ? 'Perlu cek' : 'Normal' }}</span>
                        <span class="catatan-status">{{ implode(', ', $item->masalah()) }}</span>
                    </td>
                    @include('partials.aksi', ['rute' => 'monitoring'])
                </tr>
            @empty
                <tr><td colspan="7">Belum ada catatan nutrisi.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @include('partials.halaman')
</section>
@endsection
