@extends('layouts.panel')

@section('title', 'Tambah Akun')

@section('content')
<h1 class="h4 mb-3">Tambah Akun Pengguna</h1>

<form action="{{ route('admin.akun.store') }}" method="POST">
    @include('admin.akun._form', ['submitLabel' => 'Simpan Akun'])
</form>
@endsection