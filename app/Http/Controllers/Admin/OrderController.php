<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use App\Services\PaymentService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(
        private OrderService $orderService,
        private PaymentService $paymentService
    ) {
    }

    public function index(Request $request)
    {
        $query = Order::with(['user', 'payment'])
            ->latest();

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('order_number', 'like', "%{$request->search}%")
                  ->orWhereHas('user', function ($q) use ($request) {
                      $q->where('name', 'like', "%{$request->search}%");
                  });
            });
        }

        $orders = $query->paginate(20);

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load([
            'user',
            'items.toy',
            'items.rentalPackage',
            'payment',
            'shipment',
            'shippingAddress',
            'return'
        ]);

        return view('admin.orders.show', compact('order'));
    }

    public function create()
    {
        $users = \App\Models\User::role('customer')->get();
        $toys = \App\Models\Toy::active()->available()->get();
        $packages = \App\Models\RentalPackage::active()->get();
        
        return view('admin.orders.create', compact('users', 'toys', 'packages'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'rental_start_date' => 'required|date|after:today',
            'rental_duration_days' => 'required|integer|min:1',
            'items' => 'required|array|min:1',
            'items.*.toy_id' => 'nullable|exists:toys,id',
            'items.*.package_id' => 'nullable|exists:rental_packages,id',
            'items.*.quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string',
        ]);

        try {
            $order = $this->orderService->createAdminOrder($request->all());
            
            return redirect()->route('admin.orders.show', $order)
                ->with('success', 'Pesanan berhasil dibuat');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function edit(Order $order)
    {
        $order->load('user', 'items');
        $users = \App\Models\User::role('customer')->get();
        $toys = \App\Models\Toy::active()->available()->get();
        $packages = \App\Models\RentalPackage::active()->get();
        
        return view('admin.orders.edit', compact('order', 'users', 'toys', 'packages'));
    }

    public function update(Request $request, Order $order)
    {
        // Only allow editing pending orders
        if ($order->status->value !== 'pending') {
            return back()->with('error', 'Hanya pesanan dengan status pending yang dapat diedit');
        }

        $request->validate([
            'user_id' => 'required|exists:users,id',
            'rental_start_date' => 'required|date',
            'rental_duration_days' => 'required|integer|min:1',
            'items' => 'required|array|min:1',
            'items.*.toy_id' => 'nullable|exists:toys,id',
            'items.*.package_id' => 'nullable|exists:rental_packages,id',
            'items.*.quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string',
        ]);

        try {
            // Calculate new rental end date and duration
            $rentalStartDate = \Carbon\Carbon::parse($request->rental_start_date);
            $rentalEndDate = $rentalStartDate->copy()->addDays($request->rental_duration_days);

            // Recalculate totals with new items
            $subtotal = 0;
            $newItems = [];

            foreach ($request->items as $index => $item) {
                if ($item['toy_id']) {
                    $toy = \App\Models\Toy::find($item['toy_id']);
                    if (!$toy) {
                        throw new \Exception("Mainan dengan ID {$item['toy_id']} tidak ditemukan");
                    }
                    $unitPrice = $toy->base_rental_price * $request->rental_duration_days;
                    $itemSubtotal = $unitPrice * $item['quantity'];
                    $subtotal += $itemSubtotal;
                    
                    $newItems[] = [
                        'toy_id' => $toy->id,
                        'rental_package_id' => null,
                        'item_type' => 'toy',
                        'item_name' => $toy->name,
                        'quantity' => $item['quantity'],
                        'unit_price' => $unitPrice,
                        'subtotal' => $itemSubtotal,
                        'duration_type' => 'days',
                        'duration_value' => $request->rental_duration_days,
                    ];
                } elseif ($item['package_id']) {
                    $package = \App\Models\RentalPackage::find($item['package_id']);
                    if (!$package) {
                        throw new \Exception("Paket dengan ID {$item['package_id']} tidak ditemukan");
                    }
                    $unitPrice = $package->price * $request->rental_duration_days;
                    $itemSubtotal = $unitPrice * $item['quantity'];
                    $subtotal += $itemSubtotal;
                    
                    $newItems[] = [
                        'toy_id' => null,
                        'rental_package_id' => $package->id,
                        'item_type' => 'package',
                        'item_name' => $package->name,
                        'quantity' => $item['quantity'],
                        'unit_price' => $unitPrice,
                        'subtotal' => $itemSubtotal,
                        'duration_type' => 'days',
                        'duration_value' => $request->rental_duration_days,
                    ];
                }
            }

            // Delete existing items
            $order->items()->delete();
            
            // Add new items
            foreach ($newItems as $itemData) {
                \App\Models\OrderItem::create(array_merge(['order_id' => $order->id], $itemData));
            }
            
            // Update order
            $order->update([
                'user_id' => $request->user_id,
                'rental_start_date' => $rentalStartDate,
                'rental_end_date' => $rentalEndDate,
                'subtotal' => $subtotal,
                'total' => $subtotal,
                'notes' => $request->notes,
            ]);

            return redirect()->route('admin.orders.show', $order)
                ->with('success', 'Pesanan berhasil diupdate');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function destroy(Order $order)
    {
        // Only allow deleting pending orders
        if ($order->status->value !== 'pending') {
            return back()->with('error', 'Hanya pesanan dengan status pending yang dapat dihapus');
        }

        try {
            $orderNumber = $order->order_number;
            $order->delete();
            
            return redirect()->route('admin.orders.index')
                ->with('success', "Pesanan {$orderNumber} berhasil dihapus");
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus pesanan: ' . $e->getMessage());
        }
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|string',
            'notes' => 'nullable|string|max:500',
        ]);

        $this->orderService->updateStatus($order, $request->status, $request->notes);

        return back()->with('success', 'Status order berhasil diupdate');
    }

    public function verifyPayment(Order $order)
    {
        if (!$order->payment) {
            return back()->with('error', 'Order belum memiliki pembayaran');
        }

        try {
            $this->paymentService->verifyPayment($order->payment, $order);
            return back()->with('success', 'Pembayaran berhasil diverifikasi');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal verifikasi pembayaran: ' . $e->getMessage());
        }
    }

    public function rejectPayment(Request $request, Order $order)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);

        if (!$order->payment) {
            return back()->with('error', 'Order belum memiliki pembayaran');
        }

        $this->paymentService->rejectPayment($order->payment, $order, $request->rejection_reason);

        return back()->with('success', 'Pembayaran ditolak');
    }
}
