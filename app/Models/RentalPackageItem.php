<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RentalPackageItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'rental_package_id',
        'toy_id',
        'quantity',
    ];

    protected $casts = [
        'quantity' => 'integer',
    ];

    public function rentalPackage()
    {
        return $this->belongsTo(RentalPackage::class);
    }

    public function toy()
    {
        return $this->belongsTo(Toy::class);
    }
}
