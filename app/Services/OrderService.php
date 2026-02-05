<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Toy;
use App\Models\RentalPackage;
use App\Enums\OrderStatus;
use Illuminate\Support\Facades\DB;

class OrderService
{
    /**
     * Create new order from cart data
     */
    public function createOrder($user, $cartData, $shippingAddressId)
    {
        return DB::transaction(function () use ($user, $cartData, $shippingAddressId) {
            // Generate order number
            $orderNumber = 'ORD-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));

            // Calculate totals
            $subtotal = 0;
            foreach ($cartData['items'] as $item) {
                $subtotal += $item['unit_price'] * $item['quantity'];
            }

            $discount = $cartData['discount'] ?? 0;
            $total = $subtotal - $discount;

            // Create order
            $order = Order::create([
                'order_number' => $orderNumber,
                'user_id' => $user->id,
                'shipping_address_id' => $shippingAddressId,
                'status' => OrderStatus::PENDING,
                'subtotal' => $subtotal,
                'discount' => $discount,
                'total' => $total,
                'rental_start_date' => $cartData['start_date'],
                'rental_end_date' => $cartData['end_date'],
                'notes' => $cartData['notes'] ?? null,
            ]);

            // Create order items
            foreach ($cartData['items'] as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'toy_id' => $item['toy_id'] ?? null,
                    'rental_package_id' => $item['package_id'] ?? null,
                    'item_type' => $item['type'], // 'toy' or 'package'
                    'item_name' => $item['name'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'subtotal' => $item['unit_price'] * $item['quantity'],
                    'duration_type' => $item['duration_type'],
                    'duration_value' => $item['duration_value'],
                ]);
            }

            // Log activity
            \App\Models\ActivityLog::log(
                'create_order',
                "Membuat order baru: {$orderNumber}",
                $order
            );

            return $order;
        });
    }

    /**
     * Create order from admin panel
     */
    public function createAdminOrder($data)
    {
        return DB::transaction(function () use ($data) {
            // Generate order number
            $orderNumber = 'ORD-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));

            // Calculate rental end date
            $rentalStartDate = \Carbon\Carbon::parse($data['rental_start_date']);
            $rentalEndDate = $rentalStartDate->copy()->addDays($data['rental_duration_days']);

            // Calculate totals (we'll compute based on items)
            $subtotal = 0;
            $items = [];

            foreach ($data['items'] as $item) {
                if ($item['toy_id']) {
                    $toy = Toy::find($item['toy_id']);
                    if (!$toy) {
                        throw new \Exception("Mainan dengan ID {$item['toy_id']} tidak ditemukan");
                    }
                    if ($toy->stock_available < $item['quantity']) {
                        throw new \Exception("Stok mainan {$toy->name} tidak cukup");
                    }
                    $unitPrice = $toy->base_rental_price * $data['rental_duration_days'];
                    $itemSubtotal = $unitPrice * $item['quantity'];
                    $subtotal += $itemSubtotal;
                    
                    $items[] = [
                        'toy_id' => $toy->id,
                        'rental_package_id' => null,
                        'item_type' => 'toy',
                        'item_name' => $toy->name,
                        'quantity' => $item['quantity'],
                        'unit_price' => $unitPrice,
                        'subtotal' => $itemSubtotal,
                        'duration_type' => 'days',
                        'duration_value' => $data['rental_duration_days'],
                    ];
                } elseif ($item['package_id']) {
                    $package = RentalPackage::find($item['package_id']);
                    if (!$package) {
                        throw new \Exception("Paket dengan ID {$item['package_id']} tidak ditemukan");
                    }
                    // Use price field from package
                    $unitPrice = $package->price * $data['rental_duration_days'];
                    $itemSubtotal = $unitPrice * $item['quantity'];
                    $subtotal += $itemSubtotal;
                    
                    $items[] = [
                        'toy_id' => null,
                        'rental_package_id' => $package->id,
                        'item_type' => 'package',
                        'item_name' => $package->name,
                        'quantity' => $item['quantity'],
                        'unit_price' => $unitPrice,
                        'subtotal' => $itemSubtotal,
                        'duration_type' => 'days',
                        'duration_value' => $data['rental_duration_days'],
                    ];
                }
            }

            if (empty($items)) {
                throw new \Exception("Minimal harus ada satu item dalam pesanan");
            }

            // Create order
            $order = Order::create([
                'order_number' => $orderNumber,
                'user_id' => $data['user_id'],
                'status' => OrderStatus::PENDING,
                'subtotal' => $subtotal,
                'discount' => 0,
                'total' => $subtotal,
                'rental_start_date' => $rentalStartDate,
                'rental_end_date' => $rentalEndDate,
                'notes' => $data['notes'] ?? null,
            ]);

            // Create order items
            foreach ($items as $item) {
                OrderItem::create(array_merge(['order_id' => $order->id], $item));
            }

            // Log activity
            \App\Models\ActivityLog::log(
                'create_order_admin',
                "Admin membuat order baru: {$orderNumber}",
                $order
            );

            return $order;
        });
    }

    /**
     * Update order status
     */
    public function updateStatus(Order $order, $status, $userId = null)
    {
        $oldStatus = $order->status;

        $order->update(['status' => $status]);

        // Decrease stock when paid
        if ($status == OrderStatus::PAID && $oldStatus != OrderStatus::PAID) {
            $this->decreaseStock($order);
            $order->update(['paid_at' => now()]);
        }

        // Increase stock when completed
        if ($status == OrderStatus::COMPLETED && $oldStatus != OrderStatus::COMPLETED) {
            $this->increaseStock($order);
        }

        // Send notification to customer
        $this->notifyCustomer($order, $status);

        // Log activity
        \App\Models\ActivityLog::log(
            'update_order_status',
            "Mengubah status order {$order->order_number} dari {$oldStatus} ke {$status}",
            $order
        );

        return $order;
    }

    /**
     * Cancel order
     */
    public function cancelOrder(Order $order, $reason = null)
    {
        if ($order->status == OrderStatus::PAID) {
            // Increase stock back if already paid
            $this->increaseStock($order);
        }

        $order->update([
            'status' => OrderStatus::CANCELLED,
            'cancelled_at' => now(),
            'notes' => $reason,
        ]);

        $this->notifyCustomer($order, OrderStatus::CANCELLED);

        return $order;
    }

    /**
     * Decrease toy stock
     */
    private function decreaseStock(Order $order)
    {
        foreach ($order->items as $item) {
            if ($item->toy_id) {
                $toy = Toy::lockForUpdate()->find($item->toy_id);
                
                if ($toy && $toy->stock_available >= $item->quantity) {
                    $toy->decrement('stock_available', $item->quantity);
                } else {
                    throw new \Exception("Stok tidak mencukupi untuk {$item->item_name}");
                }
            } elseif ($item->rental_package_id) {
                // Decrease stock for each toy in package
                $package = RentalPackage::with('packageItems.toy')->find($item->rental_package_id);
                foreach ($package->packageItems as $packageItem) {
                    $toy = $packageItem->toy;
                    $requiredQty = $packageItem->quantity * $item->quantity;
                    
                    $toy = Toy::lockForUpdate()->find($toy->id);
                    if ($toy && $toy->stock_available >= $requiredQty) {
                        $toy->decrement('stock_available', $requiredQty);
                    } else {
                        throw new \Exception("Stok tidak mencukupi untuk {$toy->name}");
                    }
                }
            }
        }
    }

    /**
     * Increase toy stock
     */
    private function increaseStock(Order $order)
    {
        foreach ($order->items as $item) {
            if ($item->toy_id) {
                $toy = Toy::find($item->toy_id);
                if ($toy) {
                    $toy->increment('stock_available', $item->quantity);
                }
            } elseif ($item->rental_package_id) {
                $package = RentalPackage::with('packageItems.toy')->find($item->rental_package_id);
                foreach ($package->packageItems as $packageItem) {
                    $toy = $packageItem->toy;
                    $returnQty = $packageItem->quantity * $item->quantity;
                    $toy->increment('stock_available', $returnQty);
                }
            }
        }
    }

    /**
     * Send notification to customer
     */
    private function notifyCustomer(Order $order, $status)
    {
        $messages = [
            OrderStatus::PAID => 'Pembayaran Anda telah diverifikasi',
            OrderStatus::PROCESSING => 'Pesanan Anda sedang diproses',
            OrderStatus::SHIPPED => 'Pesanan Anda sudah dikirim',
            OrderStatus::ACTIVE => 'Mainan sudah sampai, selamat bermain!',
            OrderStatus::COMPLETED => 'Pesanan selesai. Terima kasih!',
            OrderStatus::CANCELLED => 'Pesanan dibatalkan',
        ];

        \App\Models\Notification::create([
            'user_id' => $order->user_id,
            'type' => 'order_status',
            'title' => 'Update Status Pesanan',
            'message' => $messages[$status] ?? "Status pesanan berubah menjadi {$status}",
            'data' => [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'status' => $status,
            ],
        ]);
    }
}
