@extends('layouts.app')

@section('title', 'Detail Paket')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-start mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $package->name }}</h1>
                <p class="text-gray-500">Detail paket rental</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('admin.packages.edit', $package) }}" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Edit</a>
                <a href="{{ route('admin.packages.index') }}" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">Kembali</a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Package Info -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Informasi Paket</h2>
                    
                    @if($package->description)
                        <div class="mb-6">
                            <h3 class="text-sm font-medium text-gray-500 mb-2">Deskripsi</h3>
                            <p class="text-gray-700">{{ $package->description }}</p>
                        </div>
                    @endif

                    <div class="grid grid-cols-2 gap-4">
                        <div class="border-b border-gray-200 pb-3">
                            <span class="text-sm text-gray-500">Harga Harian</span>
                            <p class="font-medium text-gray-900 mt-1">Rp {{ number_format($package->price_daily, 0, ',', '.') }}</p>
                        </div>
                        @if($package->price_weekly)
                            <div class="border-b border-gray-200 pb-3">
                                <span class="text-sm text-gray-500">Harga Mingguan</span>
                                <p class="font-medium text-gray-900 mt-1">Rp {{ number_format($package->price_weekly, 0, ',', '.') }}</p>
                            </div>
                        @endif
                        @if($package->price_monthly)
                            <div class="border-b border-gray-200 pb-3">
                                <span class="text-sm text-gray-500">Harga Bulanan</span>
                                <p class="font-medium text-gray-900 mt-1">Rp {{ number_format($package->price_monthly, 0, ',', '.') }}</p>
                            </div>
                        @endif
                        @if($package->min_age || $package->max_age)
                            <div class="border-b border-gray-200 pb-3">
                                <span class="text-sm text-gray-500">Rentang Usia</span>
                                <p class="font-medium text-gray-900 mt-1">{{ $package->min_age ?? 0 }} - {{ $package->max_age ?? 12 }} tahun</p>
                            </div>
                        @endif
                        <div class="border-b border-gray-200 pb-3">
                            <span class="text-sm text-gray-500">Status</span>
                            <p class="mt-1">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $package->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $package->is_active ? 'Aktif' : 'Tidak Aktif' }}
                                </span>
                            </p>
                        </div>
                        <div class="border-b border-gray-200 pb-3">
                            <span class="text-sm text-gray-500">Dibuat</span>
                            <p class="font-medium text-gray-900 mt-1">{{ $package->created_at->format('d M Y') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Items in Package -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Mainan dalam Paket ({{ $package->packageItems->count() }})</h2>
                    <div class="space-y-4">
                        @foreach($package->packageItems as $item)
                            <div class="flex gap-4 pb-4 border-b border-gray-200 last:border-b-0">
                                <div class="flex-shrink-0 w-20 h-20 bg-gray-200 rounded">
                                    @if($item->toy && $item->toy->image_path)
                                        <img src="{{ Storage::url($item->toy->image_path) }}" 
                                             alt="{{ $item->toy->name }}" 
                                             class="w-full h-full object-cover rounded">
                                    @endif
                                </div>
                                <div class="flex-1">
                                    <h3 class="font-semibold text-gray-900">{{ $item->toy->name }}</h3>
                                    <p class="text-sm text-gray-500 mt-1">Kode: {{ $item->toy->code }}</p>
                                    <p class="text-sm text-gray-500">Kategori: {{ $item->toy->category->name }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="font-semibold text-gray-900">{{ $item->quantity }}x</p>
                                    <p class="text-sm text-gray-500 mt-1">Stok: {{ $item->toy->stock_available }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1 space-y-6">
                <!-- Quick Stats -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Statistik</h2>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-500">Total Item</span>
                            <span class="text-lg font-bold text-gray-900">{{ $package->packageItems->count() }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-500">Total Quantity</span>
                            <span class="text-lg font-bold text-gray-900">{{ $package->packageItems->sum('quantity') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Aksi</h2>
                    <div class="space-y-3">
                        <a href="{{ route('admin.packages.edit', $package) }}" 
                           class="w-full flex items-center justify-center gap-2 px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                            Edit Paket
                        </a>
                        <form method="POST" action="{{ route('admin.packages.destroy', $package) }}" 
                              onsubmit="return confirm('Yakin ingin menghapus paket ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="w-full flex items-center justify-center gap-2 px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                                Hapus Paket
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
