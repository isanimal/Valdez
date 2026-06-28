<?php

namespace Tests\Feature;

use App\Models\CartItem;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EcommerceTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_render_seeded_content(): void
    {
        $this->seed();

        $this->get('/')->assertOk()->assertSee('Valdez');
        $this->get('/products')->assertOk()->assertSee('Hydra Cloud Cleanser');
        $this->get('/blog')->assertOk()->assertSee('Skin care notes');
    }

    public function test_non_admin_cannot_access_admin_dashboard(): void
    {
        $this->seed();

        $user = User::where('role', 'customer')->firstOrFail();

        $this->actingAs($user)->get('/admin')->assertForbidden();
    }

    public function test_customer_can_checkout_cart(): void
    {
        $this->seed();

        $user = User::where('role', 'customer')->firstOrFail();
        $product = Product::firstOrFail();
        CartItem::create(['user_id' => $user->id, 'product_id' => $product->id, 'quantity' => 2]);

        $this->actingAs($user)->post('/checkout', [
            'customer_name' => $user->name,
            'email' => $user->email,
            'phone' => '08123456789',
            'shipping_address' => 'Jl. Skin Care No. 1',
        ])->assertRedirect();

        $this->assertDatabaseCount('orders', 1);
        $this->assertDatabaseCount('order_items', 1);
        $this->assertSame(0, $user->fresh()->cartItems()->count());
        $this->assertSame($product->price * 2 + 25000, Order::firstOrFail()->total);
    }

    public function test_admin_product_upload_accepts_images_and_rejects_php_files(): void
    {
        $this->seed();
        Storage::fake('public');

        $admin = User::where('role', 'admin')->firstOrFail();
        $category = Category::firstOrFail();

        $this->actingAs($admin)->post('/admin/products', [
            'category_id' => $category->id,
            'name' => 'Fresh Gel Mask',
            'description' => 'Cooling wash-off mask for weekly routines.',
            'price' => 119000,
            'stock' => 12,
            'image' => UploadedFile::fake()->image('mask.webp'),
        ])->assertRedirect();

        $this->assertDatabaseHas('products', ['name' => 'Fresh Gel Mask']);

        $this->actingAs($admin)->post('/admin/products', [
            'category_id' => $category->id,
            'name' => 'Invalid Asset',
            'description' => 'This record should fail validation.',
            'price' => 119000,
            'stock' => 12,
            'image' => UploadedFile::fake()->create('asset.php', 1, 'application/x-php'),
        ])->assertSessionHasErrors('image');
    }
}
