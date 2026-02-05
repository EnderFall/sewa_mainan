@extends('layouts.app')

@section('title', 'Detail Pesanan Admin')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-start mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $order->order_number }}</h1>
                <p class="text-gray-500">{{ $order->created_at->format('d M Y, H:i') }}</p>
            </div>
            <a href="{{ route('admin.orders.index') }}" class="text-indigo-600 hover:text-indigo-800">
                ← Kembali ke Daftar
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Customer Info -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Informasi Customer</h2>
                    <div class="space-y-2">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Nama</span>
                            <span class="font-medium">{{ $order->user->name }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Email</span>
                            <span class="font-medium">{{ $order->user->email }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Telepon</span>
                            <span class="font-medium">{{ $order->user->phone ?? '-' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Order Items -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Item Pesanan</h2>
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
                                </div>
                                <div class="text-right">
                                    <p class="font-semibold text-gray-900">
                                        Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                    </p>
                                </div>
                            </div>
                        @endforeach

                        <div class="pt-4 border-t border-gray-200">
                            <div class="flex justify-between">
                                <span class="font-semibold text-gray-900">Total</span>
                                <span class="text-xl font-bold text-indigo-600">
                                    Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                </span>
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
            </div>

            <!-- Sidebar Actions -->
            <div class="lg:col-span-1 space-y-6">
                <!-- Status Order -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Status Order</h2>
                    
                    <div class="mb-4">
                        <span class="{{ $order->status->badge() }} px-3 py-2 text-sm rounded-full inline-block">
                            {{ $order->status->label() }}
                        </span>
                    </div>

                    <form method="POST" action="{{ route('admin.orders.status', $order) }}">
                        @csrf
                        @method('PATCH')
                        
                        <div class="space-y-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Update Status</label>
                                <select name="status" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    @foreach(\App\Enums\OrderStatus::all() as $value)
                                        <option value="{{ $value }}" {{ $order->status->value == $value ? 'selected' : '' }}>
                                            {{ \App\Enums\OrderStatus::from($value)->label() }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Catatan</label>
                                <textarea name="notes" rows="2" class="w-full rounded-md border-gray-300 text-sm"></textarea>
                            </div>

                            <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded-md hover:bg-indigo-700">
                                Update Status
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Payment Verification -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Pembayaran</h2>
                    
                    @if($order->payment)
                        <div class="space-y-3 mb-4">
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Status</span>
                                <span class="{{ $order->payment->status->badge() }} px-2 py-1 text-xs rounded-full">
                                    {{ $order->payment->status->label() }}
                                </span>
                            </div>

                            @if($order->payment->proof_image)
                                <div>
                                    <p class="text-sm text-gray-600 mb-2">Bukti Transfer:</p>
                                    <a href="{{ Storage::url($order->payment->proof_image) }}" target="_blank">
                                        <img src="{{ Storage::url($order->payment->proof_image) }}" 
                                             alt="Bukti Pembayaran" 
                                             class="w-full rounded border hover:opacity-75">
                                    </a>
                                </div>
                            @endif

                            @if($order->payment->notes)
                                <div class="text-sm">
                                    <p class="text-gray-600 mb-1">Catatan:</p>
                                    <p class="text-gray-900">{{ $order->payment->notes }}</p>
                                </div>
                            @endif
                        </div>

                        @if($order->payment->status->value == 'pending')
                            <div class="space-y-2">
                                <form method="POST" action="{{ route('admin.orders.verify-payment', $order) }}">
                                    @csrf
                                    <button type="submit" 
                                            class="w-full bg-green-600 text-white py-2 rounded-md hover:bg-green-700">
                                        ✓ Verifikasi Pembayaran
                                    </button>
                                </form>

                                <button onclick="document.getElementById('rejectForm').classList.toggle('hidden')"
                                        class="w-full border border-red-300 text-red-600 py-2 rounded-md hover:bg-red-50">
                                    ✗ Tolak Pembayaran
                                </button>

                                <form id="rejectForm" method="POST" action="{{ route('admin.orders.reject-payment', $order) }}" class="hidden mt-3">
                                    @csrf
                                    <textarea name="rejection_reason" rows="2" required
                                              placeholder="Alasan penolakan..."
                                              class="w-full rounded-md border-gray-300 text-sm mb-2"></textarea>
                                    <button type="submit" class="w-full bg-red-600 text-white py-2 rounded-md hover:bg-red-700">
                                        Kirim Penolakan
                                    </button>
                                </form>
                            </div>
                        @endif

                        @if($order->payment->verified_at)
                            <div class="text-sm text-green-600 bg-green-50 p-3 rounded">
                                ✓ Terverifikasi oleh {{ $order->payment->verifiedBy->name ?? 'Admin' }}
                                <br>pada {{ $order->payment->verified_at->format('d M Y H:i') }}
                            </div>
                        @endif
                    @else
                        <p class="text-gray-500 text-sm">Belum ada pembayaran</p>
                    @endif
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
