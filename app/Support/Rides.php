<?php

namespace App\Support;

use App\Models\RideSignup;

/**
 * Social ride sign-ups, tied to the rider's account or, for guests, the session.
 */
class Rides
{
    protected function query()
    {
        return auth()->check()
            ? RideSignup::where('user_id', auth()->id())
            : RideSignup::whereNull('user_id')->where('session_id', session()->getId());
    }

    /** @return string[] */
    public function joined(): array
    {
        return $this->query()->pluck('city')->all();
    }

    public function toggle(string $city): bool
    {
        $existing = $this->query()->where('city', $city)->first();
        if ($existing) {
            $existing->delete();

            return false;
        }
        RideSignup::create([
            'city' => $city,
            'user_id' => auth()->id(),
            'session_id' => auth()->check() ? null : session()->getId(),
        ]);

        return true;
    }
}
