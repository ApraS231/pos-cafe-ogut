<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PosCheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_pos_checkout_creates_order()
    {
        // 1. Create a product manually
        Product::create([
            'name' => 'Test Product',
            'category' => 'Food',
            'price' => 10000,
            'is_available' => true,
        ]);

        $product = Product::first();

        $payload = [
            'customer_name' => 'Test Customer',
            'customer_wa' => '081234567890',
            'payment_method' => 'tunai',
            'cart' => [
                [
                    'id' => $product->id,
                    'qty' => 2,
                ]
            ]
        ];

        // 2. Hit the endpoint
        $response = $this->postJson(route('pos.checkout'), $payload);

        // 3. Assert success
        $response->assertStatus(200)
                 ->assertJson(['success' => true]);

        // 4. Verify database
        $this->assertDatabaseHas('orders', [
            'customer_name' => 'Test Customer',
            'total_amount' => 20000, // 10000 * 2
        ]);

        $this->assertDatabaseHas('order_items', [
            'product_id' => $product->id,
            'quantity' => 2,
            'price' => 10000,
        ]);
    }
}
