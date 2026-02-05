<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use App\Models\Order;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ShipmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Shipment::with('order.user');

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('tracking_number', 'like', '%' . $request->search . '%')
                  ->orWhere('courier', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $shipments = $query->latest()->paginate(20);

        return view('admin.shipments.index', compact('shipments'));
    }

    public function create()
    {
        $orders = Order::whereIn('status', ['paid', 'processing'])
            ->whereDoesntHave('shipment')
            ->with('user')
            ->get();
        return view('admin.shipments.create', compact('orders'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'courier' => 'required|string|max:100',
            'tracking_number' => 'required|string|max:100|unique:shipments',
            'shipping_cost' => 'required|numeric|min:0',
            'estimated_delivery' => 'nullable|date|after:today',
            'notes' => 'nullable|string',
        ]);

        $validated['status'] = 'pending';
        $validated['shipped_at'] = now();

        $shipment = Shipment::create($validated);

        // Update order status
        $shipment->order->update(['status' => 'shipped']);

        ActivityLog::log('create_shipment', "Membuat pengiriman untuk Order #{$shipment->order->order_number}", $shipment);

        return redirect()->route('admin.shipments.index')
            ->with('success', 'Pengiriman berhasil ditambahkan!');
    }

    public function show(Shipment $shipment)
    {
        $shipment->load('order.user', 'order.items.toy');
        return view('admin.shipments.show', compact('shipment'));
    }

    public function edit(Shipment $shipment)
    {
        return view('admin.shipments.edit', compact('shipment'));
    }

    public function update(Request $request, Shipment $shipment)
    {
        $validated = $request->validate([
            'courier' => 'required|string|max:100',
            'tracking_number' => 'required|string|max:100|unique:shipments,tracking_number,' . $shipment->id,
            'shipping_cost' => 'required|numeric|min:0',
            'status' => 'required|in:pending,in_transit,delivered,returned,cancelled',
            'estimated_delivery' => 'nullable|date',
            'delivered_at' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        $shipment->update($validated);

        // Update order status if delivered
        if ($validated['status'] === 'delivered' && !$shipment->order->status === 'active') {
            $shipment->order->update(['status' => 'active']);
        }

        ActivityLog::log('update_shipment', "Mengupdate pengiriman #{$shipment->tracking_number}", $shipment);

        return redirect()->route('admin.shipments.index')
            ->with('success', 'Pengiriman berhasil diupdate!');
    }

    public function updateStatus(Request $request, Shipment $shipment)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,in_transit,delivered,returned,cancelled',
            'notes' => 'nullable|string',
        ]);

        $oldStatus = $shipment->status;
        $shipment->update($validated);

        if ($validated['status'] === 'delivered') {
            $shipment->update(['delivered_at' => now()]);
            $shipment->order->update(['status' => 'active']);
        }

        ActivityLog::log(
            'update_shipment_status',
            "Mengubah status pengiriman dari {$oldStatus} ke {$validated['status']}",
            $shipment
        );

        return redirect()->back()
            ->with('success', 'Status pengiriman berhasil diupdate!');
    }
}
