<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderProduct;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_uses_recorded_orders_and_inventory(): void
    {
        $customer = User::factory()->create(['name' => 'CedMasc Customer']);
        $product = Product::factory()->create([
            'name' => 'Everyday Beard Oil',
            'price' => 24.50,
            'quantity' => 3,
        ]);
        $order = Order::factory()->for($customer)->create([
            'date' => now()->toDateString(),
        ]);

        OrderProduct::factory()->for($order)->for($product)->create([
            'quantity' => 2,
        ]);

        $this->get(route('orders.dashboard'))
            ->assertOk()
            ->assertSee('$49.00')
            ->assertSee('CedMasc Customer')
            ->assertSee('Everyday Beard Oil')
            ->assertSee('2 sold')
            ->assertSee('3 left');
    }
}
