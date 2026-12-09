@extends('layouts.app')

@section('title', 'Rumah tanam')

@section('content')
<a href="{{ route('budidaya.index') }}" class="tautan-balik">{!! icon('arrow-left', 16) !!} Kembali ke daftar</a>

<section class="kartu form-kartu">
    <form method="POST" action="{{ $item->exists ? route('budidaya.update', $item) : route('budidaya.store') }}">
        @csrf
        @if ($item->exists)
            @method('PUT')
        @endif
        <div class="form-grid">
            <div class="field">
                <label for="kode">Kode (contoh: GH-03)</label>
                <input type="text" id="kode" name="kode" class="kontrol" value="{{ old('kode', $item->kode) }}" maxlength="10" required>
            </div>
            <div class="field">
                <label for="nama">Nama</label>
                <input type="text" id="nama" name="nama" class="kontrol" value="{{ old('nama', $item->nama) }}"  required>
            </div>
            <div class="field">
                <label for="varietas">Varietas</label>
                <input type="text" id="varietas" name="varietas" class="kontrol" value="{{ old('varietas', $item->varietas) }}"  required>
            </div>
            <div class="field">
                <label for="tanggal_tanam">Tanggal tanam</label>
                <input type="date" id="tanggal_tanam" name="tanggal_tanam" class="kontrol" value="{{ old('tanggal_tanam', $item->tanggal_tanam?->format('Y-m-d')) }}"  required>
            </div>
            <div class="field">
                <label for="jumlah_tanaman">Jumlah tanaman</label>
                <input type="number" id="jumlah_tanaman" name="jumlah_tanaman" class="kontrol" value="{{ old('jumlah_tanaman', $item->jumlah_tanaman) }}" min="0" required>
            </div>
            <div class="field">
                <label for="status">Status</label>
                <select id="status" name="status" class="kontrol" required>
                    @foreach (['aktif', 'nonaktif'] as $o)
                        <option value="{{ $o }}" @selected(old('status', $item->status) === $o)>{{ $o }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="form-aksi">
            <a href="{{ route('budidaya.index') }}" class="tombol tombol-garis">Batal</a>
            <button type="submit" class="tombol tombol-primer">Simpan</button>
        </div>
    </form>
</section>
@endsection
