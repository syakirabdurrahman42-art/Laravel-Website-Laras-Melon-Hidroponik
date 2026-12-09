@extends('layouts.app')

@section('title', 'Produk')

@section('content')
<a href="{{ route('produk.index') }}" class="tautan-balik">{!! icon('arrow-left', 16) !!} Kembali ke daftar</a>

<section class="kartu form-kartu">
    <form method="POST" action="{{ $item->exists ? route('produk.update', $item) : route('produk.store') }}" enctype="multipart/form-data">
        @csrf
        @if ($item->exists)
            @method('PUT')
        @endif
        <div class="form-grid">
            <div class="field">
                <label for="nama">Nama produk</label>
                <input type="text" id="nama" name="nama" class="kontrol" value="{{ old('nama', $item->nama) }}"  required>
            </div>
            <div class="field penuh">
                <label for="deskripsi">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" class="kontrol" rows="4">{{ old('deskripsi', $item->deskripsi) }}</textarea>
            </div>
            <div class="field">
                <label for="harga">Harga (Rp)</label>
                <input type="number" id="harga" name="harga" class="kontrol" value="{{ old('harga', $item->harga) }}" min="0" required>
            </div>
            <div class="field">
                <label for="satuan">Satuan</label>
                <select id="satuan" name="satuan" class="kontrol" required>
                    @foreach (['kg', 'pack', 'buah', 'paket'] as $o)
                        <option value="{{ $o }}" @selected(old('satuan', $item->satuan) === $o)>{{ $o }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="stok">Stok</label>
                <input type="number" id="stok" name="stok" class="kontrol" value="{{ old('stok', $item->stok) }}" min="0" required>
            </div>
            <div class="field penuh">
                <label for="gambar">Gambar (JPG, PNG, WEBP, maks. 2 MB)</label>
                <input type="file" id="gambar" name="gambar" accept="image/jpeg,image/png,image/webp">
            </div>
        </div>
        <div class="form-aksi">
            <a href="{{ route('produk.index') }}" class="tombol tombol-garis">Batal</a>
            <button type="submit" class="tombol tombol-primer">Simpan</button>
        </div>
    </form>
</section>
@endsection
