@extends('layouts.app')

@section('title', 'Detail Pengiriman')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-start mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Detail Pengiriman</h1>
                <p class="text-gray-500">Tracking: {{ $shipment->tracking_number }}</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('admin.shipments.edit', $shipment) }}" 
                   class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                    Edit
                </a>
                <a href="{{ route('admin.shipments.index') }}" 
                   class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                    Kembali
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Shipment Info -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Informasi Pengiriman</h2>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="border-b border-gray-200 pb-3">
                            <span class="text-sm text-gray-500">Kurir</span>
                            <p class="font-medium text-gray-900 mt-1">{{ $shipment->courier }}</p>
                        </div>
                        <div class="border-b border-gray-200 pb-3">
                            <span class="text-sm text-gray-500">Nomor Resi</span>
                            <p class="font-mono font-medium text-gray-900 mt-1">{{ $shipment->tracking_number }}</p>
                        </div>
                        <div class="border-b border-gray-200 pb-3">
                            <span class="text-sm text-gray-500">Biaya Pengiriman</span>
                            <p class="font-medium text-gray-900 mt-1">Rp {{ number_format($shipment->shipping_cost, 0, ',', '.') }}</p>
                        </div>
                        <div class="border-b border-gray-200 pb-3">
                            <span class="text-sm text-gray-500">Status</span>
                            @php
                                $statusColors = [
                                    'pending' => 'bg-yellow-100 text-yellow-800',
                                    'in_transit' => 'bg-blue-100 text-blue-800',
                                    'delivered' => 'bg-green-100 text-green-800',
                                    'returned' => 'bg-orange-100 text-orange-800',
                                    'cancelled' => 'bg-red-100 text-red-800',
                                ];
                                $statusLabels = [
                                    'pending' => 'Pending',
                                    'in_transit' => 'Dalam Perjalanan',
                                    'delivered' => 'Terkirim',
                                    'returned' => 'Dikembalikan',
                                    'cancelled' => 'Dibatalkan',
                                ];
                            @endphp
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $statusColors[$shipment->status] ?? 'bg-gray-100 text-gray-800' }} mt-1">
                                {{ $statusLabels[$shipment->status] ?? $shipment->status }}
                            </span>
                        </div>
                        <div class="border-b border-gray-200 pb-3">
                            <span class="text-sm text-gray-500">Tanggal Pengiriman</span>
                            <p class="font-medium text-gray-900 mt-1">{{ $shipment->shipped_at ? $shipment->shipped_at->format('d M Y, H:i') : '-' }}</p>
                        </div>
                        <div class="border-b border-gray-200 pb-3">
                            <span class="text-sm text-gray-500">Estimasi Pengiriman</span>
                            <p class="font-medium text-gray-900 mt-1">{{ $shipment->estimated_delivery ? $shipment->estimated_delivery->format('d M Y') : '-' }}</p>
                        </div>
                        @if($shipment->delivered_at)
                            <div class="col-span-2 border-b border-gray-200 pb-3">
                                <span class="text-sm text-gray-500">Tanggal Terkirim</span>
                                <p class="font-medium text-gray-900 mt-1">{{ $shipment->delivered_at->format('d M Y, H:i') }}</p>
                            </div>
                        @endif
                    </div>

                    @if($shipment->notes)
                        <div class="mt-6 pt-6 border-t border-gray-200">
                            <h3 class="text-sm font-medium text-gray-500 mb-2">Catatan</h3>
                            <p class="text-gray-700">{{ $shipment->notes }}</p>
                        </div>
                    @endif
                </div>

                <!-- Order Details -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Detail Pesanan</h2>
                    <div class="mb-4">
                        <a href="{{ route('admin.orders.show', $shipment->order) }}" 
                           class="text-lg font-semibold text-indigo-600 hover:text-indigo-800">
                            {{ $shipment->order->order_number }}
                        </a>
                        <p class="text-sm text-gray-500 mt-1">{{ $shipment->order->created_at->format('d M Y, H:i') }}</p>
                    </div>

                    <!-- Order Items -->
                    <div class="space-y-3">
                        @foreach($shipment->order->items as $item)
                            <div class="flex gap-4 pb-3 border-b border-gray-200 last:border-b-0">
                                <div class="flex-shrink-0 w-16 h-16 bg-gray-200 rounded">
                                    @if($item->toy && $item->toy->image_path)
                                        <img src="{{ Storage::url($item->toy->image_path) }}" 
                                             alt="{{ $item->name }}" 
                                             class="w-full h-full object-cover rounded">
                                    @endif
                                </div>
                                <div class="flex-1">
                                    <h3 class="font-semibold text-gray-900">{{ $item->name }}</h3>
                                    <p class="text-sm text-gray-500 mt-1">
                                        {{ $item->quantity }}x · Rp {{ number_format($item->price_per_unit, 0, ',', '.') }}
                                    </p>
                                </div>
                                <div class="text-right">
                                    <p class="font-semibold text-gray-900">
                                        Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                    </p>
                                </div>
                            </div>
                        @endforeach

                        <div class="pt-3 border-t border-gray-200">
                            <div class="flex justify-between">
                                <span class="font-semibold text-gray-900">Total</span>
                                <span class="text-xl font-bold text-indigo-600">
                                    Rp {{ number_format($shipment->order->total_amount, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Customer Info -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Informasi Customer</h2>
                    <div class="space-y-2">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Nama</span>
                            <span class="font-medium">{{ $shipment->order->user->name }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Email</span>
                            <span class="font-medium">{{ $shipment->order->user->email }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Telepon</span>
                            <span class="font-medium">{{ $shipment->order->user->phone ?? '-' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1 space-y-6">
                <!-- Quick Status Update -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Update Status</h2>
                    
                    <form method="POST" action="{{ route('admin.shipments.update-status', $shipment) }}">
                        @csrf
                        @method('PATCH')
                        
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Status Baru</label>
                                <select name="status" 
                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="pending" {{ $shipment->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="in_transit" {{ $shipment->status == 'in_transit' ? 'selected' : '' }}>Dalam Perjalanan</option>
                                    <option value="delivered" {{ $shipment->status == 'delivered' ? 'selected' : '' }}>Terkirim</option>
                                    <option value="returned" {{ $shipment->status == 'returned' ? 'selected' : '' }}>Dikembalikan</option>
                                    <option value="cancelled" {{ $shipment->status == 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Catatan</label>
                                <textarea name="notes" 
                                          rows="2" 
                                          class="w-full rounded-md border-gray-300 text-sm"
                                          placeholder="Catatan update status..."></textarea>
                            </div>

                            <button type="submit" 
                                    class="w-full bg-indigo-600 text-white py-2 rounded-md hover:bg-indigo-700">
                                Update Status
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Shipping Address -->
                @if($shipment->order->shippingAddress)
                    <div class="bg-white rounded-lg shadow p-6">
                        <h2 class="text-lg font-semibold text-gray-900 mb-4">Alamat Pengiriman</h2>
                        <div>
                            <p class="font-medium text-gray-900">{{ $shipment->order->shippingAddress->recipient_name }}</p>
                            <p class="text-gray-600 mt-1">{{ $shipment->order->shippingAddress->phone }}</p>
                            <p class="text-gray-600 mt-2 text-sm">
                                {{ $shipment->order->shippingAddress->address }}<br>
                                {{ $shipment->order->shippingAddress->city }}, {{ $shipment->order->shippingAddress->province }}<br>
                                {{ $shipment->order->shippingAddress->postal_code }}
                            </p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
