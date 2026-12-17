{{-- resources/views/products/index.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daftar Produk') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">Data Produk</h3>
                    @if(auth()->user()->role == 'admin')
                        <div class="flex justify-end mb-4">
                             <a href="{{ route('products.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded-lg shadow">
                                + Tambah Produk
                             </a>
                        </div>
                    @endif
                    <table class="w-full border border-gray-200">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="p-2 text-left border">#</th>
                                <th class="p-2 text-left border">Name</th>
                                <th class="p-2 text-left border">Description</th>
                                <th class="p-2 text-left border">price</th>
                                <th class="p-2 text-left border">Stock</th>
                                <th class="p-2 text-left border">Product Image</th>
                                <th class="p-2 text-left border">action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($products as $row)
                                <tr>
                                    <td class="p-2 border">{{ $loop->iteration }}</td>
                                    <td class="p-2 border">{{ $row->name }}</td>
                                    <td class="p-2 border">{{ $row->description }}</td>
                                    <td class="px-4 py-2">Rp {{ number_format($row->price, 0, '.', '.') }}</td>
                                    <td class="p-2 border">{{ $row->stock }}</td>
                                    <td>
                                        @if($row->image)
                                            <img src="{{ asset('storage/' . $row->image) }}">
                                        @else
                                            <span>Tidak ada gambar</span>
                                        @endif
                                    </td>
                                
                                    <td class="p-2 border space-x-2">
                                        <a href="{{ route('products.show', $row->id) }}"
                                         class="inline-block bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded text-sm">Lihat</a>
                                        @if(auth()->user()->role == 'admin')
                                        <a href="{{ route('products.edit', $row->id) }}"
                                        class="inline-block bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-sm">Edit</a>

                                         <form action="{{ route('products.destroy', $row->id) }}" method="POST" class="inline">
                                             @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="inline-block bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm"
                                                    onclick="return confirm('Yakin ingin menghapus produk ini?')">
                                                Hapus
                                            </button>
                                        </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
