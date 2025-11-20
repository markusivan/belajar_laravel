@extends('layouts.main')

@section('title', 'Contact')

@section('content')
    <a href="{{ route('home') }}">Kembali ke Home</a>
    <h1>Halaman Contact</h1>
    <p>Ini adalah konten halaman contact.</p>

    <!-- Memanggil komponen Card -->
    <x-card title="Component Card untuk Contact" />
@endsection
