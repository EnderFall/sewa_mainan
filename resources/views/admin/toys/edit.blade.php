@extends('layouts.app')

@section('title', 'Edit Mainan')

@section('content')
<div class="py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Edit Mainan</h1>
                <p class="text-gray-500">Update informasi mainan: {{ $toy->name }}</p>
            </div>
            <a href="{{ route('admin.toys.index') }}" class="text-indigo-600 hover:text-indigo-800 flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Kembali
            </a>
        </div>

        <div class="bg-white rounded-lg shadow-md p-8">
            <form method="POST" action="{{ route('admin.toys.update', $toy) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Kode Mainan -->
                    <div class="md:col-span-2">
                        <label for="code" class="block text-sm font-medium text-gray-700 mb-2">
                            Kode Mainan <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               name="code" 
                               id="code" 
                               value="{{ old('code', $toy->code) }}"
                               class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('code') border-red-500 @enderror"
                               placeholder="TOY001"
                               required>
                        @error('code')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Nama Mainan -->
                    <div class="md:col-span-2">
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                            Nama Mainan <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               name="name" 
                               id="name" 
                               value="{{ old('name', $toy->name) }}"
                               class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('name') border-red-500 @enderror"
                               placeholder="Nama mainan"
                               required>
                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Kategori -->
                    <div>
                        <label for="category_id" class="block text-sm font-medium text-gray-700 mb-2">
                            Kategori <span class="text-red-500">*</span>
                        </label>
                        <select name="category_id" 
                                id="category_id" 
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('category_id') border-red-500 @enderror"
                                required>
                            <option value="">Pilih Kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $toy->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Kondisi Default -->
                    <div>
                        <label for="default_condition" class="block text-sm font-medium text-gray-700 mb-2">
                            Kondisi Default <span class="text-red-500">*</span>
                        </label>
                        <select name="default_condition" 
                                id="default_condition" 
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('default_condition') border-red-500 @enderror"
                                required>
                            <option value="good" {{ old('default_condition', $toy->default_condition) == 'good' ? 'selected' : '' }}>Baik</option>
                            <option value="fair" {{ old('default_condition', $toy->default_condition) == 'fair' ? 'selected' : '' }}>Cukup</option>
                            <option value="poor" {{ old('default_condition', $toy->default_condition) == 'poor' ? 'selected' : '' }}>Kurang</option>
                        </select>
                        @error('default_condition')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Usia Minimum -->
                    <div>
                        <label for="age_min" class="block text-sm font-medium text-gray-700 mb-2">
                            Usia Minimum (tahun) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" 
                               name="age_min" 
                               id="age_min" 
                               value="{{ old('age_min', $toy->age_min) }}"
                               min="0"
                               class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('age_min') border-red-500 @enderror"
                               required>
                        @error('age_min')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Usia Maximum -->
                    <div>
                        <label for="age_max" class="block text-sm font-medium text-gray-700 mb-2">
                            Usia Maximum (tahun) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" 
                               name="age_max" 
                               id="age_max" 
                               value="{{ old('age_max', $toy->age_max) }}"
                               min="0"
                               class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('age_max') border-red-500 @enderror"
                               required>
                        @error('age_max')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Harga Sewa -->
                    <div>
                        <label for="base_rental_price" class="block text-sm font-medium text-gray-700 mb-2">
                            Harga Sewa (Rp) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" 
                               name="base_rental_price" 
                               id="base_rental_price" 
                               value="{{ old('base_rental_price', $toy->base_rental_price) }}"
                               min="0"
                               step="1000"
                               class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('base_rental_price') border-red-500 @enderror"
                               required>
                        @error('base_rental_price')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Stok Total -->
                    <div>
                        <label for="stock_total" class="block text-sm font-medium text-gray-700 mb-2">
                            Stok Total <span class="text-red-500">*</span>
                        </label>
                        <input type="number" 
                               name="stock_total" 
                               id="stock_total" 
                               value="{{ old('stock_total', $toy->stock_total) }}"
                               min="0"
                               class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('stock_total') border-red-500 @enderror"
                               required>
                        <p class="mt-1 text-xs text-gray-500">Stok tersedia saat ini: {{ $toy->stock_available }}</p>
                        @error('stock_total')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Deskripsi -->
                    <div class="md:col-span-2">
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                            Deskripsi
                        </label>
                        <textarea name="description" 
                                  id="description" 
                                  rows="4"
                                  class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('description') border-red-500 @enderror"
                                  placeholder="Deskripsi mainan...">{{ old('description', $toy->description) }}</textarea>
                        @error('description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Gambar -->
                    <div class="md:col-span-2">
                        <label for="image" class="block text-sm font-medium text-gray-700 mb-2">
                            Gambar Mainan
                        </label>
                        
                        <div x-data="{ preview: '{{ $toy->image_path ? Storage::url($toy->image_path) : '' }}', fileName: '' }">
                            <!-- Current/Preview Image -->
                            <div x-show="preview" class="mb-4">
                                <img :src="preview" 
                                     alt="{{ $toy->name }}" 
                                     class="w-32 h-32 object-cover rounded-lg border border-gray-200">
                                <p class="text-xs text-gray-500 mt-1" x-text="fileName ? 'Preview gambar baru' : 'Gambar saat ini'"></p>
                            </div>

                            <!-- Upload Area -->
                            <div class="flex items-center gap-4">
                                <label for="image" class="flex flex-col items-center justify-center w-full h-32 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer hover:bg-gray-50">
                                    <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                        <svg class="w-8 h-8 mb-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                        </svg>
                                        <p class="text-sm text-gray-500"><span class="font-semibold">Klik untuk upload gambar baru</span></p>
                                        <p class="text-xs text-gray-500">PNG, JPG maksimal 2MB</p>
                                        <p x-show="fileName" x-text="fileName" class="text-xs text-indigo-600 mt-1 font-medium"></p>
                                    </div>
                                    <input type="file" 
                                           name="image" 
                                           id="image" 
                                           class="hidden" 
                                           accept="image/jpeg,image/png,image/jpg"
                                           @change="
                                               const file = $event.target.files[0];
                                               if (file) {
                                                   fileName = file.name;
                                                   const reader = new FileReader();
                                                   reader.onload = (e) => preview = e.target.result;
                                                   reader.readAsDataURL(file);
                                               }
                                           ">
                                </label>
                            </div>
                        </div>
                        @error('image')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Status Aktif -->
                    <div class="md:col-span-2">
                        <div class="flex items-center">
                            <input type="checkbox" 
                                   name="is_active" 
                                   id="is_active" 
                                   value="1"
                                   {{ old('is_active', $toy->is_active) ? 'checked' : '' }}
                                   class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                            <label for="is_active" class="ml-2 text-sm font-medium text-gray-700">
                                Aktifkan mainan
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex justify-end gap-4 mt-8 pt-6 border-t border-gray-200">
                    <a href="{{ route('admin.toys.index') }}" 
                       class="px-6 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                        Batal
                    </a>
                    <button type="submit" 
                            class="px-6 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                        Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
