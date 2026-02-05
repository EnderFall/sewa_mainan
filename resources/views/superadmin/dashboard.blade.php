@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <h1 class="text-3xl font-bold mb-6">Superadmin Dashboard</h1>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Trash Management -->
                    <div class="bg-gradient-to-br from-red-50 to-red-100 rounded-lg p-6 border border-red-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-lg font-semibold text-red-900 mb-2">Trash Management</h3>
                                <p class="text-sm text-red-700 mb-4">Restore or permanently delete soft-deleted items</p>
                                <a href="{{ route('superadmin.trash.index') }}" class="inline-block bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 transition">
                                    Open Trash
                                </a>
                            </div>
                            <div class="text-4xl">🗑️</div>
                        </div>
                    </div>

                    <!-- Database Management -->
                    <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-lg p-6 border border-blue-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-lg font-semibold text-blue-900 mb-2">Database Management</h3>
                                <p class="text-sm text-blue-700 mb-4">Export or import database backups</p>
                                <a href="{{ route('superadmin.database.index') }}" class="inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
                                    Manage Database
                                </a>
                            </div>
                            <div class="text-4xl">💾</div>
                        </div>
                    </div>
                </div>

                <div class="mt-8 bg-gray-50 rounded-lg p-6">
                    <h3 class="text-lg font-semibold mb-4">Superadmin Features</h3>
                    <ul class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                        <li class="flex items-start">
                            <span class="text-green-500 mr-2">✓</span>
                            <span>View and restore deleted toys, categories, orders, and users</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-green-500 mr-2">✓</span>
                            <span>Permanently delete items from trash</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-green-500 mr-2">✓</span>
                            <span>Export database to SQL file</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-green-500 mr-2">✓</span>
                            <span>Import database from SQL file</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-green-500 mr-2">✓</span>
                            <span>Full access to all system features</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-green-500 mr-2">✓</span>
                            <span>60 permissions across all modules</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
