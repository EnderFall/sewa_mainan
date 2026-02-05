@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <h1 class="text-3xl font-bold mb-6">Database Management</h1>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Export Database -->
                    <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-lg p-6 border border-green-200">
                        <div class="flex items-start justify-between mb-4">
                            <div>
                                <h3 class="text-lg font-semibold text-green-900 mb-2">Export Database</h3>
                                <p class="text-sm text-green-700 mb-4">Download SQL backup of entire database</p>
                            </div>
                            <div class="text-3xl">📥</div>
                        </div>
                        <form action="{{ route('superadmin.database.export') }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition font-semibold">
                                Download Backup
                            </button>
                        </form>
                    </div>

                    <!-- Import Database -->
                    <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-lg p-6 border border-blue-200">
                        <div class="flex items-start justify-between mb-4">
                            <div>
                                <h3 class="text-lg font-semibold text-blue-900 mb-2">Import Database</h3>
                                <p class="text-sm text-blue-700 mb-4">Restore database from SQL backup file</p>
                            </div>
                            <div class="text-3xl">📤</div>
                        </div>
                        <a href="{{ route('superadmin.database.import.form') }}" class="block w-full bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition font-semibold text-center">
                            Upload Backup
                        </a>
                    </div>

                    <!-- Refresh Database -->
                    <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-lg p-6 border border-purple-200">
                        <div class="flex items-start justify-between mb-4">
                            <div>
                                <h3 class="text-lg font-semibold text-purple-900 mb-2">Refresh Database</h3>
                                <p class="text-sm text-purple-700 mb-4">Reset database and run fresh migrations + seeders</p>
                            </div>
                            <div class="text-3xl">🔄</div>
                        </div>
                        <form action="{{ route('superadmin.database.migrate-refresh') }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700 transition font-semibold" onclick="return confirm('This will reset the entire database. Continue?')">
                                Refresh Database
                            </button>
                        </form>
                    </div>

                    <!-- Database Info -->
                    <div class="bg-gradient-to-br from-gray-50 to-gray-100 rounded-lg p-6 border border-gray-200">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Database Info</h3>
                            <div class="space-y-2 text-sm">
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Host:</span>
                                    <span class="font-mono">{{ config('database.connections.mysql.host') }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Database:</span>
                                    <span class="font-mono">{{ config('database.connections.mysql.database') }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">User:</span>
                                    <span class="font-mono">{{ config('database.connections.mysql.username') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-8 bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                    <h4 class="font-semibold text-yellow-900 mb-2">⚠️ Important Notes</h4>
                    <ul class="text-sm text-yellow-800 space-y-1 ml-4 list-disc">
                        <li>Always backup before refreshing the database</li>
                        <li>Importing will overwrite existing data</li>
                        <li>Refreshing will delete all current data and reset to initial state</li>
                        <li>Maximum file size for import: 100MB</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
