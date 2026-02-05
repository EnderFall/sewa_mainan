<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Services\CartService;
use App\Services\OrderService;
use App\Models\ShippingAddress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function __construct(
        private CartService $cartService,
        private OrderService $orderService
    ) {
    }

    public function index()
    {
        $cart = $this->cartService->getCart();
        
        if (empty($cart)) {
            return redirect()->route('home')->with('error', 'Keranjang kosong');
        }

        $validation = $this->cartService->validateStock();
        if (!$validation['valid']) {
            return redirect()->route('cart.index')->with('error', 'Beberapa item di keranjang tidak tersedia');
        }

        $addresses = Auth::user()->shippingAddresses;
        $total = $this->cartService->getTotal();

        return view('customer.checkout.index', compact('cart', 'addresses', 'total'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'shipping_address_id' => 'required|exists:shipping_addresses,id',
            'notes' => 'nullable|string|max:500',
        ]);

        try {
            DB::beginTransaction();

            $cartData = $this->cartService->prepareForOrder();
            $cartData['notes'] = $request->notes;

            $order = $this->orderService->createOrder(
                Auth::user(),
                $cartData,
                $request->shipping_address_id
            );

            $this->cartService->clear();

            DB::commit();

            return redirect()->route('orders.show', $order)
                ->with('success', 'Pesanan berhasil dibuat. Silakan lakukan pembayaran.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal membuat pesanan: ' . $e->getMessage());
        }
    }
}
