<?php

namespace App\Services;

use App\Models\Toy;
use App\Models\Notification;
use App\Models\User;

class StockService
{
    /**
     * Check and notify low stock toys
     */
    public function checkLowStock($threshold = 2)
    {
        $lowStockToys = Toy::where('stock_available', '<=', $threshold)
            ->where('is_active', true)
            ->get();

        foreach ($lowStockToys as $toy) {
            // Make sure $toy is Toy model, not stdClass
            if ($toy instanceof Toy) {
                $this->notifyAdmins($toy);
            }
        }

        return $lowStockToys;
    }

    /**
     * Check if toy has enough stock
     */
    public function hasStock(Toy $toy, $quantity)
    {
        return $toy->stock_available >= $quantity;
    }

    /**
     * Reserve stock for order (soft lock)
     */
    public function reserveStock(Toy $toy, $quantity)
    {
        if (!$this->hasStock($toy, $quantity)) {
            throw new \Exception("Stok {$toy->name} tidak mencukupi. Tersedia: {$toy->stock_available}");
        }

        return true;
    }

    /**
     * Get low stock report
     */
    public function getLowStockReport($threshold = 5)
    {
        return Toy::with('category')
            ->where('stock_available', '<=', $threshold)
            ->where('is_active', true)
            ->orderBy('stock_available', 'asc')
            ->get()
            ->map(function ($toy) {
                return [
                    'toy_id' => $toy->id,
                    'code' => $toy->code,
                    'name' => $toy->name,
                    'category' => $toy->category->name,
                    'stock_available' => $toy->stock_available,
                    'stock_total' => $toy->stock_total,
                    'stock_percentage' => round(($toy->stock_available / $toy->stock_total) * 100, 2),
                ];
            });
    }

    /**
     * Update stock
     */
    public function updateStock(Toy $toy, $newTotal)
    {
        $difference = $newTotal - $toy->stock_total;
        
        $toy->update([
            'stock_total' => $newTotal,
            'stock_available' => $toy->stock_available + $difference,
        ]);

        \App\Models\ActivityLog::log(
            'update_stock',
            "Mengupdate stok {$toy->name} dari {$toy->stock_total} menjadi {$newTotal}",
            $toy
        );

        return $toy;
    }

    /**
     * Notify admins about low stock
     */
    private function notifyAdmins(Toy $toy)
    {
        // Check if notification already sent recently (avoid spam)
        $recentNotification = Notification::where('type', 'stock_alert')
            ->where('data->toy_id', $toy->id)
            ->where('created_at', '>=', now()->subHours(24))
            ->exists();

        if ($recentNotification) {
            return;
        }

        $admins = User::role(['superadmin', 'admin'])->get();

        foreach ($admins as $admin) {
            Notification::create([
                'user_id' => $admin->id,
                'type' => 'stock_alert',
                'title' => 'Stok Mainan Menipis',
                'message' => "Stok {$toy->name} tinggal {$toy->stock_available} unit. Segera lakukan restock!",
                'data' => [
                    'toy_id' => $toy->id,
                    'toy_name' => $toy->name,
                    'stock_available' => $toy->stock_available,
                ],
            ]);
        }
    }

    /**
     * Get stock availability for package
     */
    public function checkPackageStock($packageId, $quantity = 1)
    {
        $package = \App\Models\RentalPackage::with('packageItems.toy')->find($packageId);
        
        if (!$package) {
            throw new \Exception('Paket tidak ditemukan');
        }

        $availability = [];
        $allAvailable = true;

        foreach ($package->packageItems as $item) {
            $requiredQty = $item->quantity * $quantity;
            $toy = $item->toy;
            $isAvailable = $toy->stock_available >= $requiredQty;

            $availability[] = [
                'toy' => $toy->name,
                'required' => $requiredQty,
                'available' => $toy->stock_available,
                'is_available' => $isAvailable,
            ];

            if (!$isAvailable) {
                $allAvailable = false;
            }
        }

        return [
            'package_available' => $allAvailable,
            'items' => $availability,
        ];
    }
}
