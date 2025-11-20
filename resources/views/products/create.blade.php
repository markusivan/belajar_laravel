@extends('layouts.master')

@section('title', 'Tambah Produk Baru')

@section('content')
    <h2 class="mb-4">Tambah Produk Baru</h2>

    <form action="{{ route('products.store') }}" method="POST" class="p-4 bg-light rounded shadow-sm">
        @csrf

        <!-- Nama Produk -->
        <div class="mb-3">
            <x-input 
                label="Nama Produk" 
                name="name" 
                type="text" 
                placeholder="Masukkan nama produk"
            />
            @error('name') 
                <div class="alert alert-danger mt-2">{{ $message }}</div> 
            @enderror
        </div>

        <!-- Harga Produk -->
        <div class="mb-3">
            <x-input 
                label="Harga Produk" 
                name="price" 
                type="number" 
                placeholder="Masukkan harga produk"
            />
            @error('price') 
                <div class="alert alert-danger mt-2">{{ $message }}</div> 
            @enderror
        </div>

        <!-- Jumlah Produk -->
        <div class="mb-4">
            <x-input 
                label="Jumlah Produk" 
                name="quantity" 
                type="number" 
                placeholder="Masukkan jumlah produk"
            />
            @error('quantity') 
                <div class="alert alert-danger mt-2">{{ $message }}</div> 
            @enderror
        </div>

        <!-- Tombol Aksi -->
        <div class="d-flex gap-2">
            <x-button type="submit" class="success">Tambah Produk</x-button>
            <x-button 
                type="button" 
                class="secondary" 
                onclick="window.location.href='{{ route('products.index') }}'"
            >
                Kembali
            </x-button>
        </div>
    </form>
@endsection
