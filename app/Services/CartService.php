<?php

namespace App\Services;

use App\Models\Toy;
use App\Models\RentalPackage;
use Carbon\Carbon;

class CartService
{
    private $sessionKey = 'cart';

    /**
     * Get cart items from session
     */
    public function getCart()
    {
        return session()->get($this->sessionKey, []);
    }

    /**
     * Add item to cart
     */
    public function add($itemId, $type, $quantity, $durationType, $durationValue, $startDate)
    {
        $cart = $this->getCart();

        // Generate unique cart key
        $key = $type . '_' . $itemId;

        // Get item details
        if ($type === 'toy') {
            $item = Toy::findOrFail($itemId);
            $price = $this->calculatePrice($item->base_rental_price, $durationType, $durationValue);
            
            $cartItem = [
                'id' => $item->id,
                'type' => 'toy',
                'name' => $item->name,
                'image' => $item->image_path,
                'base_price' => $item->base_rental_price,
                'unit_price' => $price,
                'quantity' => $quantity,
                'duration_type' => $durationType,
                'duration_value' => $durationValue,
                'start_date' => $startDate,
                'end_date' => $this->calculateEndDate($startDate, $durationType, $durationValue),
                'subtotal' => $price * $quantity,
            ];
        } else {
            $item = RentalPackage::with('packageItems.toy')->findOrFail($itemId);
            $price = $item->price;
            
            $cartItem = [
                'id' => $item->id,
                'type' => 'package',
                'name' => $item->name,
                'image' => $item->image_path,
                'base_price' => $item->price,
                'unit_price' => $price,
                'quantity' => $quantity,
                'duration_type' => $item->duration_type,
                'duration_value' => $item->duration_value,
                'start_date' => $startDate,
                'end_date' => $this->calculateEndDate($startDate, $item->duration_type, $item->duration_value),
                'subtotal' => $price * $quantity,
                'items' => $item->packageItems->map(function ($pi) {
                    return [
                        'toy_name' => $pi->toy->name,
                        'quantity' => $pi->quantity,
                    ];
                })->toArray(),
            ];
        }

        $cart[$key] = $cartItem;
        session()->put($this->sessionKey, $cart);

        return $cartItem;
    }

    /**
     * Update cart item quantity
     */
    public function update($key, $quantity)
    {
        $cart = $this->getCart();
        
        if (isset($cart[$key])) {
            $cart[$key]['quantity'] = $quantity;
            $cart[$key]['subtotal'] = $cart[$key]['unit_price'] * $quantity;
            session()->put($this->sessionKey, $cart);
        }

        return $cart[$key] ?? null;
    }

    /**
     * Remove item from cart
     */
    public function remove($key)
    {
        $cart = $this->getCart();
        unset($cart[$key]);
        session()->put($this->sessionKey, $cart);
    }

    /**
     * Clear cart
     */
    public function clear()
    {
        session()->forget($this->sessionKey);
    }

    /**
     * Get cart total
     */
    public function getTotal()
    {
        $cart = $this->getCart();
        return array_sum(array_column($cart, 'subtotal'));
    }

    /**
     * Get cart count
     */
    public function getCount()
    {
        return count($this->getCart());
    }

    /**
     * Calculate rental price based on duration
     */
    private function calculatePrice($basePrice, $durationType, $durationValue)
    {
        $multiplier = match($durationType) {
            'daily' => $durationValue,
            'weekly' => $durationValue * 7,
            'monthly' => $durationValue * 30,
            default => $durationValue,
        };

        return $basePrice * $multiplier;
    }

    /**
     * Calculate end date
     */
    private function calculateEndDate($startDate, $durationType, $durationValue)
    {
        $start = Carbon::parse($startDate);

        return match($durationType) {
            'daily' => $start->addDays($durationValue),
            'weekly' => $start->addWeeks($durationValue),
            'monthly' => $start->addMonths($durationValue),
            default => $start->addDays($durationValue),
        };
    }

    /**
     * Validate cart items stock availability
     */
    public function validateStock()
    {
        $cart = $this->getCart();
        $errors = [];

        foreach ($cart as $key => $item) {
            if ($item['type'] === 'toy') {
                $toy = Toy::find($item['id']);
                if (!$toy || $toy->stock_available < $item['quantity']) {
                    $errors[$key] = "Stok {$item['name']} tidak mencukupi";
                }
            } elseif ($item['type'] === 'package') {
                $package = RentalPackage::with('packageItems.toy')->find($item['id']);
                foreach ($package->packageItems as $packageItem) {
                    $requiredQty = $packageItem->quantity * $item['quantity'];
                    if ($packageItem->toy->stock_available < $requiredQty) {
                        $errors[$key] = "Stok untuk paket {$item['name']} tidak mencukupi";
                        break;
                    }
                }
            }
        }

        return [
            'valid' => empty($errors),
            'errors' => $errors,
        ];
    }

    /**
     * Prepare cart data for order creation
     */
    public function prepareForOrder()
    {
        $cart = $this->getCart();
        $items = [];

        foreach ($cart as $item) {
            $items[] = [
                'toy_id' => $item['type'] === 'toy' ? $item['id'] : null,
                'package_id' => $item['type'] === 'package' ? $item['id'] : null,
                'type' => $item['type'],
                'name' => $item['name'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'duration_type' => $item['duration_type'],
                'duration_value' => $item['duration_value'],
            ];
        }

        // Get earliest start date and latest end date
        $startDates = array_column($cart, 'start_date');
        $endDates = array_column($cart, 'end_date');

        return [
            'items' => $items,
            'subtotal' => $this->getTotal(),
            'discount' => 0,
            'total' => $this->getTotal(),
            'start_date' => min($startDates),
            'end_date' => max($endDates),
        ];
    }
}
