<nav x-data="{ 
    mobileMenuOpen: false, 
    scrolled: false,
    userMenuOpen: false,
    init() {
        window.addEventListener('scroll', () => {
            this.scrolled = window.scrollY > 10;
        });
    }
}" 
:class="scrolled ? 'shadow-md' : 'shadow-sm'" 
class="bg-white border-b border-slate-200 sticky top-0 z-50 transition-shadow duration-200"
@keydown.escape="mobileMenuOpen = false; userMenuOpen = false">
    
    <div class="container-section">
        <div class="flex justify-between items-center h-16">
            <!-- Logo -->
            <div class="flex items-center">
                <a href="{{ route('home') }}" 
                   class="flex items-center gap-2 font-bold text-xl text-slate-900 hover:text-primary-600 transition-colors focus-visible-ring rounded-lg"
                   aria-label="Homepage - Sewa Mainan">
                    <span class="text-2xl" aria-hidden="true">🧸</span>
                    <span class="hidden sm:inline">Sewa Mainan</span>
                    <span class="sm:hidden">SM</span>
                </a>
            </div>

            <!-- Desktop Navigation -->
            @auth
                <nav class="hidden lg:flex items-center gap-1" aria-label="Main navigation">
                    @if(auth()->user()->hasRole('customer'))
                        <a href="{{ route('customer.catalog.index') }}" 
                           class="nav-link {{ request()->routeIs('customer.catalog.*') ? 'nav-link-active' : 'nav-link-inactive' }}"
                           aria-current="{{ request()->routeIs('customer.catalog.*') ? 'page' : 'false' }}">
                            <span class="mr-1.5" aria-hidden="true">🎁</span>
                            Katalog
                        </a>
                        <a href="{{ route('customer.cart.index') }}" 
                           class="nav-link {{ request()->routeIs('customer.cart.*') ? 'nav-link-active' : 'nav-link-inactive' }} relative"
                           aria-current="{{ request()->routeIs('customer.cart.*') ? 'page' : 'false' }}">
                            <span class="mr-1.5" aria-hidden="true">🛒</span>
                            Keranjang
                            @if(session('cart') && count(session('cart')) > 0)
                                <span class="absolute top-0 right-0 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center font-semibold animate-scale-in"
                                      aria-label="{{ count(session('cart')) }} items in cart">
                                    {{ count(session('cart')) }}
                                </span>
                            @endif
                        </a>
                        <a href="{{ route('customer.orders.index') }}" 
                           class="nav-link {{ request()->routeIs('customer.orders.*') ? 'nav-link-active' : 'nav-link-inactive' }}"
                           aria-current="{{ request()->routeIs('customer.orders.*') ? 'page' : 'false' }}">
                            <span class="mr-1.5" aria-hidden="true">📦</span>
                            Pesanan Saya
                        </a>
                    @elseif(auth()->user()->hasRole('admin') || auth()->user()->hasRole('superadmin'))
                        <a href="{{ route('admin.dashboard') }}" 
                           class="nav-link {{ request()->routeIs('admin.dashboard') ? 'nav-link-active' : 'nav-link-inactive' }}"
                           aria-current="{{ request()->routeIs('admin.dashboard') ? 'page' : 'false' }}">
                            <span class="mr-1.5" aria-hidden="true">📊</span>
                            Dashboard
                        </a>
                        <a href="{{ route('admin.toys.index') }}" 
                           class="nav-link {{ request()->routeIs('admin.toys.*') ? 'nav-link-active' : 'nav-link-inactive' }}"
                           aria-current="{{ request()->routeIs('admin.toys.*') ? 'page' : 'false' }}">
                            <span class="mr-1.5" aria-hidden="true">🧸</span>
                            Mainan
                        </a>
                        <a href="{{ route('admin.categories.index') }}" 
                           class="nav-link {{ request()->routeIs('admin.categories.*') ? 'nav-link-active' : 'nav-link-inactive' }}"
                           aria-current="{{ request()->routeIs('admin.categories.*') ? 'page' : 'false' }}">
                            <span class="mr-1.5" aria-hidden="true">📁</span>
                            Kategori
                        </a>
                        <a href="{{ route('admin.packages.index') }}" 
                           class="nav-link {{ request()->routeIs('admin.packages.*') ? 'nav-link-active' : 'nav-link-inactive' }}"
                           aria-current="{{ request()->routeIs('admin.packages.*') ? 'page' : 'false' }}">
                            <span class="mr-1.5" aria-hidden="true">📦</span>
                            Paket
                        </a>
                        <a href="{{ route('admin.orders.index') }}" 
                           class="nav-link {{ request()->routeIs('admin.orders.*') ? 'nav-link-active' : 'nav-link-inactive' }}"
                           aria-current="{{ request()->routeIs('admin.orders.*') ? 'page' : 'false' }}">
                            <span class="mr-1.5" aria-hidden="true">📋</span>
                            Pesanan
                        </a>
                        <a href="{{ route('admin.shipments.index') }}" 
                           class="nav-link {{ request()->routeIs('admin.shipments.*') ? 'nav-link-active' : 'nav-link-inactive' }}"
                           aria-current="{{ request()->routeIs('admin.shipments.*') ? 'page' : 'false' }}">
                            <span class="mr-1.5" aria-hidden="true">🚚</span>
                            Pengiriman
                        </a>
                        <a href="{{ route('admin.returns.index') }}" 
                           class="nav-link {{ request()->routeIs('admin.returns.*') ? 'nav-link-active' : 'nav-link-inactive' }}"
                           aria-current="{{ request()->routeIs('admin.returns.*') ? 'page' : 'false' }}">
                            <span class="mr-1.5" aria-hidden="true">↩️</span>
                            Pengembalian
                        </a>
                        <a href="{{ route('admin.users.index') }}" 
                           class="nav-link {{ request()->routeIs('admin.users.*') ? 'nav-link-active' : 'nav-link-inactive' }}"
                           aria-current="{{ request()->routeIs('admin.users.*') ? 'page' : 'false' }}">
                            <span class="mr-1.5" aria-hidden="true">👥</span>
                            Users
                        </a>
                        <a href="{{ route('admin.faqs.index') }}" 
                           class="nav-link {{ request()->routeIs('admin.faqs.*') ? 'nav-link-active' : 'nav-link-inactive' }}"
                           aria-current="{{ request()->routeIs('admin.faqs.*') ? 'page' : 'false' }}">
                            <span class="mr-1.5" aria-hidden="true">❓</span>
                            FAQ
                        </a>
                    @endif
                    @if(auth()->user()->hasRole('superadmin'))
                        <a href="{{ route('superadmin.trash.index') }}" 
                           class="nav-link {{ request()->routeIs('superadmin.trash.*') ? 'nav-link-active' : 'nav-link-inactive' }}"
                           aria-current="{{ request()->routeIs('superadmin.trash.*') ? 'page' : 'false' }}">
                            <span class="mr-1.5" aria-hidden="true">🗑️</span>
                            Trash
                        </a>
                        <a href="{{ route('superadmin.database.index') }}" 
                           class="nav-link {{ request()->routeIs('superadmin.database.*') ? 'nav-link-active' : 'nav-link-inactive' }}"
                           aria-current="{{ request()->routeIs('superadmin.database.*') ? 'page' : 'false' }}">
                            <span class="mr-1.5" aria-hidden="true">💾</span>
                            Database
                        </a>
                        <a href="{{ route('superadmin.activity-logs.index') }}" 
                           class="nav-link {{ request()->routeIs('superadmin.activity-logs.*') ? 'nav-link-active' : 'nav-link-inactive' }}"
                           aria-current="{{ request()->routeIs('superadmin.activity-logs.*') ? 'page' : 'false' }}">
                            <span class="mr-1.5" aria-hidden="true">📊</span>
                            Activity Logs
                        </a>
                    @endif
                </nav>
            @endauth

            <!-- Right Side -->
            <div class="flex items-center gap-3">
                @auth
                    <!-- Desktop User Menu -->
                    <div class="hidden lg:block relative">
                        <button @click="userMenuOpen = !userMenuOpen" 
                                @keydown.enter="userMenuOpen = !userMenuOpen"
                                class="btn-ghost flex items-center gap-2"
                                :aria-expanded="userMenuOpen"
                                aria-haspopup="true"
                                aria-label="User menu">
                            <div class="w-8 h-8 rounded-full bg-primary-100 text-primary-700 flex items-center justify-center font-semibold">
                                {{ substr(auth()->user()->name, 0, 1) }}
                            </div>
                            <span class="hidden xl:inline text-sm">{{ auth()->user()->name }}</span>
                            <svg class="w-4 h-4 transition-transform" :class="userMenuOpen && 'rotate-180'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div x-show="userMenuOpen" 
                             @click.outside="userMenuOpen = false"
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 scale-95"
                             x-transition:enter-end="opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 scale-100"
                             x-transition:leave-end="opacity-0 scale-95"
                             class="absolute right-0 mt-2 w-56 bg-white rounded-lg shadow-lg border border-slate-200 py-2 animate-scale-in"
                             role="menu"
                             aria-orientation="vertical"
                             style="display: none;">
                            <div class="px-4 py-2 border-b border-slate-200">
                                <p class="text-sm font-medium text-slate-900">{{ auth()->user()->name }}</p>
                                <p class="text-xs text-slate-500 truncate">{{ auth()->user()->email }}</p>
                            </div>
                            <a href="{{ route('profile.edit') }}" 
                               class="flex items-center gap-2 px-4 py-2 text-sm text-slate-700 hover:bg-slate-50 transition-colors"
                               role="menuitem">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                Profil Saya
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" 
                                        class="flex items-center gap-2 w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition-colors"
                                        role="menuitem">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                    </svg>
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                    
                    <!-- Mobile Menu Button -->
                    <button @click="mobileMenuOpen = !mobileMenuOpen" 
                            class="lg:hidden btn-ghost p-2"
                            :aria-expanded="mobileMenuOpen"
                            aria-label="Toggle mobile menu">
                        <svg x-show="!mobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                        <svg x-show="mobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display: none;">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                @else
                    <!-- Guest Actions -->
                    <div class="flex items-center gap-2">
                        <a href="{{ route('login') }}" class="btn-ghost btn-sm">
                            Login
                        </a>
                        <a href="{{ route('register') }}" class="btn-primary btn-sm">
                            Daftar
                        </a>
                    </div>
                @endauth
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    @auth
        <div x-show="mobileMenuOpen"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 -translate-y-4"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-4"
             class="lg:hidden border-t border-slate-200 bg-white"
             style="display: none;"
             role="navigation"
             aria-label="Mobile navigation">
            <div class="container-section py-4 space-y-1">
                @if(auth()->user()->hasRole('customer'))
                    <a href="{{ route('customer.catalog.index') }}" 
                       class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-700 hover:bg-slate-50 transition-colors {{ request()->routeIs('customer.catalog.*') ? 'bg-primary-50 text-primary-700 font-medium' : '' }}">
                        <span class="text-xl" aria-hidden="true">🎁</span>
                        <span>Katalog</span>
                    </a>
                    <a href="{{ route('customer.cart.index') }}" 
                       class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-700 hover:bg-slate-50 transition-colors {{ request()->routeIs('customer.cart.*') ? 'bg-primary-50 text-primary-700 font-medium' : '' }} relative">
                        <span class="text-xl" aria-hidden="true">🛒</span>
                        <span>Keranjang</span>
                        @if(session('cart') && count(session('cart')) > 0)
                            <span class="ml-auto bg-red-500 text-white text-xs rounded-full px-2 py-1 font-semibold">
                                {{ count(session('cart')) }}
                            </span>
                        @endif
                    </a>
                    <a href="{{ route('customer.orders.index') }}" 
                       class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-700 hover:bg-slate-50 transition-colors {{ request()->routeIs('customer.orders.*') ? 'bg-primary-50 text-primary-700 font-medium' : '' }}">
                        <span class="text-xl" aria-hidden="true">📦</span>
                        <span>Pesanan Saya</span>
                    </a>
                @elseif(auth()->user()->hasRole('admin') || auth()->user()->hasRole('superadmin'))
                    <a href="{{ route('admin.dashboard') }}" 
                       class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-700 hover:bg-slate-50 transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-primary-50 text-primary-700 font-medium' : '' }}">
                        <span class="text-xl" aria-hidden="true">📊</span>
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('admin.toys.index') }}" 
                       class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-700 hover:bg-slate-50 transition-colors {{ request()->routeIs('admin.toys.*') ? 'bg-primary-50 text-primary-700 font-medium' : '' }}">
                        <span class="text-xl" aria-hidden="true">🧸</span>
                        <span>Mainan</span>
                    </a>
                    <a href="{{ route('admin.categories.index') }}" 
                       class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-700 hover:bg-slate-50 transition-colors {{ request()->routeIs('admin.categories.*') ? 'bg-primary-50 text-primary-700 font-medium' : '' }}">
                        <span class="text-xl" aria-hidden="true">📁</span>
                        <span>Kategori</span>
                    </a>
                    <a href="{{ route('admin.packages.index') }}" 
                       class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-700 hover:bg-slate-50 transition-colors {{ request()->routeIs('admin.packages.*') ? 'bg-primary-50 text-primary-700 font-medium' : '' }}">
                        <span class="text-xl" aria-hidden="true">📦</span>
                        <span>Paket</span>
                    </a>
                    <a href="{{ route('admin.orders.index') }}" 
                       class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-700 hover:bg-slate-50 transition-colors {{ request()->routeIs('admin.orders.*') ? 'bg-primary-50 text-primary-700 font-medium' : '' }}">
                        <span class="text-xl" aria-hidden="true">📋</span>
                        <span>Pesanan</span>
                    </a>
                    <a href="{{ route('admin.shipments.index') }}" 
                       class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-700 hover:bg-slate-50 transition-colors {{ request()->routeIs('admin.shipments.*') ? 'bg-primary-50 text-primary-700 font-medium' : '' }}">
                        <span class="text-xl" aria-hidden="true">🚚</span>
                        <span>Pengiriman</span>
                    </a>
                    <a href="{{ route('admin.returns.index') }}" 
                       class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-700 hover:bg-slate-50 transition-colors {{ request()->routeIs('admin.returns.*') ? 'bg-primary-50 text-primary-700 font-medium' : '' }}">
                        <span class="text-xl" aria-hidden="true">↩️</span>
                        <span>Pengembalian</span>
                    </a>
                    <a href="{{ route('admin.users.index') }}" 
                       class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-700 hover:bg-slate-50 transition-colors {{ request()->routeIs('admin.users.*') ? 'bg-primary-50 text-primary-700 font-medium' : '' }}">
                        <span class="text-xl" aria-hidden="true">👥</span>
                        <span>Users</span>
                    </a>
                    <a href="{{ route('admin.faqs.index') }}" 
                       class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-700 hover:bg-slate-50 transition-colors {{ request()->routeIs('admin.faqs.*') ? 'bg-primary-50 text-primary-700 font-medium' : '' }}">
                        <span class="text-xl" aria-hidden="true">❓</span>
                        <span>FAQ</span>
                    </a>
                @endif
                @if(auth()->user()->hasRole('superadmin'))
                    <a href="{{ route('superadmin.trash.index') }}" 
                       class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-700 hover:bg-slate-50 transition-colors {{ request()->routeIs('superadmin.trash.*') ? 'bg-primary-50 text-primary-700 font-medium' : '' }}">
                        <span class="text-xl" aria-hidden="true">🗑️</span>
                        <span>Trash</span>
                    </a>
                    <a href="{{ route('superadmin.database.index') }}" 
                       class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-700 hover:bg-slate-50 transition-colors {{ request()->routeIs('superadmin.database.*') ? 'bg-primary-50 text-primary-700 font-medium' : '' }}">
                        <span class="text-xl" aria-hidden="true">💾</span>
                        <span>Database</span>
                    </a>
                    <a href="{{ route('superadmin.activity-logs.index') }}" 
                       class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-700 hover:bg-slate-50 transition-colors {{ request()->routeIs('superadmin.activity-logs.*') ? 'bg-primary-50 text-primary-700 font-medium' : '' }}">
                        <span class="text-xl" aria-hidden="true">📊</span>
                        <span>Activity Logs</span>
                    </a>
                @endif
                
                <!-- Mobile User Section -->
                <div class="pt-4 mt-4 border-t border-slate-200">
                    <div class="flex items-center gap-3 px-4 py-2 mb-2">
                        <div class="w-10 h-10 rounded-full bg-primary-100 text-primary-700 flex items-center justify-center font-semibold text-lg">
                            {{ substr(auth()->user()->name, 0, 1) }}
                        </div>
                        <div>
                            <p class="text-sm font-medium text-slate-900">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-slate-500">{{ auth()->user()->email }}</p>
                        </div>
                    </div>
                    <a href="{{ route('profile.edit') }}" 
                       class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-700 hover:bg-slate-50 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        <span>Profil Saya</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" 
                                class="flex items-center gap-3 w-full px-4 py-3 rounded-lg text-red-600 hover:bg-red-50 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                            </svg>
                            <span>Logout</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @endauth
</nav>
