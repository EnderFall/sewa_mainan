@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <a href="{{ route('superadmin.database.index') }}" class="text-blue-600 hover:text-blue-800 mb-4 inline-block">← Back</a>
                <h1 class="text-3xl font-bold mb-6">Import Database</h1>

                <form action="{{ route('superadmin.database.import') }}" method="POST" enctype="multipart/form-data" class="max-w-md">
                    @csrf
                    
                    <div class="mb-6">
                        <label for="file" class="block text-sm font-medium text-gray-700 mb-2">
                            Select SQL File
                        </label>
                        <input type="file" name="file" id="file" accept=".sql" required class="block w-full text-sm text-gray-500
                            file:mr-4 file:py-2 file:px-4
                            file:rounded file:border-0
                            file:text-sm file:font-semibold
                            file:bg-blue-50 file:text-blue-700
                            hover:file:bg-blue-100">
                        @error('file')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-6 bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                        <h4 class="font-semibold text-yellow-900 mb-2">⚠️ Warning</h4>
                        <p class="text-sm text-yellow-800">
                            This will overwrite all existing database data. Make sure you have a backup before proceeding.
                        </p>
                    </div>

                    <button type="submit" class="w-full bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition font-semibold" onclick="return confirm('Are you sure? This will overwrite all database data.')">
                        Import Database
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
