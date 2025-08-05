@extends('layouts.app')

@section('content')
<div class="container mx-auto py-8">
    <h1 class="text-2xl font-bold mb-6 text-white">Detail Produk Akebono</h1>

    <div class="max-w-lg bg-white p-6 rounded shadow flex flex-col items-center">
        {{-- Gambar Produk --}}
        @if($product->image)
            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-48 h-48 object-cover rounded mb-6">
        @else
            <div class="w-48 h-48 bg-gray-200 flex items-center justify-center rounded mb-6 text-gray-500">
                Tidak ada gambar
            </div>
        @endif

        {{-- Nama Produk --}}
        <div class="mb-2 text-xl font-semibold text-gray-800">{{ $product->name }}</div>

        {{-- Deskripsi Produk --}}
        <div class="mb-4 text-gray-700">
            {{ $product->description ?? 'Tidak ada deskripsi.' }}
        </div>

        {{-- Harga Produk --}}
        <div class="mb-6 text-lg font-bold text-blue-700">
            Rp {{ number_format($product->price, 0, ',', '.') }}
        </div>

        <a href="{{ route('products.index') }}" class="px-4 py-2 bg-gray-400 text-white rounded hover:bg-gray-500">Kembali</a>
    </div>
</div>
@endsection
