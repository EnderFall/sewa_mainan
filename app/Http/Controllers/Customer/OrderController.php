<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class OrderController extends Controller
{
    use AuthorizesRequests;

    public function __construct(private PaymentService $paymentService)
    {
    }

    public function index()
    {
        /** @var User $user */
        $user = Auth::user();
        $orders = $user->orders()
            ->with(['items', 'payment', 'shipment'])
            ->latest()
            ->paginate(10);

        return view('customer.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $this->authorize('view', $order);
        
        $order->load([
            'items.toy',
            'items.rentalPackage',
            'payment',
            'shipment',
            'shippingAddress',
            'return'
        ]);

        return view('customer.orders.show', compact('order'));
    }

    public function cancel(Order $order)
    {
        $this->authorize('cancel', $order);

        $order->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
        ]);

        \App\Models\ActivityLog::log(
            'cancel_order',
            "Customer membatalkan order {$order->order_number}",
            $order
        );

        return redirect()->route('orders.index')
            ->with('success', 'Pesanan berhasil dibatalkan');
    }

    public function uploadPayment(Request $request, Order $order)
    {
        $this->authorize('view', $order);

        $request->validate([
            'payment_proof' => 'required|image|max:2048',
            'notes' => 'nullable|string|max:500',
        ]);

        try {
            $this->paymentService->uploadProof(
                $order,
                $request->file('payment_proof'),
                $request->notes
            );

            return redirect()->route('orders.show', $order)
                ->with('success', 'Bukti pembayaran berhasil diupload. Menunggu verifikasi.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal upload bukti pembayaran: ' . $e->getMessage());
        }
    }

    public function invoice(Order $order)
    {
        $this->authorize('view', $order);
        
        $order->load(['items', 'user', 'shippingAddress']);
        
        $pdf = Pdf::loadView('customer.orders.invoice', compact('order'));
        return $pdf->download("invoice-{$order->order_number}.pdf");
    }
}
