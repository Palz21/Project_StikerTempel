<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class ShopSetting extends Model
{
    private const CACHE_KEY = 'shop_setting:current';

    protected $fillable = [
        'shop_name',
        'whatsapp_number',
        'address',
        'maps_url',
        'bank_info',
    ];

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget(self::CACHE_KEY));
        static::deleted(fn () => Cache::forget(self::CACHE_KEY));
    }

    /**
     * Retrieve or lazily create the singleton Cindy Advertising settings row (id = 1).
     */
    public static function current(): self
    {
        $resolver = static fn (): self => static::query()->firstOrCreate(
            ['id' => 1],
            [
                'shop_name' => 'Cindy Advertising',
                'whatsapp_number' => '6281234567890',
                'address' => 'Jalan Wadung Asri No.141, Sidoarjo, Jawa Timur, Indonesia',
                'maps_url' => null,
                'bank_info' => 'BCA 1234567890 a.n. Cindy Advertising',
            ]
        );

        if (app()->runningUnitTests()) {
            return $resolver();
        }

        return Cache::remember(self::CACHE_KEY, 600, $resolver);
    }
}
