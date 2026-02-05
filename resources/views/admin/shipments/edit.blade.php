@extends('layouts.app')

@section('title', 'Edit Pengiriman')

@section('content')
<div class="py-12">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Edit Pengiriman</h1>
                <p class="text-gray-500">Update informasi pengiriman: {{ $shipment->tracking_number }}</p>
            </div>
            <a href="{{ route('admin.shipments.index') }}" 
               class="text-indigo-600 hover:text-indigo-800 flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Kembali
            </a>
        </div>

        <div class="bg-white rounded-lg shadow-md p-8">
            <form method="POST" action="{{ route('admin.shipments.update', $shipment) }}">
                @csrf
                @method('PUT')

                <div class="space-y-6">
                    <!-- Order Info (Read-only) -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h3 class="text-sm font-medium text-gray-700 mb-2">Informasi Pesanan</h3>
                        <p class="text-lg font-semibold text-gray-900">{{ $shipment->order->order_number }}</p>
                        <p class="text-sm text-gray-600">{{ $shipment->order->user->name }}</p>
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
                            <option value="JNE" {{ old('courier', $shipment->courier) == 'JNE' ? 'selected' : '' }}>JNE</option>
                            <option value="J&T" {{ old('courier', $shipment->courier) == 'J&T' ? 'selected' : '' }}>J&T Express</option>
                            <option value="SiCepat" {{ old('courier', $shipment->courier) == 'SiCepat' ? 'selected' : '' }}>SiCepat</option>
                            <option value="AnterAja" {{ old('courier', $shipment->courier) == 'AnterAja' ? 'selected' : '' }}>AnterAja</option>
                            <option value="GoSend" {{ old('courier', $shipment->courier) == 'GoSend' ? 'selected' : '' }}>GoSend</option>
                            <option value="Grab" {{ old('courier', $shipment->courier) == 'Grab' ? 'selected' : '' }}>Grab Express</option>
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
                               value="{{ old('tracking_number', $shipment->tracking_number) }}"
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
                               value="{{ old('shipping_cost', $shipment->shipping_cost) }}"
                               min="0"
                               step="1000"
                               class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('shipping_cost') border-red-500 @enderror"
                               required>
                        @error('shipping_cost')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Status -->
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                            Status <span class="text-red-500">*</span>
                        </label>
                        <select name="status" 
                                id="status" 
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('status') border-red-500 @enderror"
                                required>
                            <option value="pending" {{ old('status', $shipment->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="in_transit" {{ old('status', $shipment->status) == 'in_transit' ? 'selected' : '' }}>Dalam Perjalanan</option>
                            <option value="delivered" {{ old('status', $shipment->status) == 'delivered' ? 'selected' : '' }}>Terkirim</option>
                            <option value="returned" {{ old('status', $shipment->status) == 'returned' ? 'selected' : '' }}>Dikembalikan</option>
                            <option value="cancelled" {{ old('status', $shipment->status) == 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                        </select>
                        @error('status')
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
                               value="{{ old('estimated_delivery', $shipment->estimated_delivery?->format('Y-m-d')) }}"
                               class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('estimated_delivery') border-red-500 @enderror">
                        @error('estimated_delivery')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Delivered At -->
                    <div>
                        <label for="delivered_at" class="block text-sm font-medium text-gray-700 mb-2">
                            Tanggal Terkirim
                        </label>
                        <input type="datetime-local" 
                               name="delivered_at" 
                               id="delivered_at" 
                               value="{{ old('delivered_at', $shipment->delivered_at?->format('Y-m-d\TH:i')) }}"
                               class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('delivered_at') border-red-500 @enderror">
                        @error('delivered_at')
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
                                  placeholder="Catatan pengiriman...">{{ old('notes', $shipment->notes) }}</textarea>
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
                        Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
