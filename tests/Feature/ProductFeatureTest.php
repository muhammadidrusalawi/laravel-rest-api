<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ProductFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    /** @test */
    public function getProducts()
    {
        $this->getJson('/api/products')
            ->assertStatus(200);
    }

    /** @test */
    public function getProductById()
    {
        $product = Product::first();

        $this->getJson("/api/products/{$product->id}")
            ->assertStatus(200)
            ->assertJsonStructure([
                'message',
                'data' => [
                    'id',
                    'name',
                    'description',
                    'price',
                    'status',
                    'created_at',
                    'updated_at',
                ]
            ]);
    }

    /** @test */
    public function createProduct()
    {
        $admin = User::where('role', 'admin')->first();
        $this->actingAs($admin, 'api');

        $this->postJson('/api/products', [
            'name' => 'Macbook Pro',
            'description' => 'M2 Pro 16GB',
            'price' => 25000000.50,
            'status' => 'active',
        ])->assertStatus(201);
    }

    /** @test */
    public function priceMustBeNumeric()
    {
        $admin = User::where('role', 'admin')->first();
        $this->actingAs($admin, 'api');

        $this->postJson('/api/products', [
            'name' => 'Macbook',
            'price' => 'mahal',
        ])->assertStatus(422);
    }

    /** @test */
    public function updateProduct()
    {
        $admin = User::where('role', 'admin')->first();
        $this->actingAs($admin, 'api');

        $product = Product::first();

        $this->putJson("/api/products/{$product->id}", [
            'name' => 'Macbook Pro Updated',
            'price' => 27000000,
            'status' => $product->status,
        ])
            ->assertStatus(200)
            ->assertJsonPath('data.name', 'Macbook Pro Updated')
            ->assertJsonPath('data.price', '27000000.00');
    }

    /** @test */
    public function deleteProduct()
    {
        $admin = User::where('role', 'admin')->first();
        $this->actingAs($admin, 'api');

        $product = Product::first();

        $this->deleteJson("/api/products/{$product->id}")
            ->assertStatus(200);

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }
}
