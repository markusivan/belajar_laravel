@extends('layouts.master')

@section('title', 'Edit Produk')

@section('content')
    <h2 class="mb-4">Edit Produk</h2>

    <form action="{{ route('products.update', $product->id) }}" method="POST" class="p-4 bg-light rounded shadow-sm">
        @csrf
        @method('PUT') <!-- Metode PUT untuk update -->

        <!-- Nama Produk -->
        <div class="mb-3">
            <x-input 
                label="Nama Produk" 
                name="name" 
                type="text" 
                value="{{ old('name', $product->name) }}" 
                required
            />
            @error('name') <div class="alert alert-danger mt-2">{{ $message }}</div> @enderror
        </div>

        <!-- Harga Produk -->
        <div class="mb-3">
            <x-input 
                label="Harga Produk" 
                name="price" 
                type="number" 
                value="{{ old('price', $product->price) }}" 
                required
            />
            @error('price') <div class="alert alert-danger mt-2">{{ $message }}</div> @enderror
        </div>

        <!-- Jumlah Produk -->
        <div class="mb-4">
            <x-input 
                label="Jumlah Produk" 
                name="quantity" 
                type="number" 
                value="{{ old('quantity', $product->quantity) }}" 
                required
            />
            @error('quantity') <div class="alert alert-danger mt-2">{{ $message }}</div> @enderror
        </div>

        <!-- Tombol Update & Kembali -->
        <div class="d-flex gap-2">
            <x-button type="submit" class="primary">Update Produk</x-button>
            <x-button type="button" class="secondary" onclick="window.location.href='{{ route('products.index') }}'">
                Kembali
            </x-button>
        </div>
    </form>
@endsection
