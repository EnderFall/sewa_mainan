@extends('layouts.app')

@section('title', 'Detail Pesanan')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="flex justify-between items-start mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $order->order_number }}</h1>
                <p class="text-gray-500">{{ $order->created_at->format('d M Y, H:i') }}</p>
            </div>
            <div class="text-right">
                <span class="{{ $order->status->badge() }} px-4 py-2 text-sm rounded-full inline-block mb-2">
                    {{ $order->status->label() }}
                </span>
                @if($order->payment)
                    <br>
                    <span class="{{ $order->payment->status->badge() }} px-4 py-2 text-sm rounded-full">
                        {{ $order->payment->status->label() }}
                    </span>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Order Items -->
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h2 class="text-lg font-semibold text-gray-900">Item Pesanan</h2>
                    </div>
                    <div class="p-6">
                        <div class="space-y-4">
                            @foreach($order->items as $item)
                                <div class="flex gap-4 pb-4 border-b border-gray-200 last:border-b-0">
                                    <div class="flex-shrink-0 w-20 h-20 bg-gray-200 rounded">
                                        @if($item->toy && $item->toy->primaryImage)
                                            <img src="{{ Storage::url($item->toy->primaryImage->image_path) }}" 
                                                 alt="{{ $item->name }}" 
                                                 class="w-full h-full object-cover rounded">
                                        @endif
                                    </div>
                                    
                                    <div class="flex-1">
                                        <h3 class="font-semibold text-gray-900">{{ $item->name }}</h3>
                                        <p class="text-sm text-gray-500 mt-1">
                                            {{ $item->quantity }}x · Rp {{ number_format($item->price_per_unit, 0, ',', '.') }}
                                        </p>
                                        <p class="text-sm text-gray-500">
                                            {{ $item->duration_value }} {{ $item->duration_type == 'daily' ? 'hari' : ($item->duration_type == 'weekly' ? 'minggu' : 'bulan') }}
                                        </p>
                                    </div>
                                    
                                    <div class="text-right">
                                        <p class="font-semibold text-gray-900">
                                            Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Order Summary -->
                        <div class="mt-6 pt-6 border-t border-gray-200">
                            <div class="space-y-2">
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600">Subtotal</span>
                                    <span class="font-medium">Rp {{ number_format($order->subtotal_amount, 0, ',', '.') }}</span>
                                </div>
                                @if($order->discount_amount > 0)
                                    <div class="flex justify-between text-sm">
                                        <span class="text-gray-600">Diskon</span>
                                        <span class="font-medium text-red-600">- Rp {{ number_format($order->discount_amount, 0, ',', '.') }}</span>
                                    </div>
                                @endif
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600">Biaya Pengiriman</span>
                                    <span class="font-medium text-green-600">Gratis</span>
                                </div>
                                <div class="flex justify-between pt-2 border-t border-gray-200">
                                    <span class="font-semibold text-gray-900">Total</span>
                                    <span class="text-xl font-bold text-indigo-600">
                                        Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Shipping Address -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Alamat Pengiriman</h2>
                    @if($order->shippingAddress)
                        <div>
                            <p class="font-medium text-gray-900">{{ $order->shippingAddress->recipient_name }}</p>
                            <p class="text-gray-600 mt-1">{{ $order->shippingAddress->phone }}</p>
                            <p class="text-gray-600 mt-2">
                                {{ $order->shippingAddress->address }}<br>
                                {{ $order->shippingAddress->city }}, {{ $order->shippingAddress->province }} {{ $order->shippingAddress->postal_code }}
                            </p>
                        </div>
                    @endif
                </div>

                <!-- Shipment Info -->
                @if($order->shipment)
                    <div class="bg-white rounded-lg shadow p-6">
                        <h2 class="text-lg font-semibold text-gray-900 mb-4">Informasi Pengiriman</h2>
                        <div class="space-y-2">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Status</span>
                                <span class="{{ $order->shipment->status->badge() }} px-2 py-1 text-xs rounded-full">
                                    {{ $order->shipment->status->label() }}
                                </span>
                            </div>
                            @if($order->shipment->tracking_number)
                                <div class="flex justify-between">
                                    <span class="text-gray-600">No. Resi</span>
                                    <span class="font-medium">{{ $order->shipment->tracking_number }}</span>
                                </div>
                            @endif
                            @if($order->shipment->shipped_at)
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Tanggal Kirim</span>
                                    <span class="font-medium">{{ $order->shipment->shipped_at->format('d M Y') }}</span>
                                </div>
                            @endif
                            @if($order->shipment->delivered_at)
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Tanggal Diterima</span>
                                    <span class="font-medium">{{ $order->shipment->delivered_at->format('d M Y') }}</span>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1 space-y-6">
                <!-- Payment Section -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Pembayaran</h2>
                    
                    @if($order->payment)
                        <div class="space-y-3">
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Metode</span>
                                <span class="font-medium">{{ $order->payment->payment_method ?? 'Transfer Bank' }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Status</span>
                                <span class="{{ $order->payment->status->badge() }} px-2 py-1 text-xs rounded-full">
                                    {{ $order->payment->status->label() }}
                                </span>
                            </div>
                            
                            @if($order->payment->proof_image)
                                <div class="mt-4">
                                    <p class="text-sm text-gray-600 mb-2">Bukti Transfer:</p>
                                    <img src="{{ Storage::url($order->payment->proof_image) }}" 
                                         alt="Bukti Pembayaran" 
                                         class="w-full rounded border">
                                </div>
                            @endif

                            @if($order->payment->verified_at)
                                <div class="text-sm text-green-600 bg-green-50 p-3 rounded">
                                    ✓ Terverifikasi pada {{ $order->payment->verified_at->format('d M Y H:i') }}
                                </div>
                            @endif

                            @if($order->payment->status->value == 'rejected')
                                <div class="text-sm text-red-600 bg-red-50 p-3 rounded">
                                    ✗ Ditolak: {{ $order->payment->rejection_reason }}
                                </div>
                            @endif
                        </div>
                    @else
                        <p class="text-gray-500 text-sm mb-4">Belum ada pembayaran</p>
                    @endif

                    @if($order->status->value == 'pending' || ($order->payment && $order->payment->status->value == 'rejected'))
                        <form method="POST" action="{{ route('orders.payment', $order) }}" enctype="multipart/form-data" class="mt-4">
                            @csrf
                            <div class="space-y-3">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Upload Bukti Transfer</label>
                                    <input type="file" name="payment_proof" accept="image/*" required
                                           class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Catatan</label>
                                    <textarea name="notes" rows="2" 
                                              class="w-full rounded-md border-gray-300 text-sm"></textarea>
                                </div>
                                <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded-md hover:bg-indigo-700 text-sm">
                                    Upload Bukti
                                </button>
                            </div>
                        </form>
                    @endif
                </div>

                <!-- Actions -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Aksi</h2>
                    <div class="space-y-2">
                        @if($order->payment && $order->payment->status->value == 'paid')
                            <a href="{{ route('orders.invoice', $order) }}" 
                               class="block w-full bg-gray-600 text-white text-center py-2 rounded-md hover:bg-gray-700">
                                Download Invoice
                            </a>
                        @endif

                        @if(in_array($order->status->value, ['pending', 'awaiting_payment']))
                            <form method="POST" action="{{ route('orders.cancel', $order) }}" 
                                  onsubmit="return confirm('Yakin ingin membatalkan pesanan?')">
                                @csrf
                                <button type="submit" 
                                        class="block w-full border border-red-300 text-red-600 text-center py-2 rounded-md hover:bg-red-50">
                                    Batalkan Pesanan
                                </button>
                            </form>
                        @endif

                        <a href="{{ route('orders.index') }}" 
                           class="block w-full border border-gray-300 text-gray-700 text-center py-2 rounded-md hover:bg-gray-50">
                            Kembali ke Daftar Pesanan
                        </a>
                    </div>
                </div>

                <!-- Rental Period -->
                <div class="bg-blue-50 rounded-lg p-4">
                    <h3 class="font-medium text-blue-900 mb-2">Periode Sewa</h3>
                    <div class="text-sm text-blue-700 space-y-1">
                        <p>Mulai: {{ $order->rental_start_date?->format('d M Y') ?? '-' }}</p>
                        <p>Selesai: {{ $order->rental_end_date?->format('d M Y') ?? '-' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
