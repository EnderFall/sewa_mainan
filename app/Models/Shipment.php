<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Enums\ShipmentStatus;

class Shipment extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'tracking_code',
        'status',
        'scheduled_at',
        'shipped_at',
        'delivered_at',
        'logs',
        'notes',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'shipped_at' => 'datetime',
        'delivered_at' => 'datetime',
        'logs' => 'array',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function getStatusBadgeAttribute()
    {
        return ShipmentStatus::badge($this->status);
    }

    public function getStatusLabelAttribute()
    {
        return ShipmentStatus::labels()[$this->status] ?? $this->status;
    }

    public function addLog($message)
    {
        $logs = $this->logs ?? [];
        $logs[] = [
            'message' => $message,
            'timestamp' => now()->toDateTimeString(),
        ];
        $this->logs = $logs;
        $this->save();
    }
}
