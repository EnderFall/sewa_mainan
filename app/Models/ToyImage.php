<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ToyImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'toy_id',
        'image_path',
        'sort_order',
    ];

    protected $casts = [
        'sort_order' => 'integer',
    ];

    public function toy()
    {
        return $this->belongsTo(Toy::class);
    }
}
