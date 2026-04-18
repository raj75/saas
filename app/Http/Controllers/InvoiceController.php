<?php

namespace App\Http\Controllers;

use App\Http\Requests\InvoiceRequest;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Product;
use App\Models\Setting;
use App\Models\StockHistory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InvoiceController extends Controller
{
    public function index()
    {
        $invoices = Invoice::forTenant()->latest('issued_at')->paginate(15);

        return view('invoices.index', compact('invoices'));
    }

    public function create()
    {
        $products = Product::forTenant()->orderBy('name')->get();
        $customers = Customer::forTenant()->orderBy('name')->get();
        $setting = Setting::forTenant()->first();

        return view('invoices.create', compact('products', 'customers', 'setting'));
    }

    public function store(InvoiceRequest $request)
    {
        $tenantId = Auth::user()->shop_id;
        $setting = Setting::forTenant()->first();
        $taxRate = $request->input('tax_rate', $setting?->tax_rate ?? 0);
        $discount = $request->input('discount', 0);
        $items = collect($request->input('items'))->filter(fn ($item) => isset($item['product_id'], $item['quantity']) && $item['quantity'] > 0);

        if ($items->isEmpty()) {
            return back()->withErrors(['items' => 'Add at least one product to the invoice.'])->withInput();
        }

        $invoice = null;
        DB::transaction(function () use ($request, $tenantId, $taxRate, $discount, $items, &$invoice) {
            $invoice = Invoice::create([
                'tenant_id' => $tenantId,
                'invoice_number' => 'INV-' . $tenantId . '-' . now()->format('YmdHis'),
                'customer_id' => $request->customer_id,
                'subtotal' => 0,
                'tax' => 0,
                'discount' => $discount,
                'total' => 0,
                'notes' => $request->notes,
                'issued_at' => now(),
                'status' => 'paid',
            ]);

            $subtotal = 0;

            foreach ($items as $item) {
                $product = Product::forTenant()->findOrFail($item['product_id']);
                $quantity = (int) $item['quantity'];

                if ($product->stock_quantity < $quantity) {
                    throw ValidationException::withMessages([
                        'items' => ["Not enough stock for product {$product->name}."],
                    ]);
                }

                $lineTotal = round($product->price * $quantity, 2);
                $subtotal += $lineTotal;

                InvoiceItem::create([
                    'tenant_id' => $tenantId,
                    'invoice_id' => $invoice->id,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_price' => $product->price,
                    'total' => $lineTotal,
                ]);

                $product->decrement('stock_quantity', $quantity);

                StockHistory::create([
                    'tenant_id' => $tenantId,
                    'product_id' => $product->id,
                    'change' => -$quantity,
                    'balance' => $product->stock_quantity,
                    'reason' => 'Sale via invoice ' . $invoice->invoice_number,
                ]);
            }

            $tax = round(max(0, $subtotal - $discount) * ($taxRate / 100), 2);
            $total = round($subtotal - $discount + $tax, 2);

            $invoice->update([
                'subtotal' => $subtotal,
                'tax' => $tax,
                'total' => $total,
            ]);
        });

        return redirect()->route('invoices.show', $invoice)->with('success', 'Invoice created successfully.');
    }

    public function show($id)
    {
        $invoice = Invoice::forTenant()->with(['items.product', 'customer'])->findOrFail($id);

        return view('invoices.show', compact('invoice'));
    }

    public function destroy($id)
    {
        $invoice = Invoice::forTenant()->findOrFail($id);
        $invoice->items()->delete();
        $invoice->delete();

        return redirect()->route('invoices.index')->with('success', 'Invoice deleted successfully.');
    }
}
