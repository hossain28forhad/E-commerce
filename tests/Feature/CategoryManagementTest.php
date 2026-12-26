<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryManagementTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);
    }

    public function test_admin_can_view_categories_page(): void
    {
        $this->actingAs($this->admin())
            ->get(route('admin.categories.index'))
            ->assertOk();
    }

    public function test_admin_can_create_category(): void
    {
        $this->actingAs($this->admin())
            ->postJson(route('admin.categories.store'), [
                'name' => 'Men Fashion',
                'description' => 'Mens clothing',
                'is_active' => true,
            ])
            ->assertCreated();

        $this->assertDatabaseHas('categories', [
            'name' => 'Men Fashion',
            'slug' => 'men-fashion',
            'is_active' => 1,
        ]);
    }

    public function test_admin_can_view_categories_data(): void
    {
        Category::create([
            'name' => 'Women Fashion',
            'slug' => 'women-fashion',
            'is_active' => true,
        ]);

        $this->actingAs($this->admin())
            ->getJson(route('admin.categories.data'))
            ->assertOk()
            ->assertJsonFragment([
                'name' => 'Women Fashion',
                'slug' => 'women-fashion',
            ]);
    }

    public function test_admin_can_update_category(): void
    {
        $category = Category::create([
            'name' => 'Old Name',
            'slug' => 'old-name',
            'is_active' => true,
        ]);

        $this->actingAs($this->admin())
            ->putJson(route('admin.categories.update', $category), [
                'name' => 'New Name',
                'slug' => 'new-name',
                'description' => 'Updated description',
                'is_active' => false,
            ])
            ->assertOk();

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'New Name',
            'slug' => 'new-name',
            'is_active' => 0,
        ]);
    }

    public function test_admin_can_delete_category(): void
    {
        $category = Category::create([
            'name' => 'Delete Me',
            'slug' => 'delete-me',
            'is_active' => true,
        ]);

        $this->actingAs($this->admin())
            ->deleteJson(route('admin.categories.destroy', $category))
            ->assertOk();

        $this->assertDatabaseMissing('categories', [
            'id' => $category->id,
        ]);
    }

    public function test_guest_cannot_access_categories(): void
    {
        $this->get(route('admin.categories.index'))
            ->assertRedirect();
    }
}
