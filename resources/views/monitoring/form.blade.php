@extends('layouts.app')

@section('title', 'Catatan nutrisi')

@section('content')
<a href="{{ route('monitoring.index') }}" class="tautan-balik">{!! icon('arrow-left', 16) !!} Kembali ke daftar</a>

<section class="kartu form-kartu">
    <form method="POST" action="{{ $item->exists ? route('monitoring.update', $item) : route('monitoring.store') }}">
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
                <label for="dicatat_at">Tanggal & jam</label>
                <input type="datetime-local" id="dicatat_at" name="dicatat_at" class="kontrol" value="{{ old('dicatat_at', ($item->dicatat_at ?? now())->format('Y-m-d\TH:i')) }}"  required>
            </div>
            <div class="field">
                <label for="ph">pH</label>
                <input type="number" id="ph" name="ph" class="kontrol" value="{{ old('ph', $item->ph) }}" step="0.1" min="0" max="14" required>
            </div>
            <div class="field">
                <label for="ppm">PPM</label>
                <input type="number" id="ppm" name="ppm" class="kontrol" value="{{ old('ppm', $item->ppm) }}" min="0" max="5000" required>
            </div>
            <div class="field">
                <label for="suhu">Suhu (°C)</label>
                <input type="number" id="suhu" name="suhu" class="kontrol" value="{{ old('suhu', $item->suhu) }}" step="0.1" min="0" max="60" required>
            </div>
        </div>
        <div class="form-aksi">
            <a href="{{ route('monitoring.index') }}" class="tombol tombol-garis">Batal</a>
            <button type="submit" class="tombol tombol-primer">Simpan</button>
        </div>
    </form>
</section>
@endsection
