<?php

namespace App\Http\Controllers;

use App\Support\Cart;
use App\Support\Wishlist;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

abstract class Controller
{
    /**
     * Answer a store action. Fetch requests from public/js/app.js get JSON
     * with the refreshed bag; plain form posts are redirected with a flash
     * toast, so every action also works without JavaScript.
     *
     * @param  array{0:string,1:string}|null  $link  [label, url] shown in the toast
     */
    protected function respond(Request $request, string $toast, ?array $link = null, array $extra = [], ?string $redirect = null): JsonResponse|RedirectResponse
    {
        $payload = ['text' => $toast, 'link' => $link];

        if ($request->expectsJson()) {
            $cart = app(Cart::class);

            return response()->json([
                'toast' => $payload,
                'bag_count' => $cart->count(),
                'wish_count' => app(Wishlist::class)->count(),
                'bag_body' => view('partials.bag-body')->render(),
                'bag_foot' => view('partials.bag-foot')->render(),
                ...$extra,
            ]);
        }

        $to = $redirect ? redirect($redirect) : back();

        return $to->with('toast', $payload)->with('open_bag', $extra['open_bag'] ?? false);
    }
}
