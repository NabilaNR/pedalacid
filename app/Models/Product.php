<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'colors' => 'array',
            'sizes' => 'array',
            'is_new' => 'boolean',
            'is_bestseller' => 'boolean',
            'price' => 'integer',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function scopeOrdered(Builder $q): Builder
    {
        return $q->orderBy('position');
    }

    public function colorName(?string $key = null): string
    {
        return config('store.colors.'.($key ?? $this->colors[0]).'.n', '');
    }

    /** Sizes that are shown as sold out (fixed sample rule from the concept). */
    public function isSoldOut(string $size): bool
    {
        $i = array_search($size, $this->sizes, true);

        return $i !== false && (strlen($this->slug) + $i) % 7 === 6;
    }

    public function ratings(): array
    {
        return config('store.rating_overrides.'.$this->slug) ?? config('store.ratings.'.$this->type) ?? [];
    }

    public function collectionName(): string
    {
        return config('store.collections.'.$this->collection.'.n', '');
    }
}
