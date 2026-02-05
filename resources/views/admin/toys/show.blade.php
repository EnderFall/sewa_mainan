@extends('layouts.app')

@section('title', 'Detail Mainan')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-start mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $toy->name }}</h1>
                <p class="text-gray-500">Kode: {{ $toy->code }}</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('admin.toys.edit', $toy) }}" 
                   class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    Edit
                </a>
                <a href="{{ route('admin.toys.index') }}" 
                   class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Kembali
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Image and Basic Info -->
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Image -->
                        <div>
                            @if($toy->image_path)
                                <img src="{{ Storage::url($toy->image_path) }}" 
                                     alt="{{ $toy->name }}" 
                                     class="w-full h-64 object-cover rounded-lg border border-gray-200">
                            @else
                                <div class="w-full h-64 bg-gray-100 rounded-lg flex items-center justify-center">
                                    <svg class="w-20 h-20 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                            @endif
                        </div>

                        <!-- Basic Info -->
                        <div class="space-y-4">
                            <div>
                                <h3 class="text-sm font-medium text-gray-500 mb-1">Kategori</h3>
                                <p class="text-lg font-semibold text-gray-900">{{ $toy->category->name }}</p>
                            </div>
                            <div>
                                <h3 class="text-sm font-medium text-gray-500 mb-1">Rentang Usia</h3>
                                <p class="text-lg font-semibold text-gray-900">{{ $toy->age_min }} - {{ $toy->age_max }} tahun</p>
                            </div>
                            <div>
                                <h3 class="text-sm font-medium text-gray-500 mb-1">Harga Sewa</h3>
                                <p class="text-2xl font-bold text-indigo-600">Rp {{ number_format($toy->base_rental_price, 0, ',', '.') }}</p>
                            </div>
                            <div>
                                <h3 class="text-sm font-medium text-gray-500 mb-1">Status</h3>
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $toy->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $toy->is_active ? 'Aktif' : 'Tidak Aktif' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Description -->
                    @if($toy->description)
                        <div class="mt-6 pt-6 border-t border-gray-200">
                            <h3 class="text-sm font-medium text-gray-500 mb-2">Deskripsi</h3>
                            <p class="text-gray-700 leading-relaxed">{{ $toy->description }}</p>
                        </div>
                    @endif
                </div>

                <!-- Additional Details -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Detail Tambahan</h2>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="border-b border-gray-200 pb-3">
                            <span class="text-sm text-gray-500">Kode Mainan</span>
                            <p class="font-medium text-gray-900 mt-1">{{ $toy->code }}</p>
                        </div>
                        <div class="border-b border-gray-200 pb-3">
                            <span class="text-sm text-gray-500">Kondisi Default</span>
                            <p class="font-medium text-gray-900 mt-1">
                                @if($toy->default_condition == 'good')
                                    Baik
                                @elseif($toy->default_condition == 'fair')
                                    Cukup
                                @else
                                    Kurang
                                @endif
                            </p>
                        </div>
                        <div class="border-b border-gray-200 pb-3">
                            <span class="text-sm text-gray-500">Dibuat Pada</span>
                            <p class="font-medium text-gray-900 mt-1">{{ $toy->created_at->format('d M Y, H:i') }}</p>
                        </div>
                        <div class="border-b border-gray-200 pb-3">
                            <span class="text-sm text-gray-500">Update Terakhir</span>
                            <p class="font-medium text-gray-900 mt-1">{{ $toy->updated_at->format('d M Y, H:i') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Order History -->
                @if($toy->orderItems && $toy->orderItems->count() > 0)
                    <div class="bg-white rounded-lg shadow p-6">
                        <h2 class="text-lg font-semibold text-gray-900 mb-4">Riwayat Pesanan</h2>
                        <div class="space-y-3">
                            @foreach($toy->orderItems->take(5) as $orderItem)
                                <div class="flex justify-between items-center py-3 border-b border-gray-200 last:border-b-0">
                                    <div>
                                        <p class="font-medium text-gray-900">{{ $orderItem->order->order_number }}</p>
                                        <p class="text-sm text-gray-500">{{ $orderItem->order->created_at->format('d M Y') }}</p>
                                    </div>
                                    <div class="text-right">
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium {{ $orderItem->order->status->badge() }}">
                                            {{ $orderItem->order->status->label() }}
                                        </span>
                                        <p class="text-sm text-gray-600 mt-1">{{ $orderItem->quantity }} unit</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        @if($toy->orderItems->count() > 5)
                            <p class="text-sm text-gray-500 mt-3 text-center">
                                Dan {{ $toy->orderItems->count() - 5 }} pesanan lainnya
                            </p>
                        @endif
                    </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1 space-y-6">
                <!-- Stock Info -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Stok</h2>
                    <div class="space-y-4">
                        <div>
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-sm text-gray-500">Stok Tersedia</span>
                                <span class="text-2xl font-bold text-green-600">{{ $toy->stock_available }}</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-green-600 h-2 rounded-full" 
                                     style="width: {{ $toy->stock_total > 0 ? ($toy->stock_available / $toy->stock_total * 100) : 0 }}%"></div>
                            </div>
                        </div>
                        <div class="pt-4 border-t border-gray-200">
                            <div class="flex justify-between text-sm mb-2">
                                <span class="text-gray-500">Stok Total</span>
                                <span class="font-medium text-gray-900">{{ $toy->stock_total }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-500">Sedang Disewa</span>
                                <span class="font-medium text-gray-900">{{ $toy->stock_total - $toy->stock_available }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Stats -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Statistik</h2>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-500">Total Pesanan</span>
                            <span class="text-lg font-bold text-gray-900">{{ $toy->orderItems->count() }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-500">Total Unit Tersewa</span>
                            <span class="text-lg font-bold text-gray-900">{{ $toy->orderItems->sum('quantity') }}</span>
                        </div>
                        <div class="flex justify-between items-center pt-3 border-t border-gray-200">
                            <span class="text-sm text-gray-500">Total Pendapatan</span>
                            <span class="text-lg font-bold text-indigo-600">
                                Rp {{ number_format($toy->orderItems->sum('subtotal'), 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Aksi</h2>
                    <div class="space-y-3">
                        <a href="{{ route('admin.toys.edit', $toy) }}" 
                           class="w-full flex items-center justify-center gap-2 px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                            Edit Mainan
                        </a>
                        <form method="POST" action="{{ route('admin.toys.destroy', $toy) }}" 
                              onsubmit="return confirm('Yakin ingin menghapus mainan ini?')"
                              class="w-full">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="w-full flex items-center justify-center gap-2 px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                                Hapus Mainan
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
