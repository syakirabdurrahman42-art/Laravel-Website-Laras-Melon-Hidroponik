@extends('layouts.app')

@section('title', 'Budidaya')

@section('content')
<div class="kepala-halaman">
    <h2>Budidaya</h2>
    <a href="{{ route('budidaya.create') }}" class="tombol tombol-primer">{!! icon('plus', 16) !!} Tambah rumah tanam</a>
</div>

<section class="kartu tabel-kartu">
    <div class="tabel-wrap">
        <table class="tabel">
            <thead><tr><th>Kode</th><th>Nama</th><th>Varietas</th><th>Tanggal tanam</th><th>Tanaman</th><th>Status</th><th class="aksi">Aksi</th></tr></thead>
            <tbody>
            @forelse ($data as $item)
                <tr>
                    <td><strong>{{ $item->kode }}</strong></td>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $item->varietas }}</td>
                    <td>{{ $item->tanggal_tanam->format('d/m/Y') }}</td>
                    <td>{{ angka($item->jumlah_tanaman, 0) }}</td>
                    <td>{{ ucfirst($item->status) }}</td>
                    @include('partials.aksi', ['rute' => 'budidaya', 'tanya' => 'Hapus rumah tanam ini? Data panen dan nutrisinya ikut terhapus.'])
                </tr>
            @empty
                <tr><td colspan="7">Belum ada rumah tanam.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @include('partials.halaman')
</section>
@endsection
