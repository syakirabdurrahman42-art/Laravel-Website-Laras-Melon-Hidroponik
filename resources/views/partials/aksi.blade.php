<td class="aksi">
    <a href="{{ route($rute . '.edit', $item) }}" class="tombol-mini" title="Edit" aria-label="Edit">{!! icon('pencil', 16) !!}</a>
    <form method="POST" action="{{ route($rute . '.destroy', $item) }}" data-konfirmasi="{{ $tanya ?? 'Hapus data ini?' }}">
        @csrf
        @method('DELETE')
        <button type="submit" class="tombol-mini bahaya" title="Hapus" aria-label="Hapus">{!! icon('trash', 16) !!}</button>
    </form>
</td>
