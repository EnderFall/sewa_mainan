@extends('layouts.app')

@section('title', 'Edit Pengembalian')

@section('content')
<div class="py-12">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Edit Pengembalian</h1>
                <p class="text-gray-500">Order: {{ $return->order->order_number }}</p>
            </div>
            <a href="{{ route('admin.returns.index') }}" class="text-indigo-600 hover:text-indigo-800">← Kembali</a>
        </div>

        <div class="bg-white rounded-lg shadow-md p-8">
            <form method="POST" action="{{ route('admin.returns.update', $return) }}">
                @csrf
                @method('PUT')

                <div class="space-y-6">
                    <!-- Order Info -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h3 class="text-sm font-medium text-gray-700 mb-2">Informasi Pesanan</h3>
                        <p class="text-lg font-semibold text-gray-900">{{ $return->order->order_number }}</p>
                        <p class="text-sm text-gray-600">{{ $return->order->user->name }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Pengembalian <span class="text-red-500">*</span></label>
                        <input type="date" name="return_date" value="{{ old('return_date', $return->return_date?->format('Y-m-d')) }}" 
                               class="w-full rounded-md border-gray-300 @error('return_date') border-red-500 @enderror" required>
                        @error('return_date')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Kondisi <span class="text-red-500">*</span></label>
                        <select name="condition" class="w-full rounded-md border-gray-300 @error('condition') border-red-500 @enderror" required>
                            <option value="good" {{ old('condition', $return->condition) == 'good' ? 'selected' : '' }}>Baik</option>
                            <option value="damaged" {{ old('condition', $return->condition) == 'damaged' ? 'selected' : '' }}>Rusak</option>
                            <option value="missing_parts" {{ old('condition', $return->condition) == 'missing_parts' ? 'selected' : '' }}>Hilang Bagian</option>
                            <option value="lost" {{ old('condition', $return->condition) == 'lost' ? 'selected' : '' }}>Hilang</option>
                        </select>
                        @error('condition')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Status <span class="text-red-500">*</span></label>
                        <select name="return_status" class="w-full rounded-md border-gray-300 @error('return_status') border-red-500 @enderror" required>
                            <option value="pending" {{ old('return_status', $return->return_status) == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="inspected" {{ old('return_status', $return->return_status) == 'inspected' ? 'selected' : '' }}>Inspected</option>
                            <option value="completed" {{ old('return_status', $return->return_status) == 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="damaged" {{ old('return_status', $return->return_status) == 'damaged' ? 'selected' : '' }}>Damaged</option>
                        </select>
                        @error('return_status')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        <p class="mt-1 text-sm text-gray-500">Status "Completed" akan mengembalikan stok mainan</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi Kerusakan</label>
                        <textarea name="damage_description" rows="3" 
                                  class="w-full rounded-md border-gray-300 @error('damage_description') border-red-500 @enderror"
                                  placeholder="Jelaskan kondisi/kerusakan mainan...">{{ old('damage_description', $return->damage_description) }}</textarea>
                        @error('damage_description')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Biaya Kerusakan (Rp)</label>
                            <input type="number" name="damage_fee" value="{{ old('damage_fee', $return->damage_fee) }}" min="0" step="1000"
                                   class="w-full rounded-md border-gray-300 @error('damage_fee') border-red-500 @enderror">
                            @error('damage_fee')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Hari Terlambat</label>
                            <input type="number" name="late_days" value="{{ old('late_days', $return->late_days) }}" min="0"
                                   class="w-full rounded-md border-gray-300 @error('late_days') border-red-500 @enderror">
                            @error('late_days')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Denda Keterlambatan (Rp)</label>
                        <input type="number" name="late_fee" value="{{ old('late_fee', $return->late_fee) }}" min="0" step="1000"
                               class="w-full rounded-md border-gray-300 @error('late_fee') border-red-500 @enderror">
                        @error('late_fee')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Catatan</label>
                        <textarea name="notes" rows="2" 
                                  class="w-full rounded-md border-gray-300"
                                  placeholder="Catatan tambahan...">{{ old('notes', $return->notes) }}</textarea>
                    </div>
                </div>

                <div class="flex justify-end gap-4 mt-8 pt-6 border-t border-gray-200">
                    <a href="{{ route('admin.returns.index') }}" class="px-6 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">Batal</a>
                    <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
