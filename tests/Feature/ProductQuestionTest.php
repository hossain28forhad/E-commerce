<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductQuestion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductQuestionTest extends TestCase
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

    private function createQuestion(array $overrides = []): ProductQuestion
    {
        return ProductQuestion::create(array_merge([
            'product_id' => $this->product->id,
            'user_id' => $this->customer->id,
            'question' => 'Is this product made of cotton?',
            'status' => 'pending',
        ], $overrides));
    }

    public function test_customer_can_submit_product_question(): void
    {
        $response = $this->post(
            route('customer.questions.store', $this->product),
            [
                'question' => 'Is this product made of cotton?',
            ]
        );

        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('product_questions', [
            'product_id' => $this->product->id,
            'user_id' => $this->customer->id,
            'question' => 'Is this product made of cotton?',
            'status' => 'pending',
        ]);
    }

    public function test_customer_cannot_submit_invalid_question(): void
    {
        $response = $this->post(
            route('customer.questions.store', $this->product),
            [
                'question' => 'Hi',
            ]
        );

        $response->assertSessionHasErrors('question');

        $this->assertDatabaseCount('product_questions', 0);
    }

    public function test_guest_cannot_submit_product_question(): void
    {
        auth()->logout();

        $response = $this->post(
            route('customer.questions.store', $this->product),
            [
                'question' => 'Is this product made of cotton?',
            ]
        );

        $response->assertRedirect(route('login'));

        $this->assertDatabaseCount('product_questions', 0);
    }

    public function test_customer_cannot_submit_duplicate_pending_question(): void
    {
        $this->createQuestion();

        $response = $this->post(
            route('customer.questions.store', $this->product),
            [
                'question' => 'Is this product made of cotton?',
            ]
        );

        $response->assertSessionHasErrors('question');

        $this->assertDatabaseCount('product_questions', 1);
    }

    public function test_customer_can_view_own_questions(): void
    {
        $question = $this->createQuestion();

        $response = $this->get(route('customer.questions.index'));

        $response->assertOk();
        $response->assertSee($question->question);
    }

    public function test_customer_can_delete_own_pending_question(): void
    {
        $question = $this->createQuestion();

        $response = $this->delete(
            route('customer.questions.destroy', $question)
        );

        $response->assertSessionHasNoErrors();

        $this->assertDatabaseMissing('product_questions', [
            'id' => $question->id,
        ]);
    }

    public function test_customer_cannot_delete_approved_question(): void
    {
        $question = $this->createQuestion([
            'status' => 'approved',
        ]);

        $response = $this->delete(
            route('customer.questions.destroy', $question)
        );

        $response->assertSessionHas('error');

        $this->assertDatabaseHas('product_questions', [
            'id' => $question->id,
        ]);
    }

    public function test_customer_cannot_delete_another_customers_question(): void
    {
        $anotherCustomer = User::factory()->create([
            'role' => User::ROLE_CUSTOMER,
            'is_active' => true,
        ]);

        $question = $this->createQuestion([
            'user_id' => $anotherCustomer->id,
        ]);

        $response = $this->delete(
            route('customer.questions.destroy', $question)
        );

        $response->assertForbidden();

        $this->assertDatabaseHas('product_questions', [
            'id' => $question->id,
        ]);
    }

    public function test_admin_can_answer_and_approve_question(): void
    {
        $question = $this->createQuestion();

        $response = $this->actingAs($this->admin)->put(
            route('admin.questions.answer', $question),
            [
                'answer' => 'Yes, this product is made of cotton.',
            ]
        );

        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('product_questions', [
            'id' => $question->id,
            'answer' => 'Yes, this product is made of cotton.',
            'answered_by' => $this->admin->id,
            'status' => 'approved',
        ]);

        $this->assertNotNull($question->fresh()->answered_at);
    }

    public function test_admin_can_approve_question(): void
    {
        $question = $this->createQuestion();

        $response = $this->actingAs($this->admin)->patch(
            route('admin.questions.approve', $question)
        );

        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('product_questions', [
            'id' => $question->id,
            'status' => 'approved',
        ]);
    }

    public function test_admin_can_reject_question(): void
    {
        $question = $this->createQuestion();

        $response = $this->actingAs($this->admin)->patch(
            route('admin.questions.reject', $question)
        );

        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('product_questions', [
            'id' => $question->id,
            'status' => 'rejected',
        ]);
    }

    public function test_admin_can_delete_question(): void
    {
        $question = $this->createQuestion();

        $response = $this->actingAs($this->admin)->delete(
            route('admin.questions.destroy', $question)
        );

        $response->assertSessionHasNoErrors();

        $this->assertDatabaseMissing('product_questions', [
            'id' => $question->id,
        ]);
    }
}
