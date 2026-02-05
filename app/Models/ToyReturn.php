<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ToyReturn extends Model
{
    use HasFactory;

    protected $table = 'returns';

    protected $fillable = [
        'order_id',
        'expected_return_date',
        'actual_return_date',
        'condition',
        'days_late',
        'late_fee',
        'damage_fee',
        'total_fee',
        'notes',
        'processed_by',
    ];

    protected $casts = [
        'expected_return_date' => 'date',
        'actual_return_date' => 'date',
        'days_late' => 'integer',
        'late_fee' => 'decimal:2',
        'damage_fee' => 'decimal:2',
        'total_fee' => 'decimal:2',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function processedBy()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    public function calculateLateFee($perDayFee = 10000)
    {
        if (!$this->actual_return_date) {
            return 0;
        }

        $daysLate = max(0, $this->actual_return_date->diffInDays($this->expected_return_date, false) * -1);
        $this->days_late = $daysLate;
        $this->late_fee = $daysLate * $perDayFee;
        $this->total_fee = $this->late_fee + ($this->damage_fee ?? 0);
        return $this->late_fee;
    }
}
