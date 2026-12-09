@extends('layouts.app')

@section('title', 'Kelola produk')

@section('content')
<div class="kepala-halaman">
    <h2>Kelola produk</h2>
    <a href="{{ route('produk.create') }}" class="tombol tombol-primer">{!! icon('plus', 16) !!} Tambah produk</a>
</div>

<form method="GET" action="{{ route('produk.index') }}" class="toolbar">
    <input type="search" name="q" class="kontrol" value="{{ $q }}" placeholder="Cari produk">
    <button type="submit" class="tombol tombol-garis">Cari</button>
</form>

<section class="kartu tabel-kartu">
    <div class="tabel-wrap">
        <table class="tabel">
            <thead><tr><th>Produk</th><th>Harga</th><th>Stok</th><th class="aksi">Aksi</th></tr></thead>
            <tbody>
            @forelse ($data as $item)
                <tr>
                    <td>
                        <div class="sel-produk">
                            @if ($item->gambar)
                                <img src="{{ asset($item->gambar) }}" alt="" class="thumb">
                            @else
                                <span class="thumb thumb-kosong">{!! icon('image', 20) !!}</span>
                            @endif
                            <strong>{{ $item->nama }}</strong>
                        </div>
                    </td>
                    <td>{{ rupiah($item->harga) }} / {{ $item->satuan }}</td>
                    <td>
                        {{ $item->stok }}
                        <span class="lencana {{ $item->stok <= 0 ? 'lencana-merah' : ($item->stok <= 5 ? 'lencana-kuning' : 'lencana-hijau') }}">{{ $item->stok <= 0 ? 'Habis' : ($item->stok <= 5 ? 'Terbatas' : 'Tersedia') }}</span>
                    </td>
                    @include('partials.aksi', ['rute' => 'produk'])
                </tr>
            @empty
                <tr><td colspan="4">Produk belum ada.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @include('partials.halaman')
</section>
@endsection
