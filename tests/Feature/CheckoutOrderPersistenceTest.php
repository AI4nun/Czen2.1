<?php

namespace Tests\Feature;

use App\Models\Ewallet;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutOrderPersistenceTest extends TestCase
{
    use RefreshDatabase;

    public function test_order_shipping_details_are_persisted_and_retries_do_not_repeat_side_effects(): void
    {
        $product = Product::create([
            'name' => 'Ceramic item',
            'price' => 10000,
            'stocks' => ['White' => 5],
            'solds' => ['White' => 0],
        ]);
        Ewallet::create(['id' => 1, 'balance' => 0, 'transactions' => []]);
        $payload = [
            'id' => 'ORD-RETRY-1',
            'contact' => 'customer@example.com',
            'email' => 'customer@example.com',
            'phone' => '08123456789',
            'address' => 'Jl. Merdeka 10',
            'city' => 'Malang',
            'province' => 'Jawa Timur',
            'postal' => '65100',
            'shipping_method' => 'Express Shipping',
            'shipping_cost' => 15000,
            'payment_method' => 'QRIS',
            'items' => [[
                'id' => $product->id,
                'name' => $product->name,
                'price' => 10000,
                'qty' => 1,
                'color' => 'White',
            ]],
            'total' => 25000,
        ];

        $this->postJson('/checkout/process', $payload)->assertOk();
        $this->postJson('/checkout/process', $payload)->assertConflict();

        $this->assertDatabaseHas('orders', [
            'id' => 'ORD-RETRY-1',
            'address' => 'Jl. Merdeka 10',
            'city' => 'Malang',
            'province' => 'Jawa Timur',
            'phone' => '08123456789',
            'shipping_method' => 'Express Shipping',
            'shipping_cost' => 15000,
        ]);
        $this->assertSame(4, $product->fresh()->stocks['White']);
        $this->assertSame(25000, Ewallet::find(1)->balance);
        $this->assertCount(1, Ewallet::find(1)->transactions);
    }
}
