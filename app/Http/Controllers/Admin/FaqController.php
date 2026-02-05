<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    public function index()
    {
        $faqs = Faq::latest()->paginate(20);
        $archivedFaqs = Faq::onlyTrashed()->latest('deleted_at')->paginate(20);
        return view('admin.faqs.index', compact('faqs', 'archivedFaqs'));
    }

    public function create()
    {
        return view('admin.faqs.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'question' => 'required|string|max:500',
            'answer' => 'required|string',
            'category' => 'nullable|string|max:100',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');
        
        $faq = Faq::create($validated);

        ActivityLog::log('create_faq', "Membuat FAQ: {$faq->question}", $faq);

        return redirect()->route('admin.faqs.index')
            ->with('success', 'FAQ berhasil ditambahkan!');
    }

    public function show(Faq $faq)
    {
        return view('admin.faqs.show', compact('faq'));
    }

    public function edit(Faq $faq)
    {
        return view('admin.faqs.edit', compact('faq'));
    }

    public function update(Request $request, Faq $faq)
    {
        $validated = $request->validate([
            'question' => 'required|string|max:500',
            'answer' => 'required|string',
            'category' => 'nullable|string|max:100',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');
        
        $faq->update($validated);

        ActivityLog::log('update_faq', "Mengupdate FAQ: {$faq->question}", $faq);

        return redirect()->route('admin.faqs.index')
            ->with('success', 'FAQ berhasil diupdate!');
    }

    public function destroy(Faq $faq)
    {
        $question = $faq->question;
        $faq->delete();

        ActivityLog::log('delete_faq', "Menghapus FAQ: {$question}", $faq);

        return redirect()->route('admin.faqs.index')
            ->with('success', 'FAQ berhasil dihapus!');
    }

    public function restore($id)
    {
        $faq = Faq::onlyTrashed()->findOrFail($id);
        $faq->restore();

        ActivityLog::log('restore_faq', "Memulihkan FAQ: {$faq->question}", $faq);

        return redirect()->route('admin.faqs.index')
            ->with('success', 'FAQ berhasil dipulihkan!');
    }

    public function forceDestroy($id)
    {
        $faq = Faq::onlyTrashed()->findOrFail($id);
        $question = $faq->question;
        $faq->forceDelete();

        ActivityLog::log('force_delete_faq', "Menghapus permanen FAQ: {$question}");

        return redirect()->route('admin.faqs.index')
            ->with('success', 'FAQ berhasil dihapus permanen!');
    }
}
