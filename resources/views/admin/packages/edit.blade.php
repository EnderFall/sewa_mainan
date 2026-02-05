@extends('layouts.app')

@section('title', 'Edit Paket')

@section('content')
<div class="py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Edit Paket</h1>
                <p class="text-gray-500">Update paket: {{ $package->name }}</p>
            </div>
            <a href="{{ route('admin.packages.index') }}" class="text-indigo-600 hover:text-indigo-800 flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Kembali
            </a>
        </div>

        <div class="bg-white rounded-lg shadow-md p-8">
            <form method="POST" action="{{ route('admin.packages.update', $package) }}">
                @csrf
                @method('PUT')

                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nama Paket <span class="text-red-500">*</span></label>
                        <input type="text" name="name" value="{{ old('name', $package->name) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('name') border-red-500 @enderror" required>
                        @error('name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label>
                        <textarea name="description" rows="3" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('description', $package->description) }}</textarea>
                    </div>

                    <div class="grid grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Harga Harian <span class="text-red-500">*</span></label>
                            <input type="number" name="price_daily" value="{{ old('price_daily', $package->price_daily) }}" min="0" step="1000" class="w-full rounded-md border-gray-300" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Harga Mingguan</label>
                            <input type="number" name="price_weekly" value="{{ old('price_weekly', $package->price_weekly) }}" min="0" step="1000" class="w-full rounded-md border-gray-300">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Harga Bulanan</label>
                            <input type="number" name="price_monthly" value="{{ old('price_monthly', $package->price_monthly) }}" min="0" step="1000" class="w-full rounded-md border-gray-300">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Usia Min</label>
                            <input type="number" name="min_age" value="{{ old('min_age', $package->min_age) }}" min="0" class="w-full rounded-md border-gray-300">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Usia Max</label>
                            <input type="number" name="max_age" value="{{ old('max_age', $package->max_age) }}" min="0" class="w-full rounded-md border-gray-300">
                        </div>
                    </div>

                    <div>
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $package->is_active) ? 'checked' : '' }} class="rounded border-gray-300">
                        <label class="ml-2 text-sm text-gray-700">Paket Aktif</label>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Mainan dalam Paket <span class="text-red-500">*</span></label>
                        <div class="space-y-2">
                            @foreach($toys as $toy)
                                @php
                                    $existingItem = $package->packageItems->firstWhere('toy_id', $toy->id);
                                @endphp
                                <div class="flex items-center gap-4 p-3 border rounded">
                                    <input type="checkbox" 
                                           name="toys[{{ $loop->index }}][id]" 
                                           value="{{ $toy->id }}" 
                                           {{ $existingItem ? 'checked' : '' }}
                                           class="rounded border-gray-300">
                                    <div class="flex-1">
                                        <div class="font-medium">{{ $toy->name }}</div>
                                        <div class="text-sm text-gray-500">Kode: {{ $toy->code }} | Stok: {{ $toy->stock_available }}</div>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <label class="text-sm text-gray-600">Qty:</label>
                                        <input type="number" 
                                               name="toys[{{ $loop->index }}][quantity]" 
                                               min="1" 
                                               value="{{ $existingItem ? $existingItem->quantity : 1 }}" 
                                               class="w-20 rounded-md border-gray-300 text-sm">
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <p class="mt-2 text-sm text-gray-500">Minimal 2 mainan harus dipilih</p>
                    </div>
                </div>

                <div class="flex justify-end gap-4 mt-8 pt-6 border-t border-gray-200">
                    <a href="{{ route('admin.packages.index') }}" class="px-6 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">Batal</a>
                    <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
