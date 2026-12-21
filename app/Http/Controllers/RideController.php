<?php

namespace App\Http\Controllers;

use App\Models\Ride;
use App\Support\Rides;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RideController extends Controller
{
    public function index(Rides $rides): View
    {
        return view('rides', ['rides' => Ride::upcoming()->get(), 'joined' => $rides->joined()]);
    }

    public function toggle(Request $request, string $city, Rides $rides)
    {
        abort_unless(Ride::where('city', $city)->where('is_active', true)->exists(), 404);
        $joined = $rides->toggle($city);

        return $this->respond(
            $request,
            $joined ? "You're on the $city ride list." : "Removed from the $city ride.",
            null,
            ['joined' => $joined, 'city' => $city],
        );
    }
}
