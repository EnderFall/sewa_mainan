@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <a href="{{ route('superadmin.trash.index') }}" class="text-blue-600 hover:text-blue-800 mb-4 inline-block">← Back</a>
                <h1 class="text-3xl font-bold mb-6">Deleted Users</h1>

                @if($users->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="px-4 py-3 text-left">Name</th>
                                    <th class="px-4 py-3 text-left">Email</th>
                                    <th class="px-4 py-3 text-left">Role</th>
                                    <th class="px-4 py-3 text-left">Phone</th>
                                    <th class="px-4 py-3 text-left">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($users as $user)
                                    <tr class="border-b hover:bg-gray-50">
                                        <td class="px-4 py-3">{{ $user->name }}</td>
                                        <td class="px-4 py-3">{{ $user->email }}</td>
                                        <td class="px-4 py-3"><span class="px-2 py-1 bg-blue-100 text-blue-800 rounded text-xs">{{ $user->roles->first()?->name ?? 'N/A' }}</span></td>
                                        <td class="px-4 py-3">{{ $user->phone }}</td>
                                        <td class="px-4 py-3">
                                            <form action="{{ route('superadmin.trash.restore.user', $user->id) }}" method="POST" style="display:inline">
                                                @csrf
                                                <button type="submit" class="bg-green-500 text-white px-3 py-1 rounded text-sm hover:bg-green-600">Restore</button>
                                            </form>
                                            <form action="{{ route('superadmin.trash.force-delete.user', $user->id) }}" method="POST" style="display:inline">
                                                @csrf
                                                <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded text-sm hover:bg-red-700" onclick="return confirm('Permanently delete?')">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    {{ $users->links() }}
                @else
                    <p class="text-gray-500 text-center py-8">No deleted users found</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
