<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Database\Seeders\ContentSeeder;
use Database\Seeders\ProductSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StoreTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([ProductSeeder::class, ContentSeeder::class]);
    }

    public function test_store_pages_render(): void
    {
        foreach (['/', '/shop', '/men', '/women', '/accessories', '/collections', '/collections/nocturne',
            '/conditions/rain', '/products/j-core', '/search?q=merino', '/cart', '/checkout', '/wishlist',
            '/rides', '/journal', '/journal/dawn-patrol', '/info/faq', '/account'] as $url) {
            $this->get($url)->assertOk();
        }
        $this->get('/products/nope')->assertNotFound();
        $this->get('/category/bibs')->assertRedirect(route('shop', ['cat' => ['Bib Shorts']]));
    }

    public function test_shop_filters_and_sorts(): void
    {
        $this->get('/shop?cat[]=Bib%20Shorts&sort=hi')
            ->assertSee('4 products')
            ->assertSeeInOrder(['Nocturne Thermal Bib Tights', 'Altitude Cargo Bib', 'Core Bib Shorts']);
        $this->get('/women?color[]=lime')->assertSee('Crit Stripe Jersey')->assertDontSee('Core Aero Jersey Women');
    }

    public function test_adding_to_bag_requires_an_available_size(): void
    {
        $this->postJson('/cart', ['product' => 'j-core'])->assertStatus(422)->assertJsonValidationErrors('size');
        $this->postJson('/cart', ['product' => 'j-core', 'size' => 'XS'])->assertStatus(422); // sold out
        $this->postJson('/cart', ['product' => 'j-core', 'color' => 'lime', 'size' => 'M', 'quantity' => 2])
            ->assertOk()->assertJson(['bag_count' => 2, 'open_bag' => true]);
    }

    public function test_guest_checkout_creates_order_and_clears_bag(): void
    {
        $this->post('/cart', ['product' => 'k-shell', 'size' => 'L']);
        $this->post('/checkout', [
            'email' => 'rider@example.com', 'phone' => '0812', 'name' => 'Rina Putri', 'address' => 'Jl. Sudirman 1',
            'city' => 'Jakarta', 'province' => 'DKI Jakarta', 'postal_code' => '10220', 'ship' => 'reg', 'pay' => 'QRIS',
        ])->assertRedirect();

        $order = Order::first();
        $this->assertSame(2950000, (int) $order->total); // over the free-shipping threshold
        $this->assertSame(0, (int) $order->shipping_cost);
        $this->get(route('order', $order))->assertOk()->assertSee('Thank you, Rina.');
        $this->assertSame([], session('cart'));
    }

    public function test_guest_wishlist_and_orders_move_to_new_account(): void
    {
        $this->postJson('/wishlist/a-cap')->assertJson(['saved' => true]);
        $this->post('/register', ['name' => 'Rina', 'email' => 'rina@example.com', 'password' => 'secret123', 'password_confirmation' => 'secret123'])
            ->assertRedirect(route('account'));

        $user = User::first();
        $this->assertSame(['a-cap'], $user->wishlist()->pluck('slug')->all());
        $this->get('/account')->assertSee('Hello, Rina.');
    }
}
