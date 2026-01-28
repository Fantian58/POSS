<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WebSetting extends Model
{
    protected $fillable = [
        'store_name',
        'store_logo',
        'store_address',
        'store_phone',
        'receipt_footer',
    ];

    public static function singleton(): ?self
    {
        return static::query()->first();
    }

    public static function getOrDefault(): array
    {
        $s = static::singleton();

        return [
            'store_name' => $s?->store_name ?? 'TOKO POS',
            'store_logo' => $s?->store_logo,
            'store_address' => $s?->store_address,
            'store_phone' => $s?->store_phone,
            'receipt_footer' => $s?->receipt_footer ?? 'Terima kasih atas kunjungan Anda',
        ];
    }
}

