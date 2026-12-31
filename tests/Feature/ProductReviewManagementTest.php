<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductReview;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductReviewManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $customer;
    protected User $admin;
    protected Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        $this->customer = User::factory()->create([
            'role' => User::ROLE_CUSTOMER,
            'is_active' => true,
        ]);

        $this->admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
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

    private function createDeliveredOrder(): Order
    {
        $order = Order::create([
            'user_id' => $this->customer->id,
            'order_number' => 'ORD-' . uniqid(),
            'customer_name' => $this->customer->name,
            'phone' => $this->customer->phone ?? '01700000000',
            'email' => $this->customer->email,
            'shipping_address' => 'Dhaka, Bangladesh',
            'subtotal' => 1500,
            'shipping_charge' => 0,
            'discount' => 0,
            'total' => 1500,
            'payment_method' => 'cod',
            'payment_status' => 'pending',
            'order_status' => 'delivered',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $this->product->id,
            'product_name' => $this->product->name,
            'sku' => $this->product->sku,
            'price' => 1500,
            'quantity' => 1,
            'total' => 1500,
        ]);

        return $order;
    }

    private function reviewData(array $overrides = []): array
    {
        return array_merge([
            'rating' => 5,
            'review' => 'Excellent product. Very good quality.',
        ], $overrides);
    }

    private function createReview(array $overrides = []): ProductReview
    {
        return ProductReview::create(array_merge([
            'product_id' => $this->product->id,
            'user_id' => $this->customer->id,
            'rating' => 5,
            'review' => 'Excellent product.',
            'status' => 'pending',
        ], $overrides));
    }

    public function test_customer_cannot_review_without_delivered_order(): void
    {
        $response = $this->post(
            route('customer.reviews.store', $this->product),
            $this->reviewData()
        );

        $response->assertSessionHas('error');

        $this->assertDatabaseMissing('product_reviews', [
            'product_id' => $this->product->id,
            'user_id' => $this->customer->id,
        ]);
    }

    public function test_customer_can_submit_review_after_delivered_order(): void
    {
        $this->createDeliveredOrder();

        $response = $this->post(
            route('customer.reviews.store', $this->product),
            $this->reviewData()
        );

        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('product_reviews', [
            'product_id' => $this->product->id,
            'user_id' => $this->customer->id,
            'rating' => 5,
            'status' => 'pending',
        ]);
    }

    public function test_customer_cannot_submit_duplicate_review(): void
    {
        $this->createDeliveredOrder();
        $this->createReview();

        $response = $this->post(
            route('customer.reviews.store', $this->product),
            $this->reviewData()
        );

        $response->assertSessionHasErrors('review');

        $this->assertDatabaseCount('product_reviews', 1);
    }

    public function test_customer_can_update_own_review(): void
    {
        $review = $this->createReview();

        $response = $this->put(
            route('customer.reviews.update', $review),
            $this->reviewData([
                'rating' => 4,
                'review' => 'Updated review.',
            ])
        );

        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('product_reviews', [
            'id' => $review->id,
            'rating' => 4,
            'review' => 'Updated review.',
            'status' => 'pending',
        ]);
    }

    public function test_customer_can_delete_own_review(): void
    {
        $review = $this->createReview();

        $response = $this->delete(
            route('customer.reviews.destroy', $review)
        );

        $response->assertSessionHasNoErrors();

        $this->assertDatabaseMissing('product_reviews', [
            'id' => $review->id,
        ]);
    }

    public function test_customer_cannot_update_another_customers_review(): void
    {
        $anotherCustomer = User::factory()->create([
            'role' => User::ROLE_CUSTOMER,
            'is_active' => true,
        ]);

        $review = $this->createReview([
            'user_id' => $anotherCustomer->id,
        ]);

        $response = $this->put(
            route('customer.reviews.update', $review),
            $this->reviewData()
        );

        $response->assertForbidden();
    }

    public function test_customer_cannot_delete_another_customers_review(): void
    {
        $anotherCustomer = User::factory()->create([
            'role' => User::ROLE_CUSTOMER,
            'is_active' => true,
        ]);

        $review = $this->createReview([
            'user_id' => $anotherCustomer->id,
        ]);

        $response = $this->delete(
            route('customer.reviews.destroy', $review)
        );

        $response->assertForbidden();

        $this->assertDatabaseHas('product_reviews', [
            'id' => $review->id,
        ]);
    }

    public function test_admin_can_approve_review(): void
    {
        $review = $this->createReview();

        $response = $this->actingAs($this->admin)->patch(
            route('admin.reviews.approve', $review)
        );

        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('product_reviews', [
            'id' => $review->id,
            'status' => 'approved',
        ]);
    }

    public function test_admin_can_reject_review(): void
    {
        $review = $this->createReview();

        $response = $this->actingAs($this->admin)->patch(
            route('admin.reviews.reject', $review)
        );

        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('product_reviews', [
            'id' => $review->id,
            'status' => 'rejected',
        ]);
    }

    public function test_admin_can_delete_review(): void
    {
        $review = $this->createReview();

        $response = $this->actingAs($this->admin)->delete(
            route('admin.reviews.destroy', $review)
        );

        $response->assertSessionHasNoErrors();

        $this->assertDatabaseMissing('product_reviews', [
            'id' => $review->id,
        ]);
    }
}
