<?php

namespace App\Http\Controllers;

use App\Support\Wishlist;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function show(Request $request, Wishlist $wish): View
    {
        $user = $request->user();
        if (! $user) {
            return view('account.auth');
        }

        $tab = in_array($request->query('tab'), ['orders', 'wish', 'profile'], true) ? $request->query('tab') : 'orders';
        $orders = $user->orders()->with('items.product')->get();

        return view('account.show', [
            'user' => $user,
            'tab' => $tab,
            'orders' => $orders,
            'wishProducts' => $tab === 'wish' ? $wish->products() : collect(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'default_size' => ['required', Rule::in(config('store.sizes'))],
        ]);
        $user->update($data);

        return redirect()->route('account', ['tab' => 'profile'])->with('toast', ['text' => 'Details saved', 'link' => null]);
    }
}
