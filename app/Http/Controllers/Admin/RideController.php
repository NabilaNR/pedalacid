<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ride;
use App\Models\RideSignup;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RideController extends Controller
{
    public function index(): View
    {
        return view('admin.rides.index', ['rides' => Ride::withCount('signups')->orderBy('ride_date')->get()]);
    }

    public function create(): View
    {
        return view('admin.rides.form', ['ride' => new Ride(['ride_date' => now()->addWeeks(2), 'is_active' => true, 'distance_km' => 50])]);
    }

    public function store(Request $request): RedirectResponse
    {
        Ride::create($this->validated($request));

        return redirect()->route('admin.rides.index')->with('ok', 'Ride added.');
    }

    public function edit(Ride $ride): View
    {
        return view('admin.rides.form', ['ride' => $ride->loadCount('signups')]);
    }

    public function update(Request $request, Ride $ride): RedirectResponse
    {
        $old = $ride->city;
        $ride->update($this->validated($request, $ride));
        if ($old !== $ride->city) {
            RideSignup::where('city', $old)->update(['city' => $ride->city]);
        }

        return redirect()->route('admin.rides.index')->with('ok', 'Ride saved.');
    }

    public function destroy(Ride $ride): RedirectResponse
    {
        RideSignup::where('city', $ride->city)->delete();
        $ride->delete();

        return redirect()->route('admin.rides.index')->with('ok', "{$ride->city} ride deleted.");
    }

    protected function validated(Request $request, ?Ride $ride = null): array
    {
        $data = $request->validate([
            'city' => ['required', 'string', 'max:80', 'regex:/^[^\/?#]+$/', Rule::unique('rides')->ignore($ride?->id)],
            'ride_date' => 'required|date',
            'start_point' => 'required|string|max:255',
            'distance_km' => 'required|integer|min:1|max:1000',
        ], ['city.regex' => 'The city cannot contain / ? or #.']);
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
