@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-slate-900">Dashboard Admin</h1>
            <p class="text-slate-600 mt-1">Kelola mainan, kategori, dan pesanan</p>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <a href="{{ route('admin.toys.index') }}" class="bg-white rounded-lg shadow-sm border border-slate-200 p-6 hover:shadow-md transition">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-600">Total Mainan</p>
                        <p class="text-3xl font-bold text-slate-900 mt-2">{{ $stats['toys'] ?? 0 }}</p>
                    </div>
                    <div class="text-3xl">🧸</div>
                </div>
            </a>

            <a href="{{ route('admin.orders.index') }}" class="bg-white rounded-lg shadow-sm border border-slate-200 p-6 hover:shadow-md transition">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-600">Total Pesanan</p>
                        <p class="text-3xl font-bold text-slate-900 mt-2">{{ $stats['orders'] ?? 0 }}</p>
                    </div>
                    <div class="text-3xl">📦</div>
                </div>
            </a>

            <a href="{{ route('admin.categories.index') }}" class="bg-white rounded-lg shadow-sm border border-slate-200 p-6 hover:shadow-md transition">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-600">Kategori</p>
                        <p class="text-3xl font-bold text-slate-900 mt-2">{{ $stats['categories'] ?? 0 }}</p>
                    </div>
                    <div class="text-3xl">📂</div>
                </div>
            </a>

            <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-lg shadow-sm border border-blue-200 p-6">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-600">Pesanan Pending</p>
                        <p class="text-3xl font-bold text-blue-600 mt-2">{{ $stats['pending_orders'] ?? 0 }}</p>
                    </div>
                    <div class="text-3xl">⏱️</div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <a href="{{ route('admin.toys.create') }}" 
               class="bg-white rounded-lg shadow-sm border border-slate-200 p-6 hover:shadow-md transition flex items-center gap-4">
                <div class="text-3xl">➕</div>
                <div>
                    <h3 class="font-semibold text-slate-900">Tambah Mainan</h3>
                    <p class="text-sm text-slate-600">Tambah mainan baru</p>
                </div>
            </a>

            <a href="{{ route('admin.orders.index') }}" 
               class="bg-white rounded-lg shadow-sm border border-slate-200 p-6 hover:shadow-md transition flex items-center gap-4">
                <div class="text-3xl">📋</div>
                <div>
                    <h3 class="font-semibold text-slate-900">Kelola Pesanan</h3>
                    <p class="text-sm text-slate-600">Lihat & proses pesanan</p>
                </div>
            </a>

            <a href="{{ route('admin.categories.index') }}" 
               class="bg-white rounded-lg shadow-sm border border-slate-200 p-6 hover:shadow-md transition flex items-center gap-4">
                <div class="text-3xl">🏷️</div>
                <div>
                    <h3 class="font-semibold text-slate-900">Kelola Kategori</h3>
                    <p class="text-sm text-slate-600">Atur kategori mainan</p>
                </div>
            </a>
        </div>

        <!-- Recent Orders -->
        <div class="bg-white rounded-lg shadow-sm border border-slate-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200">
                <h2 class="text-lg font-semibold text-slate-900">Pesanan Terbaru</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-slate-600 uppercase tracking-wider">
                                Order Number
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-slate-600 uppercase tracking-wider">
                                Customer
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-slate-600 uppercase tracking-wider">
                                Total
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-slate-600 uppercase tracking-wider">
                                Status
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-slate-600 uppercase tracking-wider">
                                Tanggal
                            </th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-slate-600 uppercase tracking-wider">
                                Action
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-slate-200">
                        @forelse($recentOrders ?? [] as $order)
                            <tr class="hover:bg-slate-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-slate-900">
                                    {{ $order->order_number }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">
                                    {{ $order->user->name }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-slate-900">
                                    Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 py-1 text-xs rounded-full font-medium {{ match($order->status) {
                                        'pending' => 'bg-yellow-100 text-yellow-800',
                                        'confirmed' => 'bg-blue-100 text-blue-800',
                                        'completed' => 'bg-green-100 text-green-800',
                                        'cancelled' => 'bg-red-100 text-red-800',
                                        default => 'bg-slate-100 text-slate-800'
                                    } }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">
                                    {{ $order->created_at->format('d M Y H:i') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <a href="{{ route('admin.orders.show', $order) }}" 
                                       class="text-blue-600 hover:text-blue-900">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-slate-500">                                    Belum ada pesanan
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection