@extends('layouts.app')

@section('title', 'Edit Pesanan')

@section('content')
<div class="py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Edit Pesanan {{ $order->order_number }}</h1>
            <p class="text-gray-600 mt-2">Ubah detail pesanan (hanya untuk pesanan dengan status pending)</p>
        </div>

        @if ($errors->any())
            <div class="mb-6 rounded-lg bg-red-50 p-4 border border-red-200">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4v.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-red-800">Terjadi Kesalahan</h3>
                        <ul class="mt-2 list-disc list-inside text-sm text-red-700">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="space-y-8">
            @csrf
            @method('PUT')

            <!-- Customer Section -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Pelanggan</h2>
                
                <div>
                    <label for="user_id" class="block text-sm font-medium text-gray-700 mb-2">
                        Pelanggan <span class="text-red-500">*</span>
                    </label>
                    <select name="user_id" id="user_id" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ old('user_id', $order->user_id) == $user->id ? 'selected' : '' }}>
                                {{ $user->name }} - {{ $user->email }}
                            </option>
                        @endforeach
                    </select>
                    @error('user_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Rental Period Section -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Periode Sewa</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="rental_start_date" class="block text-sm font-medium text-gray-700 mb-2">
                            Tanggal Mulai Sewa <span class="text-red-500">*</span>
                        </label>
                        <input type="date" name="rental_start_date" id="rental_start_date" required 
                               value="{{ old('rental_start_date', $order->rental_start_date->format('Y-m-d')) }}"
                               class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @error('rental_start_date')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="rental_duration_days" class="block text-sm font-medium text-gray-700 mb-2">
                            Durasi Sewa (Hari) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="rental_duration_days" id="rental_duration_days" required min="1"
                               value="{{ old('rental_duration_days', $order->rental_duration_days) }}"
                               class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @error('rental_duration_days')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Items Section -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Item Pesanan</h2>
                
                <div id="items-container" class="space-y-4">
                    @foreach($order->items as $index => $item)
                        <div class="item-row bg-gray-50 p-4 rounded-lg">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Mainan
                                    </label>
                                    <select name="items[{{ $index }}][toy_id]" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        <option value="">Pilih Mainan</option>
                                        @foreach($toys as $toy)
                                            <option value="{{ $toy->id }}" {{ $item->toy_id == $toy->id ? 'selected' : '' }}>
                                                {{ $toy->name }} (Stok: {{ $toy->stock_available }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Paket
                                    </label>
                                    <select name="items[{{ $index }}][package_id]" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        <option value="">Pilih Paket</option>
                                        @foreach($packages as $package)
                                            <option value="{{ $package->id }}" {{ $item->rental_package_id == $package->id ? 'selected' : '' }}>
                                                {{ $package->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Jumlah <span class="text-red-500">*</span>
                                    </label>
                                    <input type="number" name="items[{{ $index }}][quantity]" min="1" value="{{ $item->quantity }}" required
                                           class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                            </div>

                            <button type="button" class="mt-3 text-sm text-red-600 hover:text-red-800 remove-item-btn">
                                Hapus Item
                            </button>
                        </div>
                    @endforeach
                </div>

                <button type="button" id="add-item-btn" class="mt-4 inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Tambah Item
                </button>

                @error('items')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Notes Section -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Catatan</h2>
                
                <div>
                    <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">
                        Catatan Pesanan
                    </label>
                    <textarea name="notes" id="notes" rows="4" 
                              class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                              placeholder="Tambahkan catatan khusus untuk pesanan ini...">{{ old('notes', $order->notes) }}</textarea>
                    @error('notes')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex justify-end gap-4">
                <a href="{{ route('admin.orders.show', $order) }}" 
                   class="px-6 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                    Batal
                </a>
                <button type="submit" 
                        class="px-6 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
let itemCount = {{ count($order->items) }};

document.getElementById('add-item-btn').addEventListener('click', function() {
    const container = document.getElementById('items-container');
    const firstItem = document.querySelector('.item-row');
    
    const newItem = firstItem.cloneNode(true);
    
    // Update input names to new index
    newItem.querySelectorAll('input, select').forEach(input => {
        const name = input.getAttribute('name');
        if (name) {
            input.setAttribute('name', name.replace(/\[\d+\]/, `[${itemCount}]`));
        }
        // Reset value
        input.value = input.getAttribute('type') === 'number' ? '1' : '';
    });
    
    // Add remove functionality
    newItem.querySelector('.remove-item-btn').addEventListener('click', function() {
        newItem.remove();
        updateRemoveButtons();
    });
    
    container.appendChild(newItem);
    itemCount++;
    updateRemoveButtons();
});

function updateRemoveButtons() {
    const items = document.querySelectorAll('.item-row');
    items.forEach(item => {
        const btn = item.querySelector('.remove-item-btn');
        if (items.length > 1) {
            btn.style.display = 'inline-block';
        } else {
            btn.style.display = 'none';
        }
    });
}

// Initial setup
updateRemoveButtons();

// Add remove functionality to existing items
document.querySelectorAll('.item-row .remove-item-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        btn.closest('.item-row').remove();
        updateRemoveButtons();
    });
});
</script>
@endsection
