@extends('layouts.app')

@section('title', 'Katalog Mainan')

@section('content')
<div class="py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-slate-900">Katalog Mainan</h1>
            <p class="text-slate-600 mt-2">Jelajahi ribuan pilihan mainan berkualitas untuk anak-anak Anda</p>
        </div>

        <!-- Search & Filter -->
        <div class="bg-white rounded-lg shadow-sm border border-slate-200 p-6 mb-8">
            <form method="GET" action="{{ route('customer.catalog.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <input type="text" name="search" value="{{ request('search') }}" 
                           placeholder="Cari mainan..." 
                           class="w-full px-4 py-2 border border-slate-300 rounded-lg text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div>
                    <select name="category" class="w-full px-4 py-2 border border-slate-300 rounded-lg text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Semua Kategori</option>
                        @foreach($categories ?? [] as $cat)
                            <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex gap-2">
                    <button type="submit" class="flex-1 bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition font-medium">
                        Cari
                    </button>
                    <a href="{{ route('customer.catalog.index') }}" class="px-4 py-2 border border-slate-300 rounded-lg text-slate-600 hover:bg-slate-100 transition">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Toys Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @forelse($toys ?? [] as $toy)
                <a href="{{ route('customer.catalog.show', $toy) }}" class="bg-white rounded-lg shadow-sm border border-slate-200 overflow-hidden hover:shadow-md transition group">
                    <div class="aspect-square bg-slate-100 overflow-hidden">
                        @if($toy->image)
                            <img src="{{ asset('storage/' . $toy->image) }}" alt="{{ $toy->name }}" class="w-full h-full object-cover group-hover:scale-105 transition">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-4xl">
                                🧸
                            </div>
                        @endif
                    </div>
                    <div class="p-4">
                        <h3 class="font-semibold text-slate-900 mb-2 line-clamp-2">{{ $toy->name }}</h3>
                        <p class="text-sm text-slate-600 mb-3 line-clamp-2">{{ $toy->description }}</p>
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-2xl font-bold text-blue-600">Rp {{ number_format($toy->daily_rental_price, 0, ',', '.') }}</p>
                                <p class="text-xs text-slate-500">/hari</p>
                            </div>
                            <button type="button" class="px-3 py-2 bg-blue-600 text-white rounded-lg text-sm hover:bg-blue-700 transition">
                                Lihat
                            </button>
                        </div>
                    </div>
                </a>
            @empty
                <div class="col-span-full text-center py-12">
                    <p class="text-slate-600 text-lg mb-4">Belum ada mainan tersedia</p>
                    <a href="{{ route('customer.catalog.index') }}" class="inline-block px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Lihat Semua Mainan
                    </a>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
            </form>
        </div>

       