@if ($data->hasPages())
    <nav class="paginasi">
        @if ($data->previousPageUrl())
            <a class="tombol tombol-garis" href="{{ $data->previousPageUrl() }}">Sebelumnya</a>
        @endif
        <span class="paginasi-info">Halaman {{ $data->currentPage() }} dari {{ $data->lastPage() }}</span>
        @if ($data->nextPageUrl())
            <a class="tombol tombol-garis" href="{{ $data->nextPageUrl() }}">Berikutnya</a>
        @endif
    </nav>
@endif
