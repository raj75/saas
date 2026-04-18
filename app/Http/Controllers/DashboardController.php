<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $tenantId = Auth::user()->shop_id;
        $setting = Setting::forTenant()->first();

        $todaySales = Invoice::forTenant()->whereDate('issued_at', now()->toDateString())->sum('total');
        $monthSales = Invoice::forTenant()->whereMonth('issued_at', now()->month)->sum('total');
        $totalRevenue = Invoice::forTenant()->sum('total');
        $recentInvoices = Invoice::forTenant()->latest('issued_at')->limit(6)->get();
        $lowStockProducts = Product::forTenant()->whereColumn('stock_quantity', '<=', 'low_stock_threshold')->get();

        return view('dashboard', compact('todaySales', 'monthSales', 'totalRevenue', 'recentInvoices', 'lowStockProducts', 'setting'));
    }
}
