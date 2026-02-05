<?php

namespace App\Enums;

class PaymentStatus
{
    const PENDING = 'pending';
    const VERIFIED = 'verified';
    const REJECTED = 'rejected';

    public static function all(): array
    {
        return [
            self::PENDING,
            self::VERIFIED,
            self::REJECTED,
        ];
    }

    public static function labels(): array
    {
        return [
            self::PENDING => 'Menunggu Verifikasi',
            self::VERIFIED => 'Terverifikasi',
            self::REJECTED => 'Ditolak',
        ];
    }

    public static function badge($status): string
    {
        return match($status) {
            self::PENDING => 'bg-yellow-100 text-yellow-800',
            self::VERIFIED => 'bg-green-100 text-green-800',
            self::REJECTED => 'bg-red-100 text-red-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }
}
