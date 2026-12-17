{{-- resources/views/products/show.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Detail Produk</h2>
    </x-slot>

    <div class="py-6 max-w-4xl mx-auto">
        <div class="bg-white p-6 rounded shadow">

        @if ($product->image)
                <div class="mb-4 text-center">
                    <img src="{{ asset('storage/' . $product->image) }}"
                         alt="{{ $product->name }}"
                         class="mx-auto w-64 h-64 object-cover rounded-lg shadow">
                </div>
            @endif
                
            <p><strong>Nama:</strong> {{ $product->name }}</p>
            <p><strong>Deskripsi:</strong> {{ $product->description }}</p>
            <p><strong>Harga:</strong> Rp {{ number_format($product->price, 0, ',', '.') }}</p>
            <p><strong>Stok:</strong> {{ $product->stock }}</p>

            <a href="{{ route('products.index') }}" 
               class="text-blue-600 mt-4 inline-block">
               ← Kembali
            </a>
        </div>
    </div>
</x-app-layout>
