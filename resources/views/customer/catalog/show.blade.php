@extends('layouts.app')

@section('title', $toy->name)

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Breadcrumb -->
        <nav class="mb-6 text-sm text-gray-500">
            <a href="{{ route('home') }}" class="hover:text-gray-700">Katalog</a>
            <span class="mx-2">/</span>
            <a href="{{ route('home', ['category' => $toy->category_id]) }}" class="hover:text-gray-700">{{ $toy->category->name }}</a>
            <span class="mx-2">/</span>
            <span class="text-gray-900">{{ $toy->name }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12">
            <!-- Images -->
            <div>
                <div class="aspect-square bg-gray-200 rounded-lg overflow-hidden mb-4">
                    @if($toy->primaryImage)
                        <img src="{{ Storage::url($toy->primaryImage->image_path) }}" 
                             alt="{{ $toy->name }}" 
                             class="w-full h-full object-cover">
                    @else
                        <div class="flex items-center justify-center h-full text-gray-400">
                            <svg class="w-32 h-32" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M4 3a2 2 0 100 4h12a2 2 0 100-4H4z"/>
                                <path fill-rule="evenodd" d="M3 8h14v7a2 2 0 01-2 2H5a2 2 0 01-2-2V8zm5 3a1 1 0 011-1h2a1 1 0 110 2H9a1 1 0 01-1-1z"/>
                            </svg>
                        </div>
                    @endif
                </div>

                <!-- Thumbnail Gallery -->
                @if($toy->images->count() > 1)
                    <div class="grid grid-cols-4 gap-2">
                        @foreach($toy->images->take(4) as $image)
                            <div class="aspect-square bg-gray-200 rounded overflow-hidden">
                                <img src="{{ Storage::url($image->image_path) }}" 
                                     alt="{{ $toy->name }}" 
                                     class="w-full h-full object-cover hover:opacity-75 cursor-pointer">
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Details & Add to Cart -->
            <div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $toy->name }}</h1>
                <p class="text-lg text-gray-600 mb-4">{{ $toy->category->name }}</p>

                <!-- Stock Status -->
                @if($toy->stock > 0)
                    <div class="flex items-center gap-2 mb-4">
                        <span class="inline-block w-3 h-3 bg-green-500 rounded-full"></span>
                        <span class="text-green-700 font-medium">Tersedia ({{ $toy->stock }} unit)</span>
                    </div>
                @else
                    <div class="flex items-center gap-2 mb-4">
                        <span class="inline-block w-3 h-3 bg-red-500 rounded-full"></span>
                        <span class="text-red-700 font-medium">Stok Habis</span>
                    </div>
                @endif

                <!-- Pricing -->
                <div class="bg-gray-50 rounded-lg p-6 mb-6">
                    <h3 class="text-sm font-medium text-gray-700 mb-3">Harga Sewa:</h3>
                    <div class="space-y-2">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Harian</span>
                            <span class="text-xl font-bold text-indigo-600">Rp {{ number_format($toy->price_daily, 0, ',', '.') }}</span>
                        </div>
                        @if($toy->price_weekly)
                            <div class="flex justify-between">
                                <span class="text-gray-600">Mingguan</span>
                                <span class="text-lg font-semibold text-gray-900">Rp {{ number_format($toy->price_weekly, 0, ',', '.') }}</span>
                            </div>
                        @endif
                        @if($toy->price_monthly)
                            <div class="flex justify-between">
                                <span class="text-gray-600">Bulanan</span>
                                <span class="text-lg font-semibold text-gray-900">Rp {{ number_format($toy->price_monthly, 0, ',', '.') }}</span>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Specifications -->
                <div class="border-t border-b border-gray-200 py-4 mb-6">
                    <dl class="space-y-2">
                        @if($toy->min_age || $toy->max_age)
                            <div class="flex justify-between">
                                <dt class="text-gray-600">Usia</dt>
                                <dd class="font-medium">{{ $toy->min_age ?? 0 }} - {{ $toy->max_age ?? '12+' }} tahun</dd>
                            </div>
                        @endif
                        <div class="flex justify-between">
                            <dt class="text-gray-600">Kondisi</dt>
                            <dd class="font-medium">{{ ucfirst(str_replace('_', ' ', $toy->condition)) }}</dd>
                        </div>
                    </dl>
                </div>

                <!-- Add to Cart Form -->
                @auth
                    @if($toy->stock > 0 && $toy->is_active)
                        <form method="POST" action="{{ route('cart.add') }}" class="space-y-4">
                            @csrf
                            <input type="hidden" name="item_id" value="{{ $toy->id }}">
                            <input type="hidden" name="type" value="toy">

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah</label>
                                <input type="number" name="quantity" value="1" min="1" max="{{ min($toy->stock, 10) }}"
                                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Durasi Sewa</label>
                                <div class="grid grid-cols-3 gap-2 mb-2">
                                    <button type="button" onclick="setDuration('daily')" 
                                            class="duration-btn px-4 py-2 border rounded-md hover:bg-indigo-50 hover:border-indigo-500">
                                        Harian
                                    </button>
                                    @if($toy->price_weekly)
                                        <button type="button" onclick="setDuration('weekly')"
                                                class="duration-btn px-4 py-2 border rounded-md hover:bg-indigo-50 hover:border-indigo-500">
                                            Mingguan
                                        </button>
                                    @endif
                                    @if($toy->price_monthly)
                                        <button type="button" onclick="setDuration('monthly')"
                                                class="duration-btn px-4 py-2 border rounded-md hover:bg-indigo-50 hover:border-indigo-500">
                                            Bulanan
                                        </button>
                                    @endif
                                </div>
                                <input type="hidden" name="duration_type" id="duration_type" value="daily">
                                <input type="number" name="duration_value" value="1" min="1" max="30"
                                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                       placeholder="Lama sewa">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Mulai</label>
                                <input type="date" name="start_date" 
                                       min="{{ date('Y-m-d') }}"
                                       value="{{ date('Y-m-d') }}"
                                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            </div>

                            <button type="submit" 
                                    class="w-full bg-indigo-600 text-white py-3 rounded-md hover:bg-indigo-700 font-medium">
                                Tambah ke Keranjang
                            </button>
                        </form>
                    @else
                        <button disabled class="w-full bg-gray-300 text-gray-500 py-3 rounded-md cursor-not-allowed font-medium">
                            Tidak Tersedia
                        </button>
                    @endif
                @else
                    <a href="{{ route('login') }}" 
                       class="block w-full bg-indigo-600 text-white text-center py-3 rounded-md hover:bg-indigo-700 font-medium">
                        Login untuk Menyewa
                    </a>
                @endauth
            </div>
        </div>

        <!-- Description -->
        @if($toy->description)
            <div class="bg-white rounded-lg shadow p-6 mb-8">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Deskripsi</h2>
                <div class="prose max-w-none text-gray-600">
                    {!! nl2br(e($toy->description)) !!}
                </div>
            </div>
        @endif

        <!-- Related Toys -->
        @if($relatedToys->count() > 0)
            <div>
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Mainan Sejenis</h2>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                    @foreach($relatedToys as $related)
                        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition">
                            <a href="{{ route('toys.show', $related) }}">
                                <div class="aspect-square bg-gray-200">
                                    @if($related->primaryImage)
                                        <img src="{{ Storage::url($related->primaryImage->image_path) }}" 
                                             alt="{{ $related->name }}" 
                                             class="w-full h-full object-cover">
                                    @endif
                                </div>
                            </a>
                            <div class="p-4">
                                <a href="{{ route('toys.show', $related) }}">
                                    <h3 class="font-semibold text-gray-900 mb-2 hover:text-indigo-600">{{ $related->name }}</h3>
                                </a>
                                <p class="text-lg font-bold text-indigo-600">Rp {{ number_format($related->price_daily, 0, ',', '.') }}/hari</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>

<script>
function setDuration(type) {
    document.getElementById('duration_type').value = type;
    document.querySelectorAll('.duration-btn').forEach(btn => {
        btn.classList.remove('bg-indigo-500', 'text-white', 'border-indigo-500');
    });
    event.target.classList.add('bg-indigo-500', 'text-white', 'border-indigo-500');
}
</script>
@endsection
