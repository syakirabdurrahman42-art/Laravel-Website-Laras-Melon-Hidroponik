@extends('layouts.panel')

@section('title', 'Edit Akun')

@section('content')
<h1 class="h4 mb-3">Edit Akun Pengguna</h1>

<form action="{{ route('admin.akun.update', $item) }}" method="POST">
    @method('PUT')
    @include('admin.akun._form', ['submitLabel' => 'Perbarui Akun'])
</form>
@endsection