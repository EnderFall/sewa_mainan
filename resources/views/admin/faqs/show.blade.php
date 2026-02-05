@extends('layouts.app')

@section('title', 'Detail FAQ')

@section('content')
<div class="py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Detail FAQ</h1>
                <p class="mt-2 text-gray-600">ID: {{ $faq->id }}</p>
            </div>
            <a href="{{ route('admin.faqs.index') }}" class="text-indigo-600 hover:text-indigo-800">
                ← Kembali ke Daftar
            </a>
        </div>

        <!-- FAQ Content -->
        <div class="bg-white rounded-lg shadow-md p-8 mb-6">
            <div class="space-y-6">
                <!-- Category and Status -->
                <div class="flex items-center gap-4 pb-6 border-b border-gray-200">
                    <span class="px-3 py-1 text-sm font-semibold rounded-full bg-blue-100 text-blue-800">
                        {{ $faq->category ?? 'Umum' }}
                    </span>
                    @if($faq->is_active)
                    <span class="px-3 py-1 text-sm font-semibold rounded-full bg-green-100 text-green-800">
                        ✓ Aktif
                    </span>
                    @else
                    <span class="px-3 py-1 text-sm font-semibold rounded-full bg-gray-100 text-gray-800">
                        Nonaktif
                    </span>
                    @endif
                    <span class="ml-auto text-sm text-gray-500">
                        Urutan: {{ $faq->sort_order }}
                    </span>
                </div>

                <!-- Question -->
                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-2">Pertanyaan</label>
                    <h2 class="text-xl font-bold text-gray-900">{{ $faq->question }}</h2>
                </div>

                <!-- Answer -->
                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-2">Jawaban</label>
                    <div class="prose prose-lg max-w-none text-gray-900">
                        {!! nl2br(e($faq->answer)) !!}
                    </div>
                </div>

                <!-- Metadata -->
                <div class="pt-6 border-t border-gray-200">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                        <div>
                            <label class="font-medium text-gray-500">Dibuat pada</label>
                            <p class="text-gray-900">{{ $faq->created_at->format('d M Y, H:i') }}</p>
                        </div>
                        <div>
                            <label class="font-medium text-gray-500">Terakhir diupdate</label>
                            <p class="text-gray-900">{{ $faq->updated_at->format('d M Y, H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex gap-4">
            <a href="{{ route('admin.faqs.edit', $faq) }}" 
               class="flex-1 text-center px-6 py-3 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 font-medium">
                <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Edit FAQ
            </a>
            <form method="POST" action="{{ route('admin.faqs.destroy', $faq) }}" class="flex-1" onsubmit="return confirm('Yakin ingin menghapus FAQ ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="w-full px-6 py-3 bg-red-600 text-white rounded-md hover:bg-red-700 font-medium">
                    <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                    Hapus FAQ
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
