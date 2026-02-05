@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-8">Checkout</h1>

        <form method="POST" action="{{ route('checkout.store') }}">
            @csrf
            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Main Form -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Shipping Address -->
                    <div class="bg-white rounded-lg shadow p-6">
                        <h2 class="text-lg font-semibold text-gray-900 mb-4">Alamat Pengiriman</h2>
                        
                        @if($addresses->count() > 0)
                            <div class="space-y-3">
                                @foreach($addresses as $address)
                                    <label class="flex items-start p-4 border rounded-lg cursor-pointer hover:bg-gray-50 {{ $loop->first ? 'border-indigo-500 bg-indigo-50' : 'border-gray-200' }}">
                                        <input type="radio" name="shipping_address_id" value="{{ $address->id }}" 
                                               {{ $loop->first ? 'checked' : '' }}
                                               class="mt-1 text-indigo-600 focus:ring-indigo-500">
                                        <div class="ml-3 flex-1">
                                            <div class="font-medium text-gray-900">{{ $address->recipient_name }}</div>
                                            <div class="text-sm text-gray-600 mt-1">{{ $address->phone }}</div>
                                            <div class="text-sm text-gray-600 mt-1">
                                                {{ $address->address }}, {{ $address->city }}, {{ $address->province }} {{ $address->postal_code }}
                                            </div>
                                            @if($address->is_default)
                                                <span class="inline-block mt-2 text-xs bg-green-100 text-green-800 px-2 py-1 rounded">
                                                    Alamat Utama
                                                </span>
                                            @endif
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                            
                            <button type="button" class="mt-4 text-indigo-600 hover:text-indigo-800 text-sm font-medium">
                                + Tambah Alamat Baru
                            </button>
                        @else
                            <div class="text-center py-8">
                                <p class="text-gray-500 mb-4">Anda belum memiliki alamat pengiriman</p>
                                <a href="#" class="inline-block bg-indigo-600 text-white px-6 py-2 rounded-md hover:bg-indigo-700">
                                    Tambah Alamat
                                </a>
                            </div>
                        @endif

                        @error('shipping_address_id')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Order Items -->
                    <div class="bg-white rounded-lg shadow p-6">
                        <h2 class="text-lg font-semibold text-gray-900 mb-4">Item yang Disewa</h2>
                        
                        <div class="space-y-4">
                            @foreach($cart as $item)
                                <div class="flex gap-4 pb-4 border-b border-gray-200 last:border-b-0">
                                    <div class="flex-shrink-0 w-20 h-20 bg-gray-200 rounded">
                                        @if($item['image'])
                                            <img src="{{ Storage::url($item['image']) }}" 
                                                 alt="{{ $item['name'] }}" 
                                                 class="w-full h-full object-cover rounded">
                                        @endif
                                    </div>
                                    
                                    <div class="flex-1">
                                        <h3 class="font-medium text-gray-900">{{ $item['name'] }}</h3>
                                        <p class="text-sm text-gray-500 mt-1">
                                            {{ $item['quantity'] }}x · 
                                            {{ $item['duration_value'] }} {{ $item['duration_type'] == 'daily' ? 'hari' : ($item['duration_type'] == 'weekly' ? 'minggu' : 'bulan') }}
                                        </p>
                                        <p class="text-sm text-gray-500">
                                            {{ \Carbon\Carbon::parse($item['start_date'])->format('d M Y') }} - 
                                            {{ \Carbon\Carbon::parse($item['end_date'])->format('d M Y') }}
                                        </p>
                                    </div>
                                    
                                    <div class="text-right">
                                        <p class="font-semibold text-gray-900">
                                            Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Notes -->
                    <div class="bg-white rounded-lg shadow p-6">
                        <h2 class="text-lg font-semibold text-gray-900 mb-4">Catatan (Opsional)</h2>
                        <textarea name="notes" rows="3" 
                                  class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                  placeholder="Tambahkan catatan untuk pesanan Anda..."></textarea>
                        @error('notes')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-lg shadow p-6 sticky top-4">
                        <h2 class="text-lg font-semibold text-gray-900 mb-4">Ringkasan Pesanan</h2>
                        
                        <div class="space-y-3 mb-6">
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Subtotal ({{ count($cart) }} item)</span>
                                <span class="font-medium">Rp {{ number_format($total, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Biaya Pengiriman</span>
                                <span class="font-medium text-green-600">Gratis</span>
                            </div>
                            <div class="border-t border-gray-200 pt-3">
                                <div class="flex justify-between">
                                    <span class="font-semibold text-gray-900">Total</span>
                                    <span class="text-2xl font-bold text-indigo-600">
                                        Rp {{ number_format($total, 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <button type="submit" 
                                class="w-full bg-indigo-600 text-white py-3 rounded-md hover:bg-indigo-700 font-medium mb-3">
                            Buat Pesanan
                        </button>

                        <a href="{{ route('cart.index') }}" 
                           class="block w-full text-center py-2 text-indigo-600 hover:text-indigo-800">
                            Kembali ke Keranjang
                        </a>

                        <!-- Payment Info -->
                        <div class="mt-6 pt-6 border-t border-gray-200">
                            <h3 class="text-sm font-medium text-gray-900 mb-2">Informasi Pembayaran</h3>
                            <p class="text-xs text-gray-600">
                                Setelah pesanan dibuat, Anda akan menerima instruksi pembayaran. 
                                Silakan upload bukti transfer untuk verifikasi.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
