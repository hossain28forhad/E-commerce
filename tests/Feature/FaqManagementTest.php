<?php

namespace Tests\Feature;

use App\Models\Faq;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FaqManagementTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);
    }

    public function test_admin_can_view_faq_management_page(): void
    {
        $this->actingAs($this->admin())
            ->get(route('admin.faqs.index'))
            ->assertOk();
    }

    public function test_admin_can_create_faq(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.faqs.store'), [
                'question' => 'How can I place an order?',
                'answer' => 'You can place an order from our shop.',
                'category' => 'Orders',
                'sort_order' => 1,
                'is_active' => 1,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('faqs', [
            'question' => 'How can I place an order?',
            'category' => 'Orders',
            'is_active' => 1,
        ]);
    }

    public function test_admin_can_update_faq(): void
    {
        $faq = Faq::create([
            'question' => 'Old question?',
            'answer' => 'Old answer.',
            'category' => 'General',
            'sort_order' => 0,
            'is_active' => true,
        ]);

        $this->actingAs($this->admin())
            ->put(route('admin.faqs.update', $faq), [
                'question' => 'Updated question?',
                'answer' => 'Updated answer.',
                'category' => 'Orders',
                'sort_order' => 2,
                'is_active' => 1,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('faqs', [
            'id' => $faq->id,
            'question' => 'Updated question?',
            'category' => 'Orders',
        ]);
    }

    public function test_admin_can_toggle_faq_status(): void
    {
        $faq = Faq::create([
            'question' => 'Test question?',
            'answer' => 'Test answer.',
            'is_active' => true,
        ]);

        $this->actingAs($this->admin())
            ->patch(route('admin.faqs.toggle-status', $faq))
            ->assertRedirect();

        $this->assertDatabaseHas('faqs', [
            'id' => $faq->id,
            'is_active' => 0,
        ]);
    }

    public function test_admin_can_delete_faq(): void
    {
        $faq = Faq::create([
            'question' => 'Delete question?',
            'answer' => 'Delete answer.',
        ]);

        $this->actingAs($this->admin())
            ->delete(route('admin.faqs.destroy', $faq))
            ->assertRedirect();

        $this->assertDatabaseMissing('faqs', [
            'id' => $faq->id,
        ]);
    }

    public function test_guest_can_view_active_faqs(): void
    {
        Faq::create([
            'question' => 'Active question?',
            'answer' => 'Active answer.',
            'is_active' => true,
        ]);

        Faq::create([
            'question' => 'Inactive question?',
            'answer' => 'Inactive answer.',
            'is_active' => false,
        ]);

        $this->get(route('faqs.index'))
            ->assertOk()
            ->assertSee('Active question?')
            ->assertDontSee('Inactive question?');
    }

    public function test_guest_can_search_faqs(): void
    {
        Faq::create([
            'question' => 'How can I track my order?',
            'answer' => 'Visit your account.',
            'is_active' => true,
        ]);

        Faq::create([
            'question' => 'How can I return a product?',
            'answer' => 'Contact customer support.',
            'is_active' => true,
        ]);

        $this->get(route('faqs.index', ['search' => 'track']))
            ->assertOk()
            ->assertSee('How can I track my order?')
            ->assertDontSee('How can I return a product?');
    }

    public function test_guest_can_filter_faqs_by_category(): void
    {
        Faq::create([
            'question' => 'Order question?',
            'answer' => 'Order answer.',
            'category' => 'Orders',
            'is_active' => true,
        ]);

        Faq::create([
            'question' => 'Payment question?',
            'answer' => 'Payment answer.',
            'category' => 'Payments',
            'is_active' => true,
        ]);

        $this->get(route('faqs.index', ['category' => 'Orders']))
            ->assertOk()
            ->assertSee('Order question?')
            ->assertDontSee('Payment question?');
    }
}
