@extends('layouts.app')

@section('title', 'Pesanan Saya')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Pesanan Saya</h1>
            <a href="{{ route('home') }}" class="text-indigo-600 hover:text-indigo-800">
                Lanjut Belanja
            </a>
        </div>

        @if($orders->count() > 0)
            <div class="space-y-4">
                @foreach($orders as $order)
                    <div class="bg-white rounded-lg shadow overflow-hidden">
                        <!-- Order Header -->
                        <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
                            <div class="flex flex-wrap items-center justify-between gap-4">
                                <div>
                                    <h3 class="font-semibold text-gray-900">{{ $order->order_number }}</h3>
                                    <p class="text-sm text-gray-500 mt-1">{{ $order->created_at->format('d M Y, H:i') }}</p>
                                </div>
                                
                                <div class="flex items-center gap-4">
                                    <span class="{{ $order->status->badge() }} px-3 py-1 text-sm rounded-full">
                                        {{ $order->status->label() }}
                                    </span>
                                    
                                    @if($order->payment)
                                        <span class="{{ $order->payment->status->badge() }} px-3 py-1 text-sm rounded-full">
                                            {{ $order->payment->status->label() }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Order Items -->
                        <div class="px-6 py-4">
                            <div class="space-y-3">
                                @foreach($order->items->take(3) as $item)
                                    <div class="flex gap-4">
                                        <div class="flex-shrink-0 w-16 h-16 bg-gray-200 rounded">
                                            @if($item->toy && $item->toy->primaryImage)
                                                <img src="{{ Storage::url($item->toy->primaryImage->image_path) }}" 
                                                     alt="{{ $item->name }}" 
                                                     class="w-full h-full object-cover rounded">
                                            @endif
                                        </div>
                                        <div class="flex-1">
                                            <h4 class="font-medium text-gray-900">{{ $item->name }}</h4>
                                            <p class="text-sm text-gray-500">{{ $item->quantity }}x · Rp {{ number_format($item->price_per_unit, 0, ',', '.') }}</p>
                                        </div>
                                        <div class="text-right">
                                            <p class="font-medium text-gray-900">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                                        </div>
                                    </div>
                                @endforeach

                                @if($order->items->count() > 3)
                                    <p class="text-sm text-gray-500">
                                        + {{ $order->items->count() - 3 }} item lainnya
                                    </p>
                                @endif
                            </div>
                        </div>

                        <!-- Order Footer -->
                        <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
                            <div class="flex flex-wrap items-center justify-between gap-4">
                                <div>
                                    <p class="text-sm text-gray-600">Total Pembayaran</p>
                                    <p class="text-xl font-bold text-gray-900">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                                </div>

                                <div class="flex gap-2">
                                    <a href="{{ route('orders.show', $order) }}" 
                                       class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                                        Detail
                                    </a>

                                    @if($order->status->value == 'pending' && !$order->payment)
                                        <button onclick="showPaymentModal({{ $order->id }})"
                                                class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                                            Upload Pembayaran
                                        </button>
                                    @endif

                                    @if(in_array($order->status->value, ['pending', 'awaiting_payment']))
                                        <form method="POST" action="{{ route('orders.cancel', $order) }}" 
                                              onsubmit="return confirm('Yakin ingin membatalkan pesanan?')">
                                            @csrf
                                            <button type="submit" 
                                                    class="px-4 py-2 border border-red-300 text-red-600 rounded-md hover:bg-red-50">
                                                Batalkan
                                            </button>
                                        </form>
                                    @endif

                                    @if($order->status->value == 'completed' && $order->payment && $order->payment->status->value == 'paid')
                                        <a href="{{ route('orders.invoice', $order) }}" 
                                           class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700">
                                            Download Invoice
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-8">
                {{ $orders->links() }}
            </div>
        @else
            <div class="bg-white rounded-lg shadow p-12 text-center">
                <svg class="mx-auto h-24 w-24 text-gray-400 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
                <h3 class="text-xl font-medium text-gray-900 mb-2">Belum Ada Pesanan</h3>
                <p class="text-gray-500 mb-6">Anda belum memiliki riwayat pesanan</p>
                <a href="{{ route('home') }}" class="inline-block bg-indigo-600 text-white px-6 py-3 rounded-md hover:bg-indigo-700">
                    Mulai Belanja
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
