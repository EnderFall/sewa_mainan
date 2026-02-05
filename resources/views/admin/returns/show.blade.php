@extends('layouts.app')

@section('title', 'Detail Pengembalian')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-start mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Detail Pengembalian</h1>
                <p class="text-gray-500">Order: {{ $return->order->order_number }}</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('admin.returns.edit', $return) }}" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Edit</a>
                <a href="{{ route('admin.returns.index') }}" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">Kembali</a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Return Info -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Informasi Pengembalian</h2>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="border-b border-gray-200 pb-3">
                            <span class="text-sm text-gray-500">Tanggal Pengembalian</span>
                            <p class="font-medium text-gray-900 mt-1">{{ $return->return_date ? $return->return_date->format('d M Y') : '-' }}</p>
                        </div>
                        <div class="border-b border-gray-200 pb-3">
                            <span class="text-sm text-gray-500">Kondisi</span>
                            <p class="mt-1">
                                @php
                                    $conditionColors = [
                                        'good' => 'bg-green-100 text-green-800',
                                        'damaged' => 'bg-orange-100 text-orange-800',
                                        'missing_parts' => 'bg-red-100 text-red-800',
                                        'lost' => 'bg-red-100 text-red-800',
                                    ];
                                    $conditionLabels = [
                                        'good' => 'Baik',
                                        'damaged' => 'Rusak',
                                        'missing_parts' => 'Hilang Bagian',
                                        'lost' => 'Hilang',
                                    ];
                                @endphp
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $conditionColors[$return->condition] ?? 'bg-gray-100 text-gray-800' }}">
                                    {{ $conditionLabels[$return->condition] ?? $return->condition }}
                                </span>
                            </p>
                        </div>
                        <div class="border-b border-gray-200 pb-3">
                            <span class="text-sm text-gray-500">Status</span>
                            <p class="mt-1">
                                @php
                                    $statusColors = [
                                        'pending' => 'bg-yellow-100 text-yellow-800',
                                        'inspected' => 'bg-blue-100 text-blue-800',
                                        'completed' => 'bg-green-100 text-green-800',
                                        'damaged' => 'bg-red-100 text-red-800',
                                    ];
                                    $statusLabels = [
                                        'pending' => 'Pending',
                                        'inspected' => 'Inspected',
                                        'completed' => 'Completed',
                                        'damaged' => 'Damaged',
                                    ];
                                @endphp
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $statusColors[$return->return_status] ?? 'bg-gray-100 text-gray-800' }}">
                                    {{ $statusLabels[$return->return_status] ?? $return->return_status }}
                                </span>
                            </p>
                        </div>
                        <div class="border-b border-gray-200 pb-3">
                            <span class="text-sm text-gray-500">Hari Terlambat</span>
                            <p class="font-medium text-gray-900 mt-1">{{ $return->late_days ?? 0 }} hari</p>
                        </div>
                    </div>

                    @if($return->damage_description)
                        <div class="mt-6 pt-6 border-t border-gray-200">
                            <h3 class="text-sm font-medium text-gray-500 mb-2">Deskripsi Kerusakan</h3>
                            <p class="text-gray-700">{{ $return->damage_description }}</p>
                        </div>
                    @endif

                    @if($return->notes)
                        <div class="mt-6 pt-6 border-t border-gray-200">
                            <h3 class="text-sm font-medium text-gray-500 mb-2">Catatan</h3>
                            <p class="text-gray-700">{{ $return->notes }}</p>
                        </div>
                    @endif
                </div>

                <!-- Order Details -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Detail Pesanan</h2>
                    <div class="mb-4">
                        <a href="{{ route('admin.orders.show', $return->order) }}" class="text-lg font-semibold text-indigo-600 hover:text-indigo-800">
                            {{ $return->order->order_number }}
                        </a>
                        <p class="text-sm text-gray-500 mt-1">{{ $return->order->created_at->format('d M Y, H:i') }}</p>
                    </div>

                    <!-- Order Items -->
                    <div class="space-y-3">
                        @foreach($return->order->items as $item)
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
                                    <p class="text-sm text-gray-500 mt-1">{{ $item->quantity }}x mainan</p>
                                </div>
                                <div class="text-right">
                                    <p class="font-semibold text-gray-900">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Customer Info -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Informasi Customer</h2>
                    <div class="space-y-2">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Nama</span>
                            <span class="font-medium">{{ $return->order->user->name }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Email</span>
                            <span class="font-medium">{{ $return->order->user->email }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Telepon</span>
                            <span class="font-medium">{{ $return->order->user->phone ?? '-' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1 space-y-6">
                <!-- Fees Summary -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Biaya & Denda</h2>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center pb-3 border-b border-gray-200">
                            <span class="text-sm text-gray-600">Biaya Kerusakan</span>
                            <span class="font-semibold text-gray-900">Rp {{ number_format($return->damage_fee ?? 0, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between items-center pb-3 border-b border-gray-200">
                            <span class="text-sm text-gray-600">Denda Keterlambatan</span>
                            <span class="font-semibold text-gray-900">Rp {{ number_format($return->late_fee ?? 0, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between items-center pt-3">
                            <span class="font-semibold text-gray-900">Total</span>
                            <span class="text-xl font-bold text-red-600">Rp {{ number_format($return->total_fee ?? 0, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Quick Status Update -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Update Status</h2>
                    <form method="POST" action="{{ route('admin.returns.update-status', $return) }}">
                        @csrf
                        @method('PATCH')
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Status Baru</label>
                                <select name="return_status" class="w-full rounded-md border-gray-300">
                                    <option value="pending" {{ $return->return_status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="inspected" {{ $return->return_status == 'inspected' ? 'selected' : '' }}>Inspected</option>
                                    <option value="completed" {{ $return->return_status == 'completed' ? 'selected' : '' }}>Completed</option>
                                    <option value="damaged" {{ $return->return_status == 'damaged' ? 'selected' : '' }}>Damaged</option>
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

                <!-- Actions -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Aksi</h2>
                    <div class="space-y-3">
                        <a href="{{ route('admin.returns.edit', $return) }}" 
                           class="w-full flex items-center justify-center gap-2 px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                            Edit Pengembalian
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
