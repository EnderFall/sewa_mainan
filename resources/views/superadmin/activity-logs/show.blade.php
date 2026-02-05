<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-2xl font-bold text-slate-900">
                Activity Log Details
            </h2>
            <a href="{{ route('superadmin.activity-logs.index') }}" 
                class="px-4 py-2 bg-slate-200 text-slate-700 rounded-lg hover:bg-slate-300 transition">
                <i class="fas fa-arrow-left mr-2"></i>Back to Logs
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="p-6">
                    {{-- Basic Info --}}
                    <div class="grid grid-cols-2 gap-6 mb-6 pb-6 border-b border-slate-200">
                        <div>
                            <label class="block text-sm font-medium text-slate-500 mb-1">Time</label>
                            <p class="text-lg font-semibold text-slate-900">
                                {{ $log->created_at->format('M d, Y H:i:s') }}
                            </p>
                            <p class="text-sm text-slate-500">
                                {{ $log->created_at->diffForHumans() }}
                            </p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-500 mb-1">Action</label>
                            <span class="inline-block px-3 py-1 text-sm font-medium rounded-full {{ 
                                str_contains($log->action, 'login') ? 'bg-green-100 text-green-800' :
                                (str_contains($log->action, 'logout') ? 'bg-gray-100 text-gray-800' :
                                (str_contains($log->action, 'delete') ? 'bg-red-100 text-red-800' :
                                (str_contains($log->action, 'create') ? 'bg-blue-100 text-blue-800' :
                                (str_contains($log->action, 'update') ? 'bg-yellow-100 text-yellow-800' : 
                                'bg-slate-100 text-slate-800'))))
                            }}">
                                {{ ucwords(str_replace('_', ' ', $log->action)) }}
                            </span>
                        </div>

                        @if($log->user)
                            <div>
                                <label class="block text-sm font-medium text-slate-500 mb-1">User</label>
                                <p class="font-semibold text-slate-900">{{ $log->user->name }}</p>
                                <p class="text-sm text-slate-500">{{ $log->user->email }}</p>
                            </div>
                        @endif

                        <div>
                            <label class="block text-sm font-medium text-slate-500 mb-1">IP Address</label>
                            <p class="font-mono text-slate-900">{{ $log->ip_address }}</p>
                        </div>
                    </div>

                    {{-- Description --}}
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-slate-500 mb-2">Description</label>
                        <p class="text-slate-900 bg-slate-50 rounded-lg p-4">
                            {{ $log->description }}
                        </p>
                    </div>

                    {{-- Model Info --}}
                    @if($log->model_type)
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-slate-500 mb-2">Related Model</label>
                            <div class="bg-slate-50 rounded-lg p-4">
                                <p class="text-sm text-slate-600">Type: <span class="font-mono text-slate-900">{{ class_basename($log->model_type) }}</span></p>
                                <p class="text-sm text-slate-600">ID: <span class="font-mono text-slate-900">{{ $log->model_id }}</span></p>
                            </div>
                        </div>
                    @endif

                    {{-- User Agent --}}
                    @if($log->user_agent)
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-slate-500 mb-2">User Agent</label>
                            <p class="text-sm text-slate-600 bg-slate-50 rounded-lg p-4 font-mono break-all">
                                {{ $log->user_agent }}
                            </p>
                        </div>
                    @endif

                    {{-- Properties --}}
                    @if($log->properties)
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-slate-500 mb-2">Additional Properties</label>
                            <div class="bg-slate-900 text-green-400 rounded-lg p-4 overflow-x-auto">
                                <pre class="text-xs font-mono">{{ json_encode($log->properties, JSON_PRETTY_PRINT) }}</pre>
                            </div>
                        </div>
                    @endif

                    {{-- Delete --}}
                    <div class="mt-6 pt-6 border-t border-slate-200">
                        <form method="POST" action="{{ route('superadmin.activity-logs.destroy', $log) }}" 
                            onsubmit="return confirm('Are you sure you want to delete this log entry?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                                <i class="fas fa-trash mr-2"></i>Delete Log Entry
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
