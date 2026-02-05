<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(private CartService $cartService)
    {
    }

    public function index()
    {
        $cart = $this->cartService->getCart();
        $total = $this->cartService->getTotal();
        $validation = $this->cartService->validateStock();

        return view('customer.cart.index', compact('cart', 'total', 'validation'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'item_id' => 'required|integer',
            'type' => 'required|in:toy,package',
            'quantity' => 'required|integer|min:1',
            'duration_type' => 'required|in:daily,weekly,monthly',
            'duration_value' => 'required|integer|min:1',
            'start_date' => 'required|date|after_or_equal:today',
        ]);

        try {
            $this->cartService->add(
                $request->item_id,
                $request->type,
                $request->quantity,
                $request->duration_type,
                $request->duration_value,
                $request->start_date
            );

            return redirect()->route('cart.index')->with('success', 'Item berhasil ditambahkan ke keranjang');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menambahkan ke keranjang: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $key)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $this->cartService->update($key, $request->quantity);

        return redirect()->route('cart.index')->with('success', 'Keranjang berhasil diupdate');
    }

    public function remove($key)
    {
        $this->cartService->remove($key);
        return redirect()->route('cart.index')->with('success', 'Item berhasil dihapus dari keranjang');
    }

    public function clear()
    {
        $this->cartService->clear();
        return redirect()->route('cart.index')->with('success', 'Keranjang berhasil dikosongkan');
    }
}
