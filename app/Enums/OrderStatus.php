<?php

namespace App\Enums;

class OrderStatus
{
    const PENDING = 'pending';
    const PAID = 'paid';
    const PROCESSING = 'processing';
    const SHIPPED = 'shipped';
    const ACTIVE = 'active';
    const COMPLETED = 'completed';
    const CANCELLED = 'cancelled';

    public static function all(): array
    {
        return [
            self::PENDING,
            self::PAID,
            self::PROCESSING,
            self::SHIPPED,
            self::ACTIVE,
            self::COMPLETED,
            self::CANCELLED,
        ];
    }

    public static function labels(): array
    {
        return [
            self::PENDING => 'Menunggu Pembayaran',
            self::PAID => 'Dibayar',
            self::PROCESSING => 'Diproses',
            self::SHIPPED => 'Dikirim',
            self::ACTIVE => 'Aktif Disewa',
            self::COMPLETED => 'Selesai',
            self::CANCELLED => 'Dibatalkan',
        ];
    }

    public static function badge($status): string
    {
        return match($status) {
            self::PENDING => 'bg-yellow-100 text-yellow-800',
            self::PAID => 'bg-blue-100 text-blue-800',
            self::PROCESSING => 'bg-purple-100 text-purple-800',
            self::SHIPPED => 'bg-indigo-100 text-indigo-800',
            self::ACTIVE => 'bg-green-100 text-green-800',
            self::COMPLETED => 'bg-gray-100 text-gray-800',
            self::CANCELLED => 'bg-red-100 text-red-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }
}
