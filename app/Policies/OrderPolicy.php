<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class OrderPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasRole(['admin', 'superadmin', 'staff']);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Order $order): bool
    {
        // Customer can view own orders, staff/admin can view all
        return $user->id === $order->user_id 
            || $user->hasRole(['admin', 'superadmin', 'staff']);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasRole('customer');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Order $order): bool
    {
        return $user->hasRole(['admin', 'superadmin', 'staff']);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Order $order): bool
    {
        return $user->hasRole(['admin', 'superadmin']);
    }

    /**
     * Determine whether the user can cancel order.
     */
    public function cancel(User $user, Order $order): bool
    {
        // Customer can only cancel own pending orders
        if ($user->id === $order->user_id) {
            return in_array($order->status->value, ['pending', 'awaiting_payment']);
        }
        
        // Staff/admin can cancel any order before processing
        return $user->hasRole(['admin', 'superadmin', 'staff']) 
            && !in_array($order->status->value, ['completed', 'returned']);
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Order $order): bool
    {
        return $user->hasRole(['admin', 'superadmin']);
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Order $order): bool
    {
        return $user->hasRole('superadmin');
    }
}
