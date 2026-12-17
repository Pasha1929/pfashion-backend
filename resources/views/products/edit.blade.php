<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      {{ __('Edit Produk') }}
    </h2>
  </x-slot>

  <div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
      <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
        <form method="POST" action="{{ route('products.update', $product->id) }}" enctype="multipart/form-data">
          @csrf
          @method('PUT')

          <div class="mb-4">
            <label for="name" class="block text-gray-700 font-semibold">Nama</label>
            <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}" class="w-full border-gray-300 rounded-lg shadow-sm">
            @error('name')
              <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-4">
            <label for="description" class="block text-gray-700 font-semibold">Deskripsi</label>
            <textarea name="description" id="description" class="w-full border-gray-300 rounded-lg shadow-sm">{{ old('description', $product->description) }}</textarea>
            @error('description')
              <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-4">
            <label for="price" class="block text-gray-700 font-semibold">Harga</label>
            <input type="number" name="price" id="price" value="{{ old('price', $product->price) }}" class="w-full border-gray-300 rounded-lg shadow-sm">
            @error('price')
              <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-4">
            <label for="stock" class="block text-gray-700 font-semibold">Stok</label>
            <input type="number" name="stock" id="stock" value="{{ old('stock', $product->stock) }}" class="w-full border-gray-300 rounded-lg shadow-sm">
            @error('stock')
              <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-4">
            <label>Gambar Produk</label>
            <input type="file" name="image" accept="image/*" class="w-full border rounded p-2">
          @error('image') 
            <small class="text-red-600">{{ $message }}</small> 
          @enderror

          {{-- Preview gambar lama --}}
          @if ($product->image)
            <div class="mt-3">
                <p class="text-sm text-gray-600">Gambar saat ini:</p>
               <img src="{{ asset('storage/' . $product->image) }}" alt="Gambar Produk" width="120" class="rounded shadow">
            </div>
           @else
              <p class="text-gray-500 text-sm mt-2">Belum ada gambar produk.</p>
          @endif
          </div>

          <div class="flex justify-between">
            <a href="{{ route('products.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded shadow">
              Kembali
            </a>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded shadow">
              Update
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</x-app-layout>