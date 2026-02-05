<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SupportMessage extends Model
{
    use HasFactory;

    protected $fillable = [
        'support_thread_id',
        'user_id',
        'message',
        'is_staff',
    ];

    protected $casts = [
        'is_staff' => 'boolean',
    ];

    public function supportThread()
    {
        return $this->belongsTo(SupportThread::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
