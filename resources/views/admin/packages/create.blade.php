@extends('layouts.app')
@section('title', 'Tambah Paket')
@section('content')
<div class="py-12" x-data="{  selectedToys: [], toys: <?php echo json_encode($toys); ?> }">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Tambah Paket</h1>
                <p class="text-gray-500">Buat paket rental baru</p>
            </div>
            <a href="{{ route('admin.packages.index') }}" class="text-indigo-600 hover:text-indigo-800">← Kembali</a>
        </div>
        <div class="bg-white rounded-lg shadow-md p-8">
            <form method="POST" action="{{ route('admin.packages.store') }}">
                @csrf
                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nama Paket <span class="text-red-500">*</span></label>
                        <input type="text" name="name" value="{{ old('name') }}" class="w-full rounded-md border-gray-300" required>
                        @error('name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label>
                        <textarea name="description" rows="3" class="w-full rounded-md border-gray-300">{{ old('description') }}</textarea>
                    </div>
                    <div class="grid grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Harga Harian <span class="text-red-500">*</span></label>
                            <input type="number" name="price_daily" value="{{ old('price_daily', 0) }}" min="0" class="w-full rounded-md border-gray-300" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Harga Mingguan</label>
                            <input type="number" name="price_weekly" value="{{ old('price_weekly') }}" min="0" class="w-full rounded-md border-gray-300">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Harga Bulanan</label>
                            <input type="number" name="price_monthly" value="{{ old('price_monthly') }}" min="0" class="w-full rounded-md border-gray-300">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Usia Min</label>
                            <input type="number" name="min_age" value="{{ old('min_age') }}" min="0" class="w-full rounded-md border-gray-300">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Usia Max</label>
                            <input type="number" name="max_age" value="{{ old('max_age') }}" min="0" class="w-full rounded-md border-gray-300">
                        </div>
                    </div>
                    <div>
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="rounded">
                        <label class="ml-2 text-sm text-gray-700">Aktif</label>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Mainan <span class="text-red-500">*</span> (min 2)</label>
                        <div class="space-y-2">
                            @foreach($toys as $toy)
                            <div class="flex items-center gap-4 p-3 border rounded">
                                <input type="checkbox" name="toys[{{ $loop->index }}][id]" value="{{ $toy->id }}" class="rounded">
                                <div class="flex-1">
                                    <div class="font-medium">{{ $toy->name }}</div>
                                    <div class="text-sm text-gray-500">Stok: {{ $toy->stock_available }}</div>
                                </div>
                                <input type="number" name="toys[{{ $loop->index }}][quantity]" min="1" value="1" class="w-20 rounded-md border-gray-300">
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="flex justify-end gap-4 mt-8 pt-6 border-t">
                    <a href="{{ route('admin.packages.index') }}" class="px-6 py-2 border rounded-md text-gray-700">Batal</a>
                    <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
