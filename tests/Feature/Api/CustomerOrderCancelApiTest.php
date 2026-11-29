<?php

namespace Tests\Feature\Api;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class CustomerOrderCancelApiTest extends TestCase
{
    use RefreshDatabase;

    private function createOrder(
        User $customer,
        string $status = 'pending'
    ): array {
        $category = Category::create([
            'name' => 'Elektronik',
            'slug' => 'elektronik',
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'sku' => 'SKU-CANCEL-001',
            'name' => 'Mouse Wireless',
            'slug' => 'mouse-wireless',
            'description' => 'Produk contoh',
            'price' => 150000,
            'stock' => 6,
            'is_active' => true,
        ]);

        $order = Order::create([
            'code' => 'ORD-CANCEL-001',
            'user_id' => $customer->id,
            'shipping_service_id' => null,
            'recipient_name' => 'Pelanggan',
            'phone' => '081234567890',
            'address' => 'Purwokerto',
            'shipping_courier' => 'JNE',
            'shipping_service' => 'REG',
            'shipping_eta' => '2-3 hari',
            'subtotal' => 300000,
            'shipping_cost' => 20000,
            'grand_total' => 320000,
            'status' => $status,
            'ordered_at' => now(),
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_name' => $product->name,
            'price' => 150000,
            'quantity' => 2,
            'subtotal' => 300000,
        ]);

        return [$order, $product];
    }

    public function test_customer_can_cancel_own_pending_order_and_stock_is_restored(): void
    {
        $customer = User::create([
            'name' => 'Pelanggan',
            'email' => 'customer@example.com',
            'password' => 'password123',
            'role' => 'customer',
        ]);

        Sanctum::actingAs($customer, ['customer']);

        [$order, $product] = $this->createOrder($customer);

        $response = $this->patchJson(
            "/api/v1/orders/{$order->id}/cancel"
        );

        $response->assertOk()
            ->assertJsonPath('data.status', 'cancelled');

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'cancelled',
        ]);

        $this->assertSame(8, $product->fresh()->stock);

        $this->assertDatabaseHas('stock_movements', [
            'product_id' => $product->id,
            'type' => 'IN',
            'quantity' => 2,
            'reference' => 'CANCEL-'.$order->code,
        ]);
    }

    public function test_customer_cannot_cancel_another_customers_order(): void
    {
        $owner = User::create([
            'name' => 'Pemilik',
            'email' => 'owner@example.com',
            'password' => 'password123',
            'role' => 'customer',
        ]);

        $otherCustomer = User::create([
            'name' => 'Customer Lain',
            'email' => 'other@example.com',
            'password' => 'password123',
            'role' => 'customer',
        ]);

        [$order, $product] = $this->createOrder($owner);

        Sanctum::actingAs($otherCustomer, ['customer']);

        $response = $this->patchJson(
            "/api/v1/orders/{$order->id}/cancel"
        );

        $response->assertNotFound();

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'pending',
        ]);

        $this->assertSame(6, $product->fresh()->stock);
    }

    public function test_customer_cannot_cancel_confirmed_order(): void
    {
        $customer = User::create([
            'name' => 'Pelanggan',
            'email' => 'customer@example.com',
            'password' => 'password123',
            'role' => 'customer',
        ]);

        Sanctum::actingAs($customer, ['customer']);

        [$order, $product] = $this->createOrder(
            $customer,
            'confirmed'
        );

        $response = $this->patchJson(
            "/api/v1/orders/{$order->id}/cancel"
        );

        $response->assertStatus(409);

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'confirmed',
        ]);

        $this->assertSame(6, $product->fresh()->stock);
    }
}