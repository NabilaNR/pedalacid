<?php

namespace App\Support;

use App\Models\Product;
use Illuminate\Support\Collection;

/**
 * Session-backed shopping bag. Lines are keyed "slug|colour|size".
 */
class Cart
{
    protected const KEY = 'cart';

    protected ?Collection $cache = null;

    protected function raw(): array
    {
        return session(self::KEY, []);
    }

    protected function put(array $raw): void
    {
        session([self::KEY => $raw]);
        $this->cache = null;
    }

    public static function keyFor(string $slug, string $color, string $size): string
    {
        return $slug.'|'.$color.'|'.$size;
    }

    /** @return Collection<int, object{key:string, product:Product, color:string, size:string, qty:int, total:int}> */
    public function lines(): Collection
    {
        if ($this->cache) {
            return $this->cache;
        }
        $raw = $this->raw();
        $products = Product::whereIn('slug', array_column($raw, 'slug'))->get()->keyBy('slug');
        $valid = [];
        $lines = collect();
        foreach ($raw as $key => $l) {
            $p = $products[$l['slug']] ?? null;
            if (! $p) {
                continue;
            }
            $valid[$key] = $l;
            $lines->push((object) ['key' => $key, 'product' => $p, 'color' => $l['c'], 'size' => $l['s'], 'qty' => $l['q'], 'total' => $p->price * $l['q']]);
        }
        if (count($valid) !== count($raw)) {
            session([self::KEY => $valid]);
        }

        return $this->cache = $lines;
    }

    public function add(Product $p, string $color, string $size, int $qty): void
    {
        $raw = $this->raw();
        $key = self::keyFor($p->slug, $color, $size);
        $q = ($raw[$key]['q'] ?? 0) + $qty;
        $raw[$key] = ['slug' => $p->slug, 'c' => $color, 's' => $size, 'q' => min(9, max(1, $q))];
        $this->put($raw);
    }

    public function change(string $key, int $delta): void
    {
        $raw = $this->raw();
        if (isset($raw[$key])) {
            $raw[$key]['q'] = min(9, max(1, $raw[$key]['q'] + $delta));
            $this->put($raw);
        }
    }

    public function remove(string $key): ?string
    {
        $raw = $this->raw();
        $slug = $raw[$key]['slug'] ?? null;
        unset($raw[$key]);
        $this->put($raw);

        return $slug;
    }

    public function clear(): void
    {
        $this->put([]);
    }

    public function count(): int
    {
        return (int) $this->lines()->sum('qty');
    }

    public function subtotal(): int
    {
        return (int) $this->lines()->sum('total');
    }

    public function isEmpty(): bool
    {
        return $this->lines()->isEmpty();
    }

    public function shipping(string $method = 'reg'): int
    {
        if ($method === 'exp') {
            return money_setting('shipping_exp');
        }

        return $this->subtotal() >= money_setting('free_shipping') ? 0 : money_setting('shipping_reg');
    }
}
