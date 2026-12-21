<?php

namespace App\Support;

use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Collection;

/**
 * Wishlist stored in the database for signed-in riders and in the session
 * for guests. Guest items are merged into the account on sign-in.
 */
class Wishlist
{
    protected const KEY = 'wish';

    protected ?array $cache = null;

    /** @return string[] product slugs */
    public function slugs(): array
    {
        if ($this->cache !== null) {
            return $this->cache;
        }
        $user = auth()->user();

        return $this->cache = $user
            ? $user->wishlist()->orderBy('wishlist_items.created_at')->pluck('slug')->all()
            : session(self::KEY, []);
    }

    public function has(string $slug): bool
    {
        return in_array($slug, $this->slugs(), true);
    }

    public function count(): int
    {
        return count($this->slugs());
    }

    public function products(): Collection
    {
        $slugs = $this->slugs();

        return Product::whereIn('slug', $slugs)->get()->sortBy(fn ($p) => array_search($p->slug, $slugs))->values();
    }

    /** Toggle and return true when the product is now saved. */
    public function toggle(Product $p): bool
    {
        $this->cache = null;
        if ($user = auth()->user()) {
            $res = $user->wishlist()->toggle($p->id);

            return ! empty($res['attached']);
        }
        $list = session(self::KEY, []);
        $saved = ! in_array($p->slug, $list, true);
        $list = $saved ? [...$list, $p->slug] : array_values(array_diff($list, [$p->slug]));
        session([self::KEY => $list]);

        return $saved;
    }

    public function mergeInto(User $user): void
    {
        $slugs = session(self::KEY, []);
        if ($slugs) {
            $ids = Product::whereIn('slug', $slugs)->pluck('id');
            $user->wishlist()->syncWithoutDetaching($ids);
            session()->forget(self::KEY);
        }
        $this->cache = null;
    }
}
