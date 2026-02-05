@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <div class="flex justify-between items-center mb-6">
                    <h1 class="text-3xl font-bold">Trash Management</h1>
                    @if($totalTrashed > 0)
                        <form action="{{ route('superadmin.trash.empty') }}" method="POST" style="display:inline">
                            @csrf
                            <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700" onclick="return confirm('Empty entire trash?')">
                                Empty Trash
                            </button>
                        </form>
                    @endif
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                    <a href="{{ route('superadmin.trash.toys') }}" class="bg-gradient-to-br from-blue-50 to-blue-100 p-6 rounded border border-blue-200 hover:shadow-lg transition">
                        <div class="text-3xl mb-2">🧸</div>
                        <div class="text-sm text-gray-600">Toys</div>
                        <div class="text-2xl font-bold text-blue-600">{{ $trashedToys }}</div>
                    </a>

                    <a href="{{ route('superadmin.trash.categories') }}" class="bg-gradient-to-br from-green-50 to-green-100 p-6 rounded border border-green-200 hover:shadow-lg transition">
                        <div class="text-3xl mb-2">📁</div>
                        <div class="text-sm text-gray-600">Categories</div>
                        <div class="text-2xl font-bold text-green-600">{{ $trashedCategories }}</div>
                    </a>

                    <a href="{{ route('superadmin.trash.orders') }}" class="bg-gradient-to-br from-purple-50 to-purple-100 p-6 rounded border border-purple-200 hover:shadow-lg transition">
                        <div class="text-3xl mb-2">📦</div>
                        <div class="text-sm text-gray-600">Orders</div>
                        <div class="text-2xl font-bold text-purple-600">{{ $trashedOrders }}</div>
                    </a>

                    <a href="{{ route('superadmin.trash.users') }}" class="bg-gradient-to-br from-orange-50 to-orange-100 p-6 rounded border border-orange-200 hover:shadow-lg transition">
                        <div class="text-3xl mb-2">👤</div>
                        <div class="text-sm text-gray-600">Users</div>
                        <div class="text-2xl font-bold text-orange-600">{{ $trashedUsers }}</div>
                    </a>
                </div>

                @if($totalTrashed === 0)
                    <div class="text-center py-12">
                        <div class="text-5xl mb-4">✨</div>
                        <p class="text-gray-500 text-lg">Trash is empty!</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
