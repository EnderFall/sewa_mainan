@extends('layouts.app')

@section('title', 'Tambah Pengembalian')

@section('content')
<div class="py-12">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Tambah Pengembalian</h1>
                <p class="text-gray-500">Catat pengembalian mainan</p>
            </div>
            <a href="{{ route('admin.returns.index') }}" class="text-indigo-600 hover:text-indigo-800">← Kembali</a>
        </div>

        @if($orders->isEmpty())
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6 text-center">
                <svg class="w-12 h-12 text-yellow-600 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                <h3 class="text-lg font-medium text-gray-900 mb-2">Tidak Ada Pesanan Aktif</h3>
                <p class="text-gray-600">Tidak ada pesanan aktif yang belum dikembalikan.</p>
            </div>
        @else
            <div class="bg-white rounded-lg shadow-md p-8">
                <form method="POST" action="{{ route('admin.returns.store') }}">
                    @csrf

                    <div class="space-y-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Pesanan <span class="text-red-500">*</span></label>
                            <select name="order_id" class="w-full rounded-md border-gray-300 shadow-sm @error('order_id') border-red-500 @enderror" required>
                                <option value="">Pilih Pesanan</option>
                                @foreach($orders as $order)
                                    <option value="{{ $order->id }}" {{ old('order_id') == $order->id ? 'selected' : '' }}>
                                        {{ $order->order_number }} - {{ $order->user->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('order_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Pengembalian <span class="text-red-500">*</span></label>
                            <input type="date" name="return_date" value="{{ old('return_date', date('Y-m-d')) }}" 
                                   class="w-full rounded-md border-gray-300 @error('return_date') border-red-500 @enderror" required>
                            @error('return_date')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Kondisi <span class="text-red-500">*</span></label>
                            <select name="condition" class="w-full rounded-md border-gray-300 @error('condition') border-red-500 @enderror" required>
                                <option value="">Pilih Kondisi</option>
                                <option value="good" {{ old('condition') == 'good' ? 'selected' : '' }}>Baik</option>
                                <option value="damaged" {{ old('condition') == 'damaged' ? 'selected' : '' }}>Rusak</option>
                                <option value="missing_parts" {{ old('condition') == 'missing_parts' ? 'selected' : '' }}>Hilang Bagian</option>
                                <option value="lost" {{ old('condition') == 'lost' ? 'selected' : '' }}>Hilang</option>
                            </select>
                            @error('condition')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi Kerusakan</label>
                            <textarea name="damage_description" rows="3" 
                                      class="w-full rounded-md border-gray-300 @error('damage_description') border-red-500 @enderror"
                                      placeholder="Jelaskan kondisi/kerusakan mainan...">{{ old('damage_description') }}</textarea>
                            @error('damage_description')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Biaya Kerusakan (Rp)</label>
                                <input type="number" name="damage_fee" value="{{ old('damage_fee', 0) }}" min="0" step="1000"
                                       class="w-full rounded-md border-gray-300 @error('damage_fee') border-red-500 @enderror">
                                @error('damage_fee')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Hari Terlambat</label>
                                <input type="number" name="late_days" value="{{ old('late_days', 0) }}" min="0"
                                       class="w-full rounded-md border-gray-300 @error('late_days') border-red-500 @enderror">
                                @error('late_days')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Denda Keterlambatan (Rp)</label>
                            <input type="number" name="late_fee" value="{{ old('late_fee', 0) }}" min="0" step="1000"
                                   class="w-full rounded-md border-gray-300 @error('late_fee') border-red-500 @enderror">
                            @error('late_fee')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Catatan</label>
                            <textarea name="notes" rows="2" 
                                      class="w-full rounded-md border-gray-300"
                                      placeholder="Catatan tambahan...">{{ old('notes') }}</textarea>
                        </div>
                    </div>

                    <div class="flex justify-end gap-4 mt-8 pt-6 border-t border-gray-200">
                        <a href="{{ route('admin.returns.index') }}" class="px-6 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">Batal</a>
                        <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Simpan</button>
                    </div>
                </form>
            </div>
        @endif
    </div>
</div>
@endsection
