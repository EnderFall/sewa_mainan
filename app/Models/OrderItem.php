<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'toy_id',
        'rental_package_id',
        'item_type',
        'item_name',
        'quantity',
        'unit_price',
        'subtotal',
        'duration_type',
        'duration_value',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'unit_price' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'duration_value' => 'integer',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function toy()
    {
        return $this->belongsTo(Toy::class);
    }

    public function rentalPackage()
    {
        return $this->belongsTo(RentalPackage::class);
    }
}
