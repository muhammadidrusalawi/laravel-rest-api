<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class OrderFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    /** @test */
    public function createOrder()
    {
        $products = Product::take(2)->get();

        $payload = [
            'customer_name' => 'Alexander Asep',
            'customer_email' => 'alex@gmail.com',
            'items' => [
                [
                    'product_id' => $products[0]->id,
                    'qty' => 2,
                ],
                [
                    'product_id' => $products[1]->id,
                    'qty' => 1,
                ]
            ]
        ];

        $this->postJson('/api/orders', $payload)
            ->assertStatus(201)
            ->assertJsonStructure([
                'message',
                'data' => [
                    'id',
                    'status',
                    'customer' => [
                        'name',
                        'email',
                    ],
                    'summary' => [
                        'items_count',
                        'total_price',
                    ],
                    'items' => [
                        '*' => [
                            'product' => [
                                'id',
                                'name',
                                'price',
                            ],
                            'qty',
                            'subtotal',
                        ]
                    ],
                    'created_at',
                ]
            ]);
    }

    /** @test */
    public function getOrders()
    {
        $admin = User::where('role', 'admin')->first();
        $this->actingAs($admin, 'api');

        $this->getJson('/api/orders')
            ->assertStatus(200)
            ->assertJsonStructure([
                'message',
                'data' => [
                    '*' => [
                        'id',
                        'status',
                        'customer' => [
                            'name',
                            'email',
                        ],
                        'summary' => [
                            'items_count',
                            'total_price',
                        ],
                        'items' => [
                            '*' => [
                                'product' => [
                                    'id',
                                    'name',
                                    'price',
                                ],
                                'qty',
                                'subtotal',
                            ]
                        ],
                        'created_at',
                    ]
                ]
            ]);
    }

    /** @test */
    public function getOrderById()
    {
        $admin = User::where('role', 'admin')->first();
        $this->actingAs($admin, 'api');

        $products = Product::take(1)->get();

        $orderResponse = $this->postJson('/api/orders', [
            'customer_name' => 'Alexander Asep',
            'customer_email' => 'alex@gmail.com',
            'items' => [
                [
                    'product_id' => $products[0]->id,
                    'qty' => 1,
                ]
            ]
        ])->json('data');

        $this->getJson("/api/orders/{$orderResponse['id']}")
            ->assertStatus(200)
            ->assertJsonStructure([
                'message',
                'data' => [
                    'id',
                    'status',
                    'customer' => [
                        'name',
                        'email',
                    ],
                    'summary' => [
                        'items_count',
                        'total_price',
                    ],
                    'items' => [
                        '*' => [
                            'product' => [
                                'id',
                                'name',
                                'price',
                            ],
                            'qty',
                            'subtotal',
                        ]
                    ],
                    'created_at',
                ]
            ]);
    }
}
