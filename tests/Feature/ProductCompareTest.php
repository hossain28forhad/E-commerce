<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductCompareTest extends TestCase
{
    use RefreshDatabase;

    protected Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->category = Category::create([
            'name' => 'Test Category',
            'slug' => 'test-category',
            'description' => 'Test category',
            'is_active' => true,
        ]);
    }

    private function createProduct(array $overrides = []): Product
    {
        $number = Product::count() + 1;

        return Product::create(array_merge([
            'category_id' => $this->category->id,
            'name' => "Test Product {$number}",
            'slug' => "test-product-{$number}",
            'sku' => "TEST-{$number}",
            'price' => 1500,
            'stock_quantity' => 20,
            'is_active' => true,
            'is_featured' => false,
        ], $overrides));
    }

    public function test_guest_can_add_product_to_comparison(): void
    {
        $product = $this->createProduct();

        $response = $this->post(route('compare.store', $product));

        $response->assertRedirect();

        $response->assertSessionHas('compare_products', [
            $product->id,
        ]);
    }

    public function test_customer_can_add_product_to_comparison(): void
    {
        $customer = User::factory()->create([
            'role' => User::ROLE_CUSTOMER,
            'is_active' => true,
        ]);

        $product = $this->createProduct();

        $response = $this->actingAs($customer)
            ->post(route('compare.store', $product));

        $response->assertRedirect();

        $response->assertSessionHas('compare_products', [
            $product->id,
        ]);
    }

    public function test_duplicate_product_cannot_be_added_twice(): void
    {
        $product = $this->createProduct();

        $this->withSession([
            'compare_products' => [$product->id],
        ]);

        $response = $this->post(route('compare.store', $product));

        $response->assertRedirect()
            ->assertSessionHas('info');

        $response->assertSessionHas('compare_products', [
            $product->id,
        ]);
    }

    public function test_comparison_is_limited_to_four_products(): void
    {
        $products = [];

        for ($i = 1; $i <= 5; $i++) {
            $products[] = $this->createProduct();
        }

        $this->withSession([
            'compare_products' => [
                $products[0]->id,
                $products[1]->id,
                $products[2]->id,
                $products[3]->id,
            ],
        ]);

        $response = $this->post(
            route('compare.store', $products[4])
        );

        $response->assertRedirect()
            ->assertSessionHas('error');

        $response->assertSessionHas('compare_products', [
            $products[0]->id,
            $products[1]->id,
            $products[2]->id,
            $products[3]->id,
        ]);
    }

    public function test_product_can_be_removed_from_comparison(): void
    {
        $productOne = $this->createProduct();
        $productTwo = $this->createProduct();

        $this->withSession([
            'compare_products' => [
                $productOne->id,
                $productTwo->id,
            ],
        ]);

        $response = $this->delete(
            route('compare.destroy', $productOne)
        );

        $response->assertRedirect()
            ->assertSessionHas('compare_products', [
                $productTwo->id,
            ]);
    }

    public function test_comparison_list_can_be_cleared(): void
    {
        $productOne = $this->createProduct();
        $productTwo = $this->createProduct();

        $this->withSession([
            'compare_products' => [
                $productOne->id,
                $productTwo->id,
            ],
        ]);

        $response = $this->delete(route('compare.clear'));

        $response->assertRedirect();

        $response->assertSessionMissing('compare_products');
    }

    public function test_inactive_product_cannot_be_added_to_comparison(): void
    {
        $product = $this->createProduct([
            'is_active' => false,
        ]);

        $response = $this->post(route('compare.store', $product));

        $response->assertRedirect()
            ->assertSessionHas('error');

        $response->assertSessionMissing('compare_products');
    }
}
