<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RentalPackage extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'duration_type',
        'duration_value',
        'price',
        'discount_percentage',
        'image_path',
        'is_active',
    ];

    protected $casts = [
        'duration_value' => 'integer',
        'price' => 'decimal:2',
        'discount_percentage' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function packageItems()
    {
        return $this->hasMany(RentalPackageItem::class);
    }

    public function toys()
    {
        return $this->belongsToMany(Toy::class, 'rental_package_items')
            ->withPivot('quantity')
            ->withTimestamps();
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function getDurationLabelAttribute()
    {
        $labels = [
            'daily' => 'Hari',
            'weekly' => 'Minggu',
            'monthly' => 'Bulan',
        ];
        return $this->duration_value . ' ' . ($labels[$this->duration_type] ?? $this->duration_type);
    }
}
