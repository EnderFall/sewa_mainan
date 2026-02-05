<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\Order;
use App\Enums\PaymentStatus;
use App\Enums\OrderStatus;
use Illuminate\Support\Facades\Storage;

class PaymentService
{
    /**
     * Upload payment proof
     */
    public function uploadProof(Order $order, $file, $notes = null)
    {
        // Store file
        $path = $file->store('payment-proofs', 'public');

        // Create or update payment
        $payment = Payment::updateOrCreate(
            ['order_id' => $order->id],
            [
                'payment_method' => 'bank_transfer',
                'amount' => $order->total,
                'status' => PaymentStatus::PENDING,
                'proof_path' => $path,
                'notes' => $notes,
            ]
        );

        // Log activity
        \App\Models\ActivityLog::log(
            'upload_payment_proof',
            "Upload bukti pembayaran untuk order {$order->order_number}",
            $payment
        );

        // Notify admin
        $this->notifyAdmins($order, 'new_payment_proof');

        return $payment;
    }

    /**
     * Verify payment by staff/admin
     */
    public function verifyPayment(Payment $payment, $verifiedBy, $notes = null)
    {
        $payment->update([
            'status' => PaymentStatus::VERIFIED,
            'verified_at' => now(),
            'verified_by' => $verifiedBy,
            'notes' => $notes,
        ]);

        // Update order status to PAID
        $order = $payment->order;
        app(OrderService::class)->updateStatus($order, OrderStatus::PAID);

        // Log activity
        \App\Models\ActivityLog::log(
            'verify_payment',
            "Memverifikasi pembayaran untuk order {$order->order_number}",
            $payment
        );

        return $payment;
    }

    /**
     * Reject payment
     */
    public function rejectPayment(Payment $payment, $verifiedBy, $reason)
    {
        $payment->update([
            'status' => PaymentStatus::REJECTED,
            'verified_by' => $verifiedBy,
            'verified_at' => now(),
            'notes' => $reason,
        ]);

        $order = $payment->order;

        // Notify customer
        \App\Models\Notification::create([
            'user_id' => $order->user_id,
            'type' => 'payment_rejected',
            'title' => 'Pembayaran Ditolak',
            'message' => "Bukti pembayaran untuk order {$order->order_number} ditolak. Alasan: {$reason}",
            'data' => [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
            ],
        ]);

        // Log activity
        \App\Models\ActivityLog::log(
            'reject_payment',
            "Menolak pembayaran untuk order {$order->order_number}. Alasan: {$reason}",
            $payment
        );

        return $payment;
    }

    /**
     * Get pending payments for admin
     */
    public function getPendingPayments()
    {
        return Payment::with(['order.user'])
            ->where('status', PaymentStatus::PENDING)
            ->latest()
            ->get();
    }

    /**
     * Notify admins about new payment proof
     */
    private function notifyAdmins(Order $order, $type)
    {
        $admins = \App\Models\User::role(['superadmin', 'admin', 'staff'])->get();

        foreach ($admins as $admin) {
            \App\Models\Notification::create([
                'user_id' => $admin->id,
                'type' => $type,
                'title' => 'Bukti Pembayaran Baru',
                'message' => "Order {$order->order_number} menunggu verifikasi pembayaran",
                'data' => [
                    'order_id' => $order->id,
                    'order_number' => $order->order_number,
                ],
            ]);
        }
    }
}
