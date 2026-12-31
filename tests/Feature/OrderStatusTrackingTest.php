<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderStatusTrackingTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $customer;
    private Order $order;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);

        $this->customer = User::factory()->create([
            'role' => User::ROLE_CUSTOMER,
            'is_active' => true,
        ]);

        $this->order = Order::create([
            'user_id' => $this->customer->id,
            'order_number' => 'ORD-TEST-001',
            'customer_name' => $this->customer->name,
            'phone' => '01700000000',
            'email' => $this->customer->email,
            'shipping_address' => 'Dhaka, Bangladesh',
            'subtotal' => 1500,
            'shipping_charge' => 100,
            'discount' => 0,
            'total' => 1600,
            'payment_method' => 'cod',
            'payment_status' => 'pending',
            'order_status' => 'pending',
        ]);
    }

    public function test_admin_status_update_creates_history(): void
    {
        $this->actingAs($this->admin)
            ->put(route('admin.orders.update-status', $this->order), [
                'order_status' => 'processing',
                'payment_status' => 'pending',
            ])
            ->assertOk()
            ->assertJson([
                'success' => true,
            ]);

        $this->assertDatabaseHas('orders', [
            'id' => $this->order->id,
            'order_status' => 'processing',
        ]);

        $this->assertDatabaseHas('order_status_histories', [
            'order_id' => $this->order->id,
            'old_status' => 'pending',
            'new_status' => 'processing',
            'changed_by' => $this->admin->id,
        ]);
    }

    public function test_same_status_update_does_not_create_duplicate_history(): void
    {
        $this->actingAs($this->admin)
            ->put(route('admin.orders.update-status', $this->order), [
                'order_status' => 'pending',
                'payment_status' => 'pending',
            ])
            ->assertOk();

        $this->assertDatabaseCount('order_status_histories', 0);
    }

    public function test_customer_can_view_own_order_tracking(): void
    {
        OrderStatusHistory::create([
            'order_id' => $this->order->id,
            'old_status' => 'pending',
            'new_status' => 'processing',
            'changed_by' => $this->admin->id,
            'note' => 'Order is being processed.',
        ]);

        $this->actingAs($this->customer)
            ->get(route('customer.orders.show', $this->order))
            ->assertOk()
            ->assertSee('Order Tracking')
            ->assertSee('Processing')
            ->assertSee('Order is being processed.');
    }

    public function test_customer_cannot_view_another_customers_order_tracking(): void
    {
        $anotherCustomer = User::factory()->create([
            'role' => User::ROLE_CUSTOMER,
            'is_active' => true,
        ]);

        $this->actingAs($anotherCustomer)
            ->get(route('customer.orders.show', $this->order))
            ->assertForbidden();
    }

    public function test_guest_cannot_view_order_tracking(): void
    {
        $this->get(route('customer.orders.show', $this->order))
            ->assertRedirect(route('login'));
    }
}
