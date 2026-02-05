<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Toy extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'code',
        'name',
        'description',
        'category_id',
        'age_min',
        'age_max',
        'base_rental_price',
        'stock_total',
        'stock_available',
        'default_condition',
        'image_path',
        'is_active',
    ];

    protected $casts = [
        'age_min' => 'integer',
        'age_max' => 'integer',
        'base_rental_price' => 'decimal:2',
        'stock_total' => 'integer',
        'stock_available' => 'integer',
        'is_active' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function images()
    {
        return $this->hasMany(ToyImage::class)->orderBy('sort_order');
    }

    public function packageItems()
    {
        return $this->hasMany(RentalPackageItem::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeAvailable($query)
    {
        return $query->where('stock_available', '>', 0);
    }
}
