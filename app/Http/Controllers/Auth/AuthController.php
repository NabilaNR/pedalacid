<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\RideSignup;
use App\Models\User;
use App\Support\Wishlist;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validateWithBag('login', [
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $guestSession = $request->session()->getId();
        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages(['email' => 'These details do not match our records.'])->errorBag('login');
        }

        return $this->signedIn($request, $guestSession, 'Signed in');
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validateWithBag('register', [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users',
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $guestSession = $request->session()->getId();
        $user = User::create($data);
        Auth::login($user, true);

        return $this->signedIn($request, $guestSession, 'Welcome to PEDALACID');
    }

    public function logout(Request $request): RedirectResponse
    {
        $cart = $request->session()->get('cart', []);
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        $request->session()->put('cart', $cart);

        return redirect()->route('account')->with('toast', ['text' => 'Signed out', 'link' => null]);
    }

    /** Carry guest wishlist, rides and orders over to the account. */
    protected function signedIn(Request $request, string $guestSession, string $toast): RedirectResponse
    {
        $user = $request->user();
        app(Wishlist::class)->mergeInto($user);

        RideSignup::whereNull('user_id')->where('session_id', $guestSession)->get()->each(function ($r) use ($user) {
            RideSignup::where('user_id', $user->id)->where('city', $r->city)->exists()
                ? $r->delete()
                : $r->update(['user_id' => $user->id, 'session_id' => null]);
        });

        $guestOrders = $request->session()->get('guest_orders', []);
        if ($guestOrders) {
            Order::whereIn('number', $guestOrders)->whereNull('user_id')->update(['user_id' => $user->id]);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('account'))->with('toast', ['text' => $toast, 'link' => null]);
    }
}
