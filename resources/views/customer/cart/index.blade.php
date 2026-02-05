@extends('layouts.app')

@section('title', 'Keranjang Belanja')

@section('content')
<div class="py-8">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-slate-900">Keranjang Belanja</h1>
        </div>

        @if(empty($cart) || count($cart) == 0)
            <div class="bg-white rounded-lg shadow-sm border border-slate-200 p-12 text-center">
                <div class="text-5xl mb-4">🛒</div>
                <h3 class="text-2xl font-semibold text-slate-900 mb-2">Keranjang Anda Kosong</h3>
                <p class="text-slate-600 mb-6">Mulai belanja dan tambahkan mainan favorit Anda ke keranjang</p>
                <a href="{{ route('customer.catalog.index') }}" class="inline-block bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition font-semibold">
                    Jelajahi Katalog
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Cart Items -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-lg shadow-sm border border-slate-200 overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="min-w-full">
                                <thead class="bg-slate-50 border-b border-slate-200">
                                    <tr>
                                        <th class="px-6 py-4 text-left text-sm font-semibold text-slate-900">Produk</th>
                                        <th class="px-6 py-4 text-left text-sm font-semibold text-slate-900">Harga</th>
                                        <th class="px-6 py-4 text-left text-sm font-semibold text-slate-900">Hari</th>
                                        <th class="px-6 py-4 text-left text-sm font-semibold text-slate-900">Subtotal</th>
                                        <th class="px-6 py-4 text-center text-sm font-semibold text-slate-900">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-200">
                                    @foreach($cart as $key => $item)
                                        <tr class="hover:bg-slate-50 transition">
                                            <td class="px-6 py-4">
                                                <div class="flex items-center gap-3">
                                                    <div class="w-12 h-12 bg-slate-100 rounded flex items-center justify-center text-lg flex-shrink-0">
                                                        @if($item['image'] ?? false)
                                                            <img src="{{ Storage::url($item['image']) }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover rounded">
                                                        @else
                                                            🧸
                                                        @endif
                                                    </div>
                                                    <div>
                                                        <p class="font-medium text-slate-900">{{ $item['name'] }}</p>
                                                        @if(isset($item['start_date']))
                                                            <p class="text-xs text-slate-500">{{ \Carbon\Carbon::parse($item['start_date'])->format('d M Y') }}</p>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 text-slate-900 font-medium">
                                                Rp {{ number_format($item['price'] ?? 0, 0, ',', '.') }}
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="flex items-center gap-3 w-24">
                                                    <form method="POST" action="{{ route('cart.update', $key) }}" class="inline">
                                                        @csrf
                                                        @method('PATCH')
                                                        <input type="hidden" name="quantity" value="{{ max(1, ($item['quantity'] ?? 1) - 1) }}">
                                                        @if(($item['quantity'] ?? 1) > 1)
                                                            <button type="submit" class="px-2 py-1 bg-slate-200 text-slate-900 rounded hover:bg-slate-300">−</button>
                                                        @endif
                                                    </form>
                                                    <span class="text-center font-medium w-8">{{ $item['quantity'] ?? 1 }}</span>
                                                    <form method="POST" action="{{ route('cart.update', $key) }}" class="inline">
                                                        @csrf
                                                        @method('PATCH')
                                                        <input type="hidden" name="quantity" value="{{ ($item['quantity'] ?? 1) + 1 }}">
                                                        <button type="submit" class="px-2 py-1 bg-slate-200 text-slate-900 rounded hover:bg-slate-300">+</button>
                                                    </form>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 font-semibold text-slate-900">
                                                Rp {{ number_format(($item['price'] ?? 0) * ($item['quantity'] ?? 1), 0, ',', '.') }}
                                            </td>
                                            <td class="px-6 py-4 text-center">
                                                <form method="POST" action="{{ route('cart.remove', $key) }}" class="inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-700 hover:underline text-sm font-medium">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-lg shadow-sm border border-slate-200 p-6 sticky top-20">
                        <h3 class="text-lg font-semibold text-slate-900 mb-6">Ringkasan Pesanan</h3>
                        
                        <div class="space-y-4 mb-6">
                            <div class="flex justify-between text-slate-600">
                                <span>Total Item</span>
                                <span class="font-medium">{{ count($cart) }}</span>
                            </div>
                            <div class="flex justify-between text-slate-600">
                                <span>Subtotal</span>
                                <span class="font-medium">Rp {{ number_format($total ?? 0, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-slate-600">
                                <span>Biaya Layanan</span>
                                <span class="font-medium">Rp 0</span>
                            </div>
                            <div class="border-t border-slate-200 pt-4 flex justify-between">
                                <span class="font-semibold text-slate-900">Total</span>
                                <span class="font-bold text-2xl text-blue-600">Rp {{ number_format($total ?? 0, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <a href="{{ route('checkout.index') }}" class="w-full block text-center bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 transition font-semibold">
                            Lanjut ke Checkout
                        </a>

                        <a href="{{ route('customer.catalog.index') }}" class="w-full block text-center mt-3 px-4 py-2 border border-slate-300 text-slate-600 rounded-lg hover:bg-slate-50 transition">
                            Lanjut Belanja
                        </a>

                        <div class="mt-6 p-4 bg-blue-50 rounded-lg border border-blue-200">
                            <p class="text-sm text-slate-600">
                                💡 Dapatkan diskon hingga 20% untuk pembelian lebih dari 7 hari!
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
