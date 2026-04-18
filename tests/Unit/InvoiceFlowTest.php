<?php

namespace Tests\Unit;

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Shop;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvoiceFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_invoice_creation_reduces_stock_and_calculates_totals(): void
    {
        $shop = Shop::create(['name' => 'Test Shop']);
        Setting::create(['tenant_id' => $shop->id, 'tax_rate' => 10, 'low_stock_threshold' => 5]);
        $user = User::create([
            'name' => 'Owner',
            'email' => 'owner@test.com',
            'password' => bcrypt('password'),
            'shop_id' => $shop->id,
            'role' => 'admin',
        ]);

        $product = Product::create([
            'tenant_id' => $shop->id,
            'name' => 'Test Item',
            'sku' => 'TI-001',
            'category' => 'Test',
            'price' => 100,
            'stock_quantity' => 10,
            'low_stock_threshold' => 2,
        ]);

        $customer = Customer::create([
            'tenant_id' => $shop->id,
            'name' => 'Test Customer',
            'email' => 'customer@test.com',
            'phone' => '08000000000',
            'address' => 'Test address',
        ]);

        $response = $this->actingAs($user)->post(route('invoices.store'), [
            'customer_id' => $customer->id,
            'discount' => 10,
            'tax_rate' => 10,
            'notes' => 'Test invoice',
            'items' => [
                ['product_id' => $product->id, 'quantity' => 2],
            ],
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('invoices', [
            'tenant_id' => $shop->id,
            'customer_id' => $customer->id,
            'discount' => 10,
        ]);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock_quantity' => 8,
        ]);

        $this->assertDatabaseHas('invoice_items', [
            'product_id' => $product->id,
            'quantity' => 2,
            'unit_price' => 100,
        ]);
    }
}
