<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-slate-900">
            Selamat datang, {{ auth()->user()->name }}! 👋
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="container-section">
            @if(auth()->user()->hasRole('customer'))
                <!-- Customer Dashboard -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                    <x-stat-card
                        icon="📦"
                        label="Total Pesanan"
                        :value="$orders->count()"
                        trend="Semua waktu"
                    />
                    
                    <x-stat-card
                        icon="🎁"
                        label="Jelajahi Katalog"
                        value="Lihat Mainan"
                        href="{{ route('customer.catalog.index') }}"
                    />

                    <x-stat-card
                        icon="🛒"
                        label="Keranjang Belanja"
                        :value="session('cart') && count(session('cart')) > 0 ? count(session('cart')) . ' item' : 'Kosong'"
                        href="{{ route('customer.cart.index') }}"
                    />
                </div>

                <!-- Recent Orders -->
                @if($orders->count() > 0)
                    <x-card>
                        <x-slot:header>
                            <h3 class="text-lg font-semibold text-slate-900">Pesanan Terbaru</h3>
                        </x-slot:header>

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-slate-200">
                                <thead class="bg-slate-50">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-slate-600 uppercase tracking-wider">Order ID</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-slate-600 uppercase tracking-wider">Total</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-slate-600 uppercase tracking-wider">Status</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-slate-600 uppercase tracking-wider">Tanggal</th>
                                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-slate-600 uppercase tracking-wider">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-200">
                                    @foreach($orders->take(5) as $order)
                                        <tr class="hover:bg-slate-50 transition-colors">
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-slate-900">
                                                {{ $order->order_number }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-900">
                                                Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                                @php
                                                    $statusVariant = match($order->status) {
                                                        'pending' => 'warning',
                                                        'confirmed' => 'info',
                                                        'completed' => 'success',
                                                        'cancelled' => 'error',
                                                        default => 'info'
                                                    };
                                                @endphp
                                                <x-badge :variant="$statusVariant" dot>
                                                    {{ ucfirst($order->status) }}
                                                </x-badge>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">
                                                {{ $order->created_at->format('d M Y') }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                                                <x-button 
                                                    variant="ghost" 
                                                    size="sm"
                                                    :href="route('customer.orders.show', $order)">
                                                    Lihat Detail
                                                </x-button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        @if($orders->count() > 5)
                            <x-slot:footer>
                                <div class="flex justify-center">
                                    <x-button variant="secondary" :href="route('customer.orders.index')">
                                        Lihat Semua Pesanan
                                    </x-button>
                                </div>
                            </x-slot:footer>
                        @endif
                    </x-card>
                @else
                    <x-card>
                        <x-empty-state
                            icon="📦"
                            title="Belum Ada Pesanan"
                            description="Mulai jelajahi katalog kami dan sewa mainan favorit untuk anak Anda"
                            :action="route('customer.catalog.index')"
                            actionText="Jelajahi Katalog"
                        />
                    </x-card>
                @endif
            @else
                <!-- Admin/Staff Dashboard -->
                <x-card>
                    <div class="text-center py-12">
                        <h3 class="text-2xl font-bold text-slate-900 mb-4">
                            Dashboard Admin 🎯
                        </h3>
                        <p class="text-slate-600 mb-6 max-w-2xl mx-auto">
                            Selamat datang di panel admin. Gunakan menu navigasi di atas untuk mengelola mainan, kategori, dan pesanan pelanggan.
                        </p>
                        <div class="flex flex-wrap justify-center gap-4">
                            <x-button :href="route('admin.toys.index')">
                                Kelola Mainan
                            </x-button>
                            <x-button variant="secondary" :href="route('admin.orders.index')">
                                Lihat Pesanan
                            </x-button>
                        </div>
                    </div>
                </x-card>
            @endif
        </div>
    </div>
</x-app-layout>
