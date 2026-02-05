@extends('layouts.app')

@section('title', 'Detail Kategori')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">{{ $category->name }}</h1>
                <p class="mt-2 text-gray-600">ID: {{ $category->id }}</p>
            </div>
            <a href="{{ route('admin.categories.index') }}" class="text-indigo-600 hover:text-indigo-800">
                ← Kembali ke Daftar
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Category Information -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">Informasi Kategori</h2>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="text-sm font-medium text-gray-500">Nama Kategori</label>
                            <p class="text-gray-900 font-medium text-lg">{{ $category->name }}</p>
                        </div>

                        <div>
                            <label class="text-sm font-medium text-gray-500">Deskripsi</label>
                            <p class="text-gray-900">{{ $category->description ?? '-' }}</p>
                        </div>

                        <div>
                            <label class="text-sm font-medium text-gray-500">Status</label>
                            <div>
                                @if($category->is_active)
                                <span class="inline-block px-3 py-1 text-sm font-semibold rounded-full bg-green-100 text-green-800">
                                    ✓ Aktif
                                </span>
                                @else
                                <span class="inline-block px-3 py-1 text-sm font-semibold rounded-full bg-gray-100 text-gray-800">
                                    Nonaktif
                                </span>
                                @endif
                            </div>
                        </div>

                        <div>
                            <label class="text-sm font-medium text-gray-500">Jumlah Mainan</label>
                            <p class="text-2xl font-bold text-indigo-600">{{ $category->toys->count() }}</p>
                        </div>

                        <div>
                            <label class="text-sm font-medium text-gray-500">Dibuat pada</label>
                            <p class="text-gray-900">{{ $category->created_at->format('d M Y, H:i') }}</p>
                        </div>

                        <div>
                            <label class="text-sm font-medium text-gray-500">Terakhir Diupdate</label>
                            <p class="text-gray-900">{{ $category->updated_at->format('d M Y, H:i') }}</p>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="mt-6 pt-6 border-t border-gray-200 flex gap-3">
                        <a href="{{ route('admin.categories.edit', $category) }}" 
                           class="flex-1 text-center px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                            Edit Kategori
                        </a>
                        <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="flex-1" onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Toys in this Category -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">Mainan dalam Kategori Ini</h2>
                    
                    @if($category->toys && $category->toys->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($category->toys as $toy)
                        <div class="border border-gray-200 rounded-lg p-4 hover:shadow-lg transition-shadow">
                            <div class="flex gap-4">
                                @if($toy->image_path)
                                <img src="{{ asset('storage/' . $toy->image_path) }}" 
                                     alt="{{ $toy->name }}" 
                                     class="w-20 h-20 object-cover rounded-lg">
                                @else
                                <div class="w-20 h-20 bg-gray-200 rounded-lg flex items-center justify-center">
                                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                @endif
                                
                                <div class="flex-1">
                                    <h3 class="font-medium text-gray-900">{{ $toy->name }}</h3>
                                    <p class="text-sm text-gray-500">Kode: {{ $toy->code }}</p>
                                    <div class="mt-2 flex items-center gap-2">
                                        <span class="text-sm text-gray-600">
                                            Stok: {{ $toy->stock_available }}/{{ $toy->stock_total }}
                                        </span>
                                        @if($toy->is_active)
                                        <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                            Aktif
                                        </span>
                                        @else
                                        <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">
                                            Nonaktif
                                        </span>
                                        @endif
                                    </div>
                                    <div class="mt-2">
                                        <a href="{{ route('admin.toys.show', $toy) }}" 
                                           class="text-sm text-indigo-600 hover:text-indigo-800">
                                            Lihat Detail →
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="text-center py-12">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                        </svg>
                        <p class="mt-2 text-gray-500">Belum ada mainan dalam kategori ini</p>
                        <a href="{{ route('admin.toys.create') }}" 
                           class="mt-4 inline-block text-indigo-600 hover:text-indigo-800">
                            Tambah Mainan Baru →
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
