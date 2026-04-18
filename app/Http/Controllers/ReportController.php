<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $start = $request->input('start', now()->subDays(30)->toDateString());
        $end = $request->input('end', now()->toDateString());

        $sales = Invoice::forTenant()
            ->whereDate('issued_at', '>=', $start)
            ->whereDate('issued_at', '<=', $end)
            ->orderBy('issued_at', 'desc')
            ->get();

        $productSales = InvoiceItem::forTenant()
            ->selectRaw('product_id, sum(quantity) as quantity_sold, sum(total) as revenue')
            ->groupBy('product_id')
            ->with('product')
            ->get();

        return view('reports.index', compact('sales', 'productSales', 'start', 'end'));
    }

    public function customer($id)
    {
        $customer = Customer::forTenant()->findOrFail($id);
        $invoices = Invoice::forTenant()->where('customer_id', $customer->id)->get();

        return view('reports.customer', compact('customer', 'invoices'));
    }

    public function product($id)
    {
        $product = Product::forTenant()->findOrFail($id);
        $items = InvoiceItem::forTenant()->where('product_id', $product->id)->with('invoice')->get();

        return view('reports.product', compact('product', 'items'));
    }
}
