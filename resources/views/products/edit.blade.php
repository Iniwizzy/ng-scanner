@extends('layouts.app')

@section('content')
<div class="container mx-auto py-8">
    <h1 class="text-2xl font-bold mb-6 text-white">Edit Produk Akebono</h1>

    @if ($errors->any())
        <div class="mb-4 p-2 bg-red-200 text-red-800 rounded">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data" class="max-w-lg bg-white p-6 rounded shadow">
        @csrf
        @method('PUT')
        <div class="mb-4">
            <label for="name" class="block font-semibold mb-2">Nama Produk</label>
            <input type="text" name="name" id="name" class="w-full border px-3 py-2 rounded" value="{{ old('name', $product->name) }}" required>
        </div>
        <div class="mb-4">
            <label for="price" class="block font-semibold mb-2">Harga</label>
            <input type="number" name="price" id="price" class="w-full border px-3 py-2 rounded" value="{{ old('price', $product->price) }}" required step="0.01">
        </div>
        <div class="mb-4">
            <label for="description" class="block font-semibold mb-2">Deskripsi</label>
            <textarea name="description" id="description" class="w-full border px-3 py-2 rounded" rows="3">{{ old('description', $product->description) }}</textarea>
        </div>
        <div class="mb-4">
            <label for="image" class="block font-semibold mb-2">Gambar Produk</label>
            <input type="file" name="image" id="image" class="w-full border px-3 py-2 rounded" accept="image/*">
            @if($product->image)
                <div class="mt-2">
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-32 h-32 object-cover rounded">
                </div>
            @endif
        </div>
        <div class="flex gap-2">
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Update</button>
            <a href="{{ route('products.index') }}" class="px-4 py-2 bg-gray-400 text-white rounded hover:bg-gray-500">Batal</a>
        </div>
    </form>
</div>
@endsection
