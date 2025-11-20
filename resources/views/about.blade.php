@extends('layouts.main')

@section('title', 'About')

@section('content')
    <a href="{{ route('home') }}" class="btn btn-link mb-3">Kembali ke Home</a>
    <h1 class="mb-3">Halaman About</h1>
    <p class="text-muted">Ini adalah konten halaman about.</p>

    <!-- Memanggil komponen Card -->
    <x-card title="Component Card untuk About">
        <p class="text-muted">Ini adalah konten tambahan dari default slot untuk halaman About.</p>
    </x-card>
@endsection
