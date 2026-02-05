@extends('layouts.app')

@section('title', 'Tambah Pengiriman')

@section('content')
<div class="py-12">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Tambah Pengiriman</h1>
                <p class="text-gray-500">Buat pengiriman baru untuk pesanan</p>
            </div>
            <a href="{{ route('admin.shipments.index') }}" 
               class="text-indigo-600 hover:text-indigo-800 flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Kembali
            </a>
        </div>

        @if($orders->isEmpty())
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6 text-center">
                <svg class="w-12 h-12 text-yellow-600 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                <h3 class="text-lg font-medium text-gray-900 mb-2">Tidak Ada Pesanan</h3>
                <p class="text-gray-600">
                    Tidak ada pesanan yang siap untuk dikirim.<br>
                    Pesanan harus berstatus "Paid" atau "Processing" dan belum memiliki pengiriman.
                </p>
                <a href="{{ route('admin.orders.index') }}" 
                   class="mt-4 inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                    Lihat Pesanan
                </a>
            </div>
        @else
            <div class="bg-white rounded-lg shadow-md p-8">
                <form method="POST" action="{{ route('admin.shipments.store') }}">
                    @csrf

                    <div class="space-y-6">
                        <!-- Order Selection -->
                        <div>
                            <label for="order_id" class="block text-sm font-medium text-gray-700 mb-2">
                                Pesanan <span class="text-red-500">*</span>
                            </label>
                            <select name="order_id" 
                                    id="order_id" 
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('order_id') border-red-500 @enderror"
                                    required>
                                <option value="">Pilih Pesanan</option>
                                @foreach($orders as $order)
                                    <option value="{{ $order->id }}" {{ old('order_id') == $order->id ? 'selected' : '' }}>
                                        {{ $order->order_number }} - {{ $order->user->name }} (Rp {{ number_format($order->total_amount, 0, ',', '.') }})
                                    </option>
                                @endforeach
                            </select>
                            @error('order_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Courier -->
                        <div>
                            <label for="courier" class="block text-sm font-medium text-gray-700 mb-2">
                                Kurir <span class="text-red-500">*</span>
                            </label>
                            <select name="courier" 
                                    id="courier" 
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('courier') border-red-500 @enderror"
                                    required>
                                <option value="">Pilih Kurir</option>
                                <option value="JNE" {{ old('courier') == 'JNE' ? 'selected' : '' }}>JNE</option>
                                <option value="J&T" {{ old('courier') == 'J&T' ? 'selected' : '' }}>J&T Express</option>
                                <option value="SiCepat" {{ old('courier') == 'SiCepat' ? 'selected' : '' }}>SiCepat</option>
                                <option value="AnterAja" {{ old('courier') == 'AnterAja' ? 'selected' : '' }}>AnterAja</option>
                                <option value="GoSend" {{ old('courier') == 'GoSend' ? 'selected' : '' }}>GoSend</option>
                                <option value="Grab" {{ old('courier') == 'Grab' ? 'selected' : '' }}>Grab Express</option>
                            </select>
                            @error('courier')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Tracking Number -->
                        <div>
                            <label for="tracking_number" class="block text-sm font-medium text-gray-700 mb-2">
                                Nomor Resi <span class="text-red-500">*</span>
                            </label>
                            <input type="text" 
                                   name="tracking_number" 
                                   id="tracking_number" 
                                   value="{{ old('tracking_number') }}"
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('tracking_number') border-red-500 @enderror"
                                   placeholder="Masukkan nomor resi"
                                   required>
                            @error('tracking_number')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Shipping Cost -->
                        <div>
                            <label for="shipping_cost" class="block text-sm font-medium text-gray-700 mb-2">
                                Biaya Pengiriman (Rp) <span class="text-red-500">*</span>
                            </label>
                            <input type="number" 
                                   name="shipping_cost" 
                                   id="shipping_cost" 
                                   value="{{ old('shipping_cost', 0) }}"
                                   min="0"
                                   step="1000"
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('shipping_cost') border-red-500 @enderror"
                                   required>
                            @error('shipping_cost')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Estimated Delivery -->
                        <div>
                            <label for="estimated_delivery" class="block text-sm font-medium text-gray-700 mb-2">
                                Estimasi Pengiriman
                            </label>
                            <input type="date" 
                                   name="estimated_delivery" 
                                   id="estimated_delivery" 
                                   value="{{ old('estimated_delivery') }}"
                                   min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('estimated_delivery') border-red-500 @enderror">
                            @error('estimated_delivery')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Notes -->
                        <div>
                            <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">
                                Catatan
                            </label>
                            <textarea name="notes" 
                                      id="notes" 
                                      rows="3"
                                      class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('notes') border-red-500 @enderror"
                                      placeholder="Catatan pengiriman...">{{ old('notes') }}</textarea>
                            @error('notes')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex justify-end gap-4 mt-8 pt-6 border-t border-gray-200">
                        <a href="{{ route('admin.shipments.index') }}" 
                           class="px-6 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                            Batal
                        </a>
                        <button type="submit" 
                                class="px-6 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        @endif
    </div>
</div>
@endsection
