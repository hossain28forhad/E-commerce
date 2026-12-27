<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductVariationManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected Product $product;

    protected function setUp(): void
    {
        parent::setUp();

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

        $this->actingAs($this->admin);
    }

    private function variationData(array $overrides = []): array
    {
        return array_merge([
            'product_id' => $this->product->id,
            'sku' => 'TSHIRT-RED-M',
            'size' => 'M',
            'color' => 'Red',
            'price' => 1200,
            'discount_price' => 1000,
            'stock_quantity' => 20,
            'is_active' => 1,
        ], $overrides);
    }

    public function test_admin_can_view_product_variations_page(): void
    {
        $response = $this->get(route('admin.product-variations.index'));

        $response->assertOk();
        $response->assertViewIs('admin.product-variations.index');
    }

    public function test_admin_can_view_variation_data(): void
    {
        ProductVariation::create($this->variationData());

        $response = $this->getJson(
            route('admin.product-variations.data')
        );

        $response->assertOk()
            ->assertJsonPath('data.0.sku', 'TSHIRT-RED-M')
            ->assertJsonPath('data.0.product', 'Test T-Shirt');
    }

    public function test_admin_can_create_product_variation(): void
    {
        $response = $this->postJson(
            route('admin.product-variations.store'),
            $this->variationData()
        );

        $response->assertCreated()
            ->assertJsonPath('success', true);

        $this->assertDatabaseHas('product_variations', [
            'sku' => 'TSHIRT-RED-M',
            'size' => 'M',
            'color' => 'Red',
        ]);
    }

    public function test_admin_can_update_product_variation(): void
    {
        $variation = ProductVariation::create(
            $this->variationData()
        );

        $response = $this->putJson(
            route('admin.product-variations.update', $variation),
            $this->variationData([
                'sku' => 'TSHIRT-BLUE-L',
                'size' => 'L',
                'color' => 'Blue',
                'price' => 1500,
                'discount_price' => 1300,
                'stock_quantity' => 30,
            ])
        );

        $response->assertOk()
            ->assertJsonPath('success', true);

        $this->assertDatabaseHas('product_variations', [
            'id' => $variation->id,
            'sku' => 'TSHIRT-BLUE-L',
            'stock_quantity' => 30,
        ]);
    }

    public function test_admin_can_delete_product_variation(): void
    {
        $variation = ProductVariation::create(
            $this->variationData()
        );

        $response = $this->deleteJson(
            route('admin.product-variations.destroy', $variation)
        );

        $response->assertOk()
            ->assertJsonPath('success', true);

        $this->assertDatabaseMissing('product_variations', [
            'id' => $variation->id,
        ]);
    }

    public function test_duplicate_variation_sku_is_rejected(): void
    {
        ProductVariation::create($this->variationData());

        $response = $this->postJson(
            route('admin.product-variations.store'),
            $this->variationData([
                'size' => 'XL',
            ])
        );

        $response->assertUnprocessable()
            ->assertJsonValidationErrors('sku');
    }

    public function test_discount_price_cannot_be_greater_than_regular_price(): void
    {
        $response = $this->postJson(
            route('admin.product-variations.store'),
            $this->variationData([
                'sku' => 'TSHIRT-INVALID',
                'price' => 1500,
                'discount_price' => 1800,
            ])
        );

        $response->assertUnprocessable()
            ->assertJsonValidationErrors('discount_price');

        $this->assertDatabaseMissing('product_variations', [
            'sku' => 'TSHIRT-INVALID',
        ]);
    }

    public function test_variation_requires_size_or_color(): void
    {
        $response = $this->postJson(
            route('admin.product-variations.store'),
            $this->variationData([
                'sku' => 'TSHIRT-NO-OPTION',
                'size' => null,
                'color' => null,
            ])
        );

        $response->assertUnprocessable();
    }
}
