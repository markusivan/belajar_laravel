<!-- resources/views/products/index.blade.php -->
@extends('layouts.master')

@section('title', 'Daftar Produk')

@section('content')
    <h2 class="mb-4">Daftar Produk</h2>

    <!-- Menampilkan pesan sukses -->
    @if (session('success'))
        <x-alert type="success">{{ session('success') }}</x-alert>
    @endif

    <!-- Tabel Produk -->
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Produk</th>
                <th>Harga</th>
                <th>Jumlah</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @if ($products->count() > 0)
                @foreach ($products as $product)
                    <tr>
                        <td>{{ $product->id }}</td>
                        <td>{{ $product->name }}</td>
                        <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        <td>{{ $product->quantity }}</td>
                        <td>
                            <!-- Button Edit -->
                            <x-button type="button" class="primary btn-sm"
                                onclick="window.location.href='{{ route('products.edit', $product->id) }}'">
                                Edit
                            </x-button>


                            <!-- Form untuk Delete -->
                            <form action="{{ url('products', $product->id) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <x-button type="submit" class="danger btn-sm">Delete</x-button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="5" class="text-center">Tidak ada produk yang tersedia</td>
                </tr>
            @endif
        </tbody>
    </table>

    <!-- Button Tambah Produk -->
    <x-button type="button" class="success" onclick="window.location.href='{{ url('products/create') }}'">Tambah Produk
        Baru</x-button>
@endsection
