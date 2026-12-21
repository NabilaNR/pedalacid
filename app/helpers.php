<?php

use App\Models\Product;
use App\Models\Setting;
use App\Support\Art;

if (! function_exists('rp')) {
    /** Format an amount in Indonesian rupiah, e.g. "Rp 1.450.000". */
    function rp(int|float $n): string
    {
        return 'Rp '.number_format(round($n), 0, ',', '.');
    }
}

if (! function_exists('art')) {
    function art(Product $p, ?string $color = null, string $view = 'front', string $class = ''): string
    {
        return Art::product($p, $color, $view, $class);
    }
}

if (! function_exists('scene')) {
    function scene(string $k): string
    {
        return Art::scene($k);
    }
}

if (! function_exists('color_name')) {
    function color_name(string $k): string
    {
        return config("store.colors.$k.n", $k);
    }
}

if (! function_exists('setting')) {
    /** Store setting from the CMS (falls back to the built-in default). */
    function setting(string $key): ?string
    {
        return Setting::value($key);
    }
}

if (! function_exists('money_setting')) {
    function money_setting(string $key): int
    {
        return (int) setting($key);
    }
}
