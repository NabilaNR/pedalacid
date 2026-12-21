<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $primaryKey = 'key';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $guarded = [];

    /** Editable store settings with their defaults. */
    public const DEFAULTS = [
        'hero_title' => 'RIDE BEYOND',
        'hero_title_em' => 'LIMITS.',
        'hero_subtitle' => "Engineered for the ride.\nDesigned for the culture.",
        'hero_cta' => 'SHOP COLLECTION',
        'marquee' => "Free shipping across Indonesia over Rp 1.500.000\n30-day free returns\nNew: Nocturne reflective collection\nSunday social ride · Jakarta 10.01.\n2-year crash replacement on bibs",
        'statement' => 'Kit that disappears on the bike, so all that is left is the road ahead and the people riding beside you.',
        'free_shipping' => '1500000',
        'shipping_reg' => '35000',
        'shipping_exp' => '75000',
    ];

    public static function allValues(): array
    {
        return Cache::rememberForever('settings', fn () => static::pluck('value', 'key')->all()) + self::DEFAULTS;
    }

    public static function value(string $key): ?string
    {
        return static::allValues()[$key] ?? null;
    }

    public static function store(array $values): void
    {
        foreach ($values as $k => $v) {
            if (array_key_exists($k, self::DEFAULTS)) {
                static::updateOrCreate(['key' => $k], ['value' => $v]);
            }
        }
        Cache::forget('settings');
    }
}
