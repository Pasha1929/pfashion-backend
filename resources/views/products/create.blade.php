{{-- resources/views/products/create.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tambah Produk</h2>
    </x-slot>

    <div class="py-6 max-w-4xl mx-auto">
        <div class="bg-white p-6 rounded shadow">
            <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data"> 
                @csrf

                <div class="mb-4">
                    <label>Nama Produk</label>
                    <input type="text" name="name" value="{{ old('name') }}" 
                           class="w-full border rounded p-2">
                    @error('name') 
                        <small class="text-red-600">{{ $message }}</small> 
                    @enderror
                </div>

                <div class="mb-4">
                    <label>Deskripsi</label>
                    <textarea name="description" class="w-full border rounded p-2">{{ old('description') }}</textarea>
                    @error('description') 
                        <small class="text-red-600">{{ $message }}</small> 
                    @enderror
                </div>

                <div class="mb-4">
                    <label>Harga</label>
                    <input type="number" name="price" value="{{ old('price') }}" 
                           class="w-full border rounded p-2">
                    @error('price') 
                        <small class="text-red-600">{{ $message }}</small> 
                    @enderror
                </div>

                <div class="mb-4">
                    <label>Stok</label>
                    <input type="number" name="stock" value="{{ old('stock') }}" 
                           class="w-full border rounded p-2">
                    @error('stock') 
                        <small class="text-red-600">{{ $message }}</small> 
                    @enderror
                </div>

                <div class="mb-4">
                    <label>Gambar Produk</label>
                    <input type="file" name="image" accept="image/*" class="w-full border rounded p-2">
                @error('image') 
                    <small class="text-red-600">{{ $message }}</small> 
                @enderror
                </div>

                <button class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
                <a href="{{ route('products.index') }}" class="ml-2 text-gray-600">Batal</a>
            </form>
        </div>
    </div>
</x-app-layout>
