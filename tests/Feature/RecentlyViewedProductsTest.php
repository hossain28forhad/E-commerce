<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RecentlyViewedProductsTest extends TestCase
{
    use RefreshDatabase;

    private function createCategory(): Category
    {
        return Category::create([
            'name' => 'Electronics',
            'slug' => 'electronics',
            'is_active' => true,
        ]);
    }

    private function createProduct(Category $category, string $name): Product
    {
        return Product::create([
            'category_id' => $category->id,
            'name' => $name,
            'slug' => strtolower(str_replace(' ', '-', $name)),
            'sku' => strtoupper(str_replace(' ', '-', $name)),
            'price' => 1000,
            'stock_quantity' => 10,
            'is_active' => true,
            'is_featured' => false,
        ]);
    }

    public function test_viewing_product_saves_it_to_recently_viewed_session(): void
    {
        $category = $this->createCategory();
        $product = $this->createProduct($category, 'Test Product');

        $response = $this->get(route('products.show', $product->slug));

        $response->assertOk();
        $response->assertSessionHas('recently_viewed', [
            $product->id,
        ]);
    }

    public function test_viewing_same_product_twice_does_not_create_duplicate(): void
    {
        $category = $this->createCategory();

        $first = $this->createProduct($category, 'First Product');
        $second = $this->createProduct($category, 'Second Product');

        $this->get(route('products.show', $first->slug));
        $this->get(route('products.show', $second->slug));

        $response = $this->get(route('products.show', $first->slug));

        $response->assertOk();

        $response->assertSessionHas('recently_viewed', [
            $first->id,
            $second->id,
        ]);
    }

    public function test_recently_viewed_products_are_limited_to_eight(): void
    {
        $category = $this->createCategory();

        $products = [];

        for ($i = 1; $i <= 10; $i++) {
            $products[] = $this->createProduct(
                $category,
                "Product {$i}"
            );
        }

        foreach ($products as $product) {
            $response = $this->get(route('products.show', $product->slug));
            $response->assertOk();
        }

        $response->assertSessionHas('recently_viewed', function ($viewed) use ($products) {
            return count($viewed) === 8
                && $viewed[0] === $products[9]->id
                && $viewed[7] === $products[2]->id;
        });
    }

    public function test_inactive_products_are_not_displayed_in_recently_viewed_list(): void
    {
        $category = $this->createCategory();

        $activeProduct = $this->createProduct($category, 'Active Product');
        $inactiveProduct = $this->createProduct($category, 'Inactive Product');

        $inactiveProduct->update([
            'is_active' => false,
        ]);

        $response = $this->withSession([
            'recently_viewed' => [
                $inactiveProduct->id,
                $activeProduct->id,
            ],
        ])->get(route('products.show', $activeProduct->slug));

        $response->assertOk();

        $response->assertDontSee('Inactive Product');
        $response->assertSee('Active Product');
    }
}
