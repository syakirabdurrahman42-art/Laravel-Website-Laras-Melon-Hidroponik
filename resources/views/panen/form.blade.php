@extends('layouts.app')

@section('title', 'Data panen')

@section('content')
<a href="{{ route('panen.index') }}" class="tautan-balik">{!! icon('arrow-left', 16) !!} Kembali ke daftar</a>

<section class="kartu form-kartu">
    <form method="POST" action="{{ $item->exists ? route('panen.update', $item) : route('panen.store') }}">
        @csrf
        @if ($item->exists)
            @method('PUT')
        @endif
        <div class="form-grid">
            <div class="field">
                <label for="rumah_tanam_id">Rumah tanam</label>
                <select id="rumah_tanam_id" name="rumah_tanam_id" class="kontrol" required>
                    @foreach ($rumah as $r)
                        <option value="{{ $r->id }}" @selected(old('rumah_tanam_id', $item->rumah_tanam_id) == $r->id)>{{ $r->kode }} · {{ $r->varietas }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="tanggal">Tanggal panen</label>
                <input type="date" id="tanggal" name="tanggal" class="kontrol" value="{{ old('tanggal', ($item->tanggal ?? now())->format('Y-m-d')) }}"  required>
            </div>
            <div class="field">
                <label for="berat_kg">Berat (kg)</label>
                <input type="number" id="berat_kg" name="berat_kg" class="kontrol" value="{{ old('berat_kg', $item->berat_kg) }}" step="0.01" min="0.01" required>
            </div>
            <div class="field">
                <label for="catatan">Catatan</label>
                <input type="text" id="catatan" name="catatan" class="kontrol" value="{{ old('catatan', $item->catatan) }}" >
            </div>
        </div>
        <div class="form-aksi">
            <a href="{{ route('panen.index') }}" class="tombol tombol-garis">Batal</a>
            <button type="submit" class="tombol tombol-primer">Simpan</button>
        </div>
    </form>
</section>
@endsection
