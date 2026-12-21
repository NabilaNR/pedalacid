<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\NewsletterSubscriber;
use App\Models\Order;
use App\Models\Page;
use App\Models\Product;
use App\Models\Ride;
use App\Models\User;
use Database\Seeders\ContentSeeder;
use Database\Seeders\ProductSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([ProductSeeder::class, ContentSeeder::class]);
        $this->admin = User::factory()->create(['email' => 'admin@example.com']);
        $this->admin->forceFill(['is_admin' => true])->save();
    }

    public function test_guests_and_customers_cannot_open_the_cms(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));
        $this->actingAs(User::factory()->create())->get('/admin')->assertRedirect(route('admin.login'));
        $this->get('/admin/login')->assertOk();
    }

    public function test_only_admins_can_sign_in(): void
    {
        $customer = User::factory()->create(['password' => 'secret123']);
        $this->post('/admin/login', ['email' => $customer->email, 'password' => 'secret123'])->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->admin->update(['password' => 'secret123']);
        $this->post('/admin/login', ['email' => 'admin@example.com', 'password' => 'secret123'])->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($this->admin);
    }

    public function test_every_cms_screen_renders(): void
    {
        $this->actingAs($this->admin);
        $order = $this->placeOrder();
        foreach (['/admin', '/admin/products', '/admin/products/create', '/admin/products/j-core/edit', '/admin/orders',
            '/admin/orders/'.$order->number, '/admin/customers', '/admin/subscribers', '/admin/articles',
            '/admin/articles/create', '/admin/articles/dawn-patrol/edit', '/admin/rides', '/admin/rides/create',
            '/admin/rides/1/edit', '/admin/pages', '/admin/pages/create', '/admin/pages/faq/edit', '/admin/settings'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_product_crud(): void
    {
        $this->actingAs($this->admin);
        $data = ['name' => 'Gravel Jersey', 'slug' => 'j-gravel', 'category' => 'Cycling Jersey', 'gender' => 'unisex',
            'collection' => 'altitude', 'type' => 'jersey', 'price' => 1250000, 'colors' => ['olive', 'black'],
            'sizes' => ['M', 'S'], 'description' => 'For dirt roads.', 'material' => 'Recycled polyester.', 'is_new' => '1'];

        $this->post('/admin/products', $data)->assertRedirect('/admin/products/j-gravel/edit');
        $p = Product::where('slug', 'j-gravel')->first();
        $this->assertSame(['black', 'olive'], $p->colors);   // canonical order
        $this->assertSame(['S', 'M'], $p->sizes);
        $this->assertTrue($p->is_new);
        $this->get('/products/j-gravel')->assertOk()->assertSee('Gravel Jersey');

        $this->put('/admin/products/j-gravel', [...$data, 'price' => 999000])->assertRedirect();
        $this->assertSame(999000, $p->fresh()->price);
        $this->post('/admin/products', $data)->assertSessionHasErrors('slug');   // duplicate code

        $this->delete('/admin/products/j-gravel')->assertRedirect('/admin/products');
        $this->get('/products/j-gravel')->assertNotFound();
    }

    public function test_order_status_update_shows_to_the_customer(): void
    {
        $order = $this->placeOrder();
        $this->actingAs($this->admin)->patch('/admin/orders/'.$order->number, ['status' => 'Shipped'])->assertRedirect();
        $this->assertSame('Shipped', $order->fresh()->status);
        $this->patch('/admin/orders/'.$order->number, ['status' => 'Lost'])->assertSessionHasErrors('status');
    }

    public function test_content_and_settings_reach_the_store(): void
    {
        $this->actingAs($this->admin);

        $this->post('/admin/articles', ['title' => 'Night ride notes', 'slug' => 'night-notes', 'kicker' => 'Culture',
            'published_on' => now()->addDay()->toDateString(), 'scene' => 'city', 'excerpt' => 'Short.', 'body' => "One.\n\nTwo.", 'is_published' => '1']);
        $this->get('/journal')->assertSee('Night ride notes');
        Article::where('slug', 'night-notes')->update(['is_published' => false]);
        auth()->logout();
        $this->get('/journal')->assertDontSee('Night ride notes');
        $this->get('/journal/night-notes')->assertNotFound();

        $this->actingAs($this->admin);
        $this->post('/admin/rides', ['city' => 'Surabaya', 'ride_date' => '2027-03-07', 'start_point' => 'Tugu Pahlawan', 'distance_km' => 45, 'is_active' => '1']);
        $this->get('/rides')->assertSee('Surabaya')->assertSee('Tugu Pahlawan');
        Ride::where('city', 'Jakarta')->first()->update(['is_active' => false]);
        $this->post('/rides/Jakarta')->assertNotFound();

        $this->put('/admin/pages/shipping', ['title' => 'Shipping', 'nav_label' => 'Shipping', 'body' => '<p>Free over {free_shipping}.</p>']);
        $this->put('/admin/settings', ['hero_title' => 'RIDE FAR', 'hero_title_em' => 'GO.', 'hero_subtitle' => 'Hi', 'hero_cta' => 'SHOP',
            'marquee' => "Promo one\nPromo two", 'statement' => 'Statement.', 'free_shipping' => 2000000, 'shipping_reg' => 40000, 'shipping_exp' => 90000]);
        $this->get('/')->assertSee('RIDE FAR')->assertSee('Promo two');
        $this->get('/info/shipping')->assertSee('Free over Rp 2.000.000.');
        $this->delete('/admin/pages/shipping')->assertForbidden();   // footer page

        $this->post('/cart', ['product' => 'a-cap', 'size' => 'One size']);
        $this->get('/checkout')->assertSee('Rp 40.000');
    }

    public function test_newsletter_export(): void
    {
        NewsletterSubscriber::create(['email' => 'rider@example.com']);
        $res = $this->actingAs($this->admin)->get('/admin/subscribers/export')->assertOk();
        $this->assertStringContainsString('rider@example.com', $res->streamedContent());
    }

    protected function placeOrder(): Order
    {
        $this->post('/cart', ['product' => 'k-shell', 'size' => 'L']);
        $this->post('/checkout', ['email' => 'r@example.com', 'phone' => '0812', 'name' => 'Rina', 'address' => 'Jl. 1',
            'city' => 'Jakarta', 'province' => 'DKI Jakarta', 'postal_code' => '10220', 'ship' => 'reg', 'pay' => 'QRIS']);

        return Order::firstOrFail();
    }
}
