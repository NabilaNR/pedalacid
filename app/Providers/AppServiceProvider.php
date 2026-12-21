<?php

namespace App\Providers;

use App\Support\Cart;
use App\Support\Rides;
use App\Support\Wishlist;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->scoped(Cart::class);
        $this->app->scoped(Wishlist::class);
        $this->app->scoped(Rides::class);
    }

    public function boot(): void
    {
        // Every view can read the bag and the wishlist.
        View::composer('*', function ($view) {
            $view->with('cart', app(Cart::class))->with('wish', app(Wishlist::class));
        });
    }
}
