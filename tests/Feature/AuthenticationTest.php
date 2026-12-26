<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_register(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Test Customer',
            'email' => 'customer@example.com',
            'phone' => '01700000000',
            'password' => 'Password@123',
            'password_confirmation' => 'Password@123',
        ]);

        $response->assertRedirect(route('customer.account'));

        $this->assertDatabaseHas('users', [
            'email' => 'customer@example.com',
            'role' => 'customer',
            'is_active' => true,
        ]);

        $this->assertAuthenticated();
    }

    public function test_customer_can_login(): void
    {
        $user = User::factory()->create([
            'role' => 'customer',
            'is_active' => true,
            'password' => 'Password@123',
        ]);

        $response = $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'Password@123',
        ]);

        $response->assertRedirect(route('customer.account'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_admin_can_login(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
            'password' => 'Password@123',
        ]);

        $response = $this->post(route('admin.login.store'), [
            'email' => $admin->email,
            'password' => 'Password@123',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
    }

    public function test_customer_cannot_access_admin_dashboard(): void
    {
        $customer = User::factory()->create([
            'role' => 'customer',
            'is_active' => true,
        ]);

        $response = $this->actingAs($customer)
            ->get(route('admin.dashboard'));

        $response->assertForbidden();
    }

    public function test_admin_can_access_admin_dashboard(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)
            ->get(route('admin.dashboard'));

        $response->assertOk();
    }

    public function test_inactive_customer_cannot_login(): void
    {
        $customer = User::factory()->create([
            'role' => 'customer',
            'is_active' => false,
            'password' => 'Password@123',
        ]);

        $response = $this->post(route('login.store'), [
            'email' => $customer->email,
            'password' => 'Password@123',
        ]);

        $response->assertSessionHasErrors();
        $this->assertGuest();
    }
}
