<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Shop;
use App\Models\StockHistory;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $shop = Shop::create(['name' => 'Demo Retail Shop']);

        Setting::create([
            'tenant_id' => $shop->id,
            'tax_rate' => 12.5,
            'low_stock_threshold' => 5,
        ]);

        User::create([
            'name' => 'Owner Admin',
            'email' => 'owner@example.com',
            'password' => Hash::make('password'),
            'shop_id' => $shop->id,
            'role' => 'admin',
        ]);

        $products = collect([
            ['name' => 'Wireless Mouse', 'sku' => 'WM-001', 'category' => 'Accessories', 'price' => 29.99, 'stock_quantity' => 60],
            ['name' => 'USB-C Charger', 'sku' => 'UC-002', 'category' => 'Electronics', 'price' => 19.99, 'stock_quantity' => 45],
            ['name' => 'Receipt Paper Roll', 'sku' => 'RP-003', 'category' => 'Stationery', 'price' => 4.99, 'stock_quantity' => 120],
        ])->map(fn ($product) => Product::create(array_merge($product, ['tenant_id' => $shop->id, 'low_stock_threshold' => 10])));

        $customers = collect([
            ['name' => 'Amina Bello', 'phone' => '08012345678', 'email' => 'amina@example.com', 'address' => 'Lagos, Nigeria'],
            ['name' => 'James Udoh', 'phone' => '08123456789', 'email' => 'james@example.com', 'address' => 'Abuja, Nigeria'],
        ])->map(fn ($customer) => Customer::create(array_merge($customer, ['tenant_id' => $shop->id])));

        $invoice = Invoice::create([
            'tenant_id' => $shop->id,
            'invoice_number' => 'INV-1-202601010001',
            'customer_id' => $customers->first()->id,
            'subtotal' => 79.97,
            'tax' => 9.99,
            'discount' => 0,
            'total' => 89.96,
            'notes' => 'Sample invoice for demo.',
            'issued_at' => now()->subDays(2),
            'status' => 'paid',
        ]);

        InvoiceItem::create([
            'tenant_id' => $shop->id,
            'invoice_id' => $invoice->id,
            'product_id' => $products->first()->id,
            'quantity' => 2,
            'unit_price' => 29.99,
            'total' => 59.98,
        ]);

        InvoiceItem::create([
            'tenant_id' => $shop->id,
            'invoice_id' => $invoice->id,
            'product_id' => $products->last()->id,
            'quantity' => 4,
            'unit_price' => 4.99,
            'total' => 19.96,
        ]);

        StockHistory::create([
            'tenant_id' => $shop->id,
            'product_id' => $products->first()->id,
            'change' => -2,
            'balance' => 58,
            'reason' => 'Seed invoice sale',
        ]);

        StockHistory::create([
            'tenant_id' => $shop->id,
            'product_id' => $products->last()->id,
            'change' => -4,
            'balance' => 116,
            'reason' => 'Seed invoice sale',
        ]);
    }
}
