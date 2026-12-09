@extends('layouts.panel')

@section('title', 'Manajemen Akun')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">Daftar Akun Pengguna</h1>
    <a href="{{ route('admin.akun.create') }}" class="btn btn-primary btn-sm">Tambah Akun</a>
</div>

<form method="GET" action="{{ route('admin.akun.index') }}" class="row g-2 mb-3">
    <div class="col-md-4">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control"
               placeholder="Cari nama atau username...">
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-outline-secondary">Cari</button>
        @if(request()->filled('q'))
            <a href="{{ route('admin.akun.index') }}" class="btn btn-outline-danger">Reset</a>
        @endif
    </div>
</form>

<div class="table-responsive">
    <table class="table table-bordered table-striped align-middle">
        <thead>
            <tr>
                <th>#</th>
                <th>Nama</th>
                <th>Username</th>
                <th>Email</th>
                <th>Role</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($akun as $userItem)
                <tr>
                    <td>{{ $akun->firstItem() ? $akun->firstItem() + $loop->index : $loop->iteration }}</td>
                    <td>{{ $userItem->name }}</td>
                    <td>{{ $userItem->username }}</td>
                    <td>{{ $userItem->email ?? '-' }}</td>
                    <td>{{ $userItem->role }}</td>
                    <td>{{ $userItem->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                    <td>
                        <a href="{{ route('admin.akun.edit', $userItem) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('admin.akun.destroy', $userItem) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Yakin ingin menghapus akun ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Belum ada data akun.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if(method_exists($akun, 'links'))
    <div class="mt-3">
        {{ $akun->links() }}
    </div>
@endif
@endsection