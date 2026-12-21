<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ride extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return ['ride_date' => 'date', 'is_active' => 'boolean', 'distance_km' => 'integer'];
    }

    public function scopeUpcoming(Builder $q): Builder
    {
        return $q->where('is_active', true)->orderBy('ride_date')->orderBy('id');
    }

    public function signups(): HasMany
    {
        return $this->hasMany(RideSignup::class, 'city', 'city');
    }

    public function dateLabel(): string
    {
        return $this->ride_date->format('d.m.');
    }
}
