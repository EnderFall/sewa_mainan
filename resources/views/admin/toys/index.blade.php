@extends('layouts.app')

@section('title', 'Kelola Mainan')

@section('content')
<div class="py-12" x-data="{ activeTab: 'active' }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Kelola Mainan</h1>
            <a href="{{ route('admin.toys.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">
                + Tambah Mainan
            </a>
        </div>

        @if(session('success'))
            <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        <!-- Filters -->
        <div class="bg-white rounded-lg shadow p-4 mb-6">
            <form method="GET" action="{{ route('admin.toys.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="Cari mainan..." 
                       class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                
                <select name="category" class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>

                <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">
                    Filter
                </button>
                
                <a href="{{ route('admin.toys.index') }}" class="text-center border border-gray-300 px-4 py-2 rounded-md hover:bg-gray-50">
                    Reset
                </a>
            </form>
        </div>

        <!-- Tabs -->
        <div class="mb-6 border-b border-gray-200">
            <nav class="-mb-px flex space-x-8">
                <button @click="activeTab = 'active'" 
                        :class="activeTab === 'active' ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                        class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition">
                    📦 Data Aktif
                    <span class="ml-2 py-0.5 px-2 rounded-full text-xs" 
                          :class="activeTab === 'active' ? 'bg-indigo-100 text-indigo-600' : 'bg-gray-100 text-gray-600'">
                        {{ $toys->total() }}
                    </span>
                </button>
                <button @click="activeTab = 'archived'" 
                        :class="activeTab === 'archived' ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                        class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition">
                    🗄️ Arsip
                    <span class="ml-2 py-0.5 px-2 rounded-full text-xs" 
                          :class="activeTab === 'archived' ? 'bg-indigo-100 text-indigo-600' : 'bg-gray-100 text-gray-600'">
                        {{ $archivedToys->total() }}
                    </span>
                </button>
            </nav>
        </div>

        <!-- Active Toys Table -->
        <div x-show="activeTab === 'active'" x-transition class="bg-white rounded-lg shadow overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Mainan
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Kategori
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Harga/Hari
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Stok
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Status
                        </th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($toys as $toy)
                        <tr>
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-12 w-12 bg-gray-200 rounded">
                                        @if($toy->primaryImage)
                                            <img src="{{ Storage::url($toy->primaryImage->image_path) }}" 
                                                 alt="{{ $toy->name }}" 
                                                 class="h-12 w-12 rounded object-cover">
                                        @endif
                                    </div>
                                    <div class="ml-4">
                                        <div class="font-medium text-gray-900">{{ $toy->name }}</div>
                                        <div class="text-sm text-gray-500">{{ Str::limit($toy->description, 50) }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-sm text-gray-900">{{ $toy->category->name }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-sm font-medium text-gray-900">
                                    Rp {{ number_format($toy->base_rental_price, 0, ',', '.') }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($toy->stock_available <= 0)
                                    <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">
                                        Habis
                                    </span>
                                @elseif($toy->stock_available <= 3)
                                    <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">
                                        {{ $toy->stock_available }} unit
                                    </span>
                                @else
                                    <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">
                                        {{ $toy->stock_available }} unit
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($toy->is_active)
                                    <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">
                                        Aktif
                                    </span>
                                @else
                                    <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-800">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <a href="{{ route('admin.toys.show', $toy) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">
                                    Lihat
                                </a>
                                <a href="{{ route('admin.toys.edit', $toy) }}" class="text-blue-600 hover:text-blue-900 mr-3">
                                    Edit
                                </a>
                                <form method="POST" action="{{ route('admin.toys.destroy', $toy) }}" class="inline" 
                                      onsubmit="return confirm('Yakin ingin menghapus mainan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                Tidak ada mainan ditemukan
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            
            <!-- Pagination -->
            @if($toys->hasPages())
                <div class="px-6 py-4 border-t border-gray-200">
                    {{ $toys->links() }}
                </div>
            @endif
        </div>

        <!-- Archived Toys Table -->
        <div x-show="activeTab === 'archived'" x-transition class="bg-white rounded-lg shadow overflow-hidden">
            <div class="px-6 py-4 bg-yellow-50 border-b border-yellow-100">
                <p class="text-sm text-yellow-800">
                    <i class="fas fa-info-circle mr-2"></i>
                    Data yang dihapus akan masuk ke arsip. Anda dapat memulihkan atau menghapus permanen.
                </p>
            </div>
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Mainan
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Kategori
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Harga/Hari
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Dihapus Pada
                        </th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($archivedToys as $toy)
                        <tr class="bg-gray-50">
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-12 w-12 bg-gray-200 rounded opacity-60">
                                        @if($toy->primaryImage)
                                            <img src="{{ Storage::url($toy->primaryImage->image_path) }}" 
                                                 alt="{{ $toy->name }}" 
                                                 class="h-12 w-12 rounded object-cover">
                                        @endif
                                    </div>
                                    <div class="ml-4">
                                        <div class="font-medium text-gray-700">{{ $toy->name }}</div>
                                        <div class="text-sm text-gray-500">{{ Str::limit($toy->description, 50) }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-sm text-gray-600">{{ $toy->category->name }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-sm text-gray-600">
                                    Rp {{ number_format($toy->base_rental_price, 0, ',', '.') }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-sm text-gray-600">
                                    {{ $toy->deleted_at->format('d M Y H:i') }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <form method="POST" action="{{ route('admin.toys.restore', $toy->id) }}" class="inline mr-3">
                                    @csrf
                                    <button type="submit" class="text-green-600 hover:text-green-900">
                                        <i class="fas fa-undo mr-1"></i>Pulihkan
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('admin.toys.force-destroy', $toy->id) }}" class="inline" 
                                      onsubmit="return confirm('Yakin ingin menghapus permanen? Tindakan ini tidak dapat dibatalkan!')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900">
                                        <i class="fas fa-trash mr-1"></i>Hapus Permanen
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                                Tidak ada mainan di arsip
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            
            <!-- Pagination -->
            @if($archivedToys->hasPages())
                <div class="px-6 py-4 border-t border-gray-200">
                    {{ $archivedToys->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
