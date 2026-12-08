@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<h1 class="h4">Halo, {{ auth()->user()->name }}</h1>
<p>Role kamu: <span class="badge bg-success">{{ auth()->user()->role }}</span></p>
@endsection
