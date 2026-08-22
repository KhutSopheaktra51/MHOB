<?php

namespace Tests\Feature;

use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_category(): void
    {
        $response = $this->postJson('/api/categories', [
            'name' => 'Drinks',
            'description' => 'Hot and cold beverages',
        ]);

        $response
            ->assertCreated()
            ->assertJsonPath('category.name', 'Drinks')
            ->assertJsonPath(
                'category.description',
                'Hot and cold beverages'
            );

        $this->assertDatabaseHas('categories', [
            'name' => 'Drinks',
        ]);
    }

    public function test_can_list_categories(): void
    {
        Category::create([
            'name' => 'Desserts',
            'description' => 'Sweet dishes',
        ]);

        $response = $this->getJson('/api/categories');

        $response
            ->assertOk()
            ->assertJsonPath('data.0.name', 'Desserts');
    }

    public function test_can_show_category(): void
    {
        $category = Category::create([
            'name' => 'Appetizers',
        ]);

        $this->getJson("/api/categories/{$category->id}")
            ->assertOk()
            ->assertJsonPath('data.name', 'Appetizers');
    }

    public function test_name_is_required(): void
    {
        $this->postJson('/api/categories', [
            'description' => 'Missing name',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('name');
    }

    public function test_category_name_must_be_unique(): void
    {
        Category::create([
            'name' => 'Drinks',
        ]);

        $this->postJson('/api/categories', [
            'name' => 'Drinks',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('name');
    }

    public function test_can_update_category_without_name_conflicting_with_itself(): void
    {
        $category = Category::create([
            'name' => 'Drinks',
            'description' => 'Old description',
        ]);

        $response = $this->putJson(
            "/api/categories/{$category->id}",
            [
                'name' => 'Drinks',
                'description' => 'Updated description',
            ]
        );

        $response
            ->assertOk()
            ->assertJsonPath(
                'category.description',
                'Updated description'
            );

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'Drinks',
            'description' => 'Updated description',
        ]);
    }

    public function test_update_cannot_use_another_category_name(): void
    {
        Category::create([
            'name' => 'Drinks',
        ]);

        $desserts = Category::create([
            'name' => 'Desserts',
        ]);

        $this->putJson(
            "/api/categories/{$desserts->id}",
            [
                'name' => 'Drinks',
            ]
        )
            ->assertUnprocessable()
            ->assertJsonValidationErrors('name');
    }

    public function test_can_delete_category(): void
    {
        $category = Category::create([
            'name' => 'Drinks',
        ]);

        $this->deleteJson("/api/categories/{$category->id}")
            ->assertOk()
            ->assertJson([
                'message' => 'Category deleted successfully.',
            ]);

        $this->assertDatabaseMissing('categories', [
            'id' => $category->id,
        ]);
    }

    public function test_nonexistent_category_returns_404(): void
    {
        $this->getJson('/api/categories/999999')
            ->assertNotFound();
    }
}