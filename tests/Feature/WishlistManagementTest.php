<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use App\Models\Wishlist;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WishlistManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $customer;
    protected Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        $this->customer = User::factory()->create([
            'role' => User::ROLE_CUSTOMER,
            'is_active' => true,
        ]);

        $category = Category::create([
            'name' => 'Test Category',
            'slug' => 'test-category',
            'description' => 'Test category',
            'is_active' => true,
        ]);

        $this->product = Product::create([
            'category_id' => $category->id,
            'name' => 'Test T-Shirt',
            'slug' => 'test-t-shirt',
            'sku' => 'PRODUCT-001',
            'price' => 1500,
            'stock_quantity' => 50,
            'is_active' => true,
            'is_featured' => false,
        ]);

        $this->actingAs($this->customer);
    }

    public function test_customer_can_view_wishlist(): void
    {
        $this->customer->wishlists()->create([
            'product_id' => $this->product->id,
        ]);

        $response = $this->get(route('customer.wishlist.index'));

        $response->assertOk();
        $response->assertViewIs('customer.wishlist.index');
        $response->assertViewHas('wishlists');
        $response->assertSee('Test T-Shirt');
    }

    public function test_customer_can_add_product_to_wishlist(): void
    {
        $response = $this->post(
            route('customer.wishlist.store', $this->product)
        );

        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('wishlists', [
            'user_id' => $this->customer->id,
            'product_id' => $this->product->id,
        ]);
    }

    public function test_customer_cannot_add_duplicate_product_to_wishlist(): void
    {
        $this->post(
            route('customer.wishlist.store', $this->product)
        );

        $this->post(
            route('customer.wishlist.store', $this->product)
        );

        $this->assertDatabaseCount('wishlists', 1);
    }

    public function test_customer_can_remove_product_from_wishlist(): void
    {
        $wishlist = $this->customer->wishlists()->create([
            'product_id' => $this->product->id,
        ]);

        $response = $this->delete(
            route('customer.wishlist.destroy', $wishlist)
        );

        $response->assertSessionHasNoErrors();

        $this->assertDatabaseMissing('wishlists', [
            'id' => $wishlist->id,
        ]);
    }

    public function test_customer_cannot_remove_another_customers_wishlist(): void
    {
        $anotherCustomer = User::factory()->create([
            'role' => User::ROLE_CUSTOMER,
            'is_active' => true,
        ]);

        $wishlist = $anotherCustomer->wishlists()->create([
            'product_id' => $this->product->id,
        ]);

        $response = $this->delete(
            route('customer.wishlist.destroy', $wishlist)
        );

        $response->assertNotFound();

        $this->assertDatabaseHas('wishlists', [
            'id' => $wishlist->id,
            'user_id' => $anotherCustomer->id,
        ]);
    }

    public function test_guest_cannot_access_wishlist(): void
    {
        auth()->logout();

        $response = $this->get(route('customer.wishlist.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_customer_can_add_wishlist_product_to_cart(): void
    {
        $wishlist = $this->customer->wishlists()->create([
            'product_id' => $this->product->id,
        ]);

        $response = $this->post(
            route('customer.wishlist.add-to-cart', $wishlist)
        );

        $response->assertRedirect(route('cart.index'));

        $cart = session('cart');

        $this->assertArrayHasKey('product_' . $this->product->id, $cart);

        $this->assertEquals(
            1,
            $cart['product_' . $this->product->id]['quantity']
        );
    }

    public function test_customer_cannot_add_inactive_product_to_wishlist(): void
    {
        $this->product->update([
            'is_active' => false,
        ]);

        $response = $this->post(
            route('customer.wishlist.store', $this->product)
        );

        $response->assertSessionHas('error');

        $this->assertDatabaseMissing('wishlists', [
            'user_id' => $this->customer->id,
            'product_id' => $this->product->id,
        ]);
    }
}
