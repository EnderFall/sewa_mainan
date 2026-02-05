<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ToyReturn;
use App\Models\Order;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ReturnController extends Controller
{
    public function index(Request $request)
    {
        $query = ToyReturn::with('order.user');

        if ($request->filled('search')) {
            $query->whereHas('order', function($q) use ($request) {
                $q->where('order_number', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('status')) {
            $query->where('return_status', $request->status);
        }

        $returns = $query->latest()->paginate(20);

        return view('admin.returns.index', compact('returns'));
    }

    public function create()
    {
        $orders = Order::where('status', 'active')
            ->whereDoesntHave('returns')
            ->with('user')
            ->get();
        return view('admin.returns.create', compact('orders'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'return_date' => 'required|date',
            'condition' => 'required|in:good,damaged,missing_parts,lost',
            'damage_description' => 'nullable|string',
            'damage_fee' => 'nullable|numeric|min:0',
            'late_days' => 'nullable|integer|min:0',
            'late_fee' => 'nullable|numeric|min:0',
            'total_fee' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $validated['return_status'] = 'pending';
        $validated['received_by'] = auth()->id();

        $return = ToyReturn::create($validated);

        ActivityLog::log('create_return', "Membuat pengembalian untuk Order #{$return->order->order_number}", $return);

        return redirect()->route('admin.returns.index')
            ->with('success', 'Pengembalian berhasil ditambahkan!');
    }

    public function show(ToyReturn $return)
    {
        $return->load('order.user', 'order.items.toy', 'receivedBy');
        return view('admin.returns.show', compact('return'));
    }

    public function edit(ToyReturn $return)
    {
        return view('admin.returns.edit', compact('return'));
    }

    public function update(Request $request, ToyReturn $return)
    {
        $validated = $request->validate([
            'return_date' => 'required|date',
            'condition' => 'required|in:good,damaged,missing_parts,lost',
            'damage_description' => 'nullable|string',
            'damage_fee' => 'nullable|numeric|min:0',
            'late_days' => 'nullable|integer|min:0',
            'late_fee' => 'nullable|numeric|min:0',
            'total_fee' => 'nullable|numeric|min:0',
            'return_status' => 'required|in:pending,inspected,completed,refunded',
            'notes' => 'nullable|string',
        ]);

        $return->update($validated);

        // Update order status if completed
        if ($validated['return_status'] === 'completed') {
            $return->order->update(['status' => 'completed']);
            
            // Return toy stock
            foreach ($return->order->items as $item) {
                if ($item->toy) {
                    $item->toy->increment('stock_available', $item->quantity);
                }
            }
        }

        ActivityLog::log('update_return', "Mengupdate pengembalian #{$return->id}", $return);

        return redirect()->route('admin.returns.index')
            ->with('success', 'Pengembalian berhasil diupdate!');
    }

    public function updateStatus(Request $request, ToyReturn $return)
    {
        $validated = $request->validate([
            'return_status' => 'required|in:pending,inspected,completed,refunded',
            'notes' => 'nullable|string',
        ]);

        $oldStatus = $return->return_status;
        $return->update($validated);

        if ($validated['return_status'] === 'completed' && $oldStatus !== 'completed') {
            $return->order->update(['status' => 'completed']);
            
            // Return toy stock
            foreach ($return->order->items as $item) {
                if ($item->toy) {
                    $item->toy->increment('stock_available', $item->quantity);
                }
            }
        }

        ActivityLog::log(
            'update_return_status',
            "Mengubah status pengembalian dari {$oldStatus} ke {$validated['return_status']}",
            $return
        );

        return redirect()->back()
            ->with('success', 'Status pengembalian berhasil diupdate!');
    }
}
