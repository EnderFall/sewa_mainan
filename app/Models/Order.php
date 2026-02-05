<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Enums\OrderStatus;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'order_number',
        'user_id',
        'shipping_address_id',
        'status',
        'subtotal',
        'discount',
        'total',
        'rental_start_date',
        'rental_end_date',
        'notes',
        'paid_at',
        'cancelled_at',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'discount' => 'decimal:2',
        'total' => 'decimal:2',
        'rental_start_date' => 'date',
        'rental_end_date' => 'date',
        'paid_at' => 'datetime',
        'cancelled_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function shippingAddress()
    {
        return $this->belongsTo(ShippingAddress::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function shipment()
    {
        return $this->hasOne(Shipment::class);
    }

    public function return()
    {
        return $this->hasOne(ToyReturn::class);
    }

    public function scopePending($query)
    {
        return $query->where('status', OrderStatus::PENDING);
    }

    public function scopePaid($query)
    {
        return $query->where('status', OrderStatus::PAID);
    }

    public function scopeActive($query)
    {
        return $query->where('status', OrderStatus::ACTIVE);
    }

    public function getStatusBadgeAttribute()
    {
        return OrderStatus::badge($this->status);
    }

    public function getStatusLabelAttribute()
    {
        return OrderStatus::labels()[$this->status] ?? $this->status;
    }

    public function getRentalDurationDaysAttribute()
    {
        if ($this->rental_start_date && $this->rental_end_date) {
            return $this->rental_end_date->diffInDays($this->rental_start_date);
        }
        return 0;
    }
}
