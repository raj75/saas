<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('Dashboard') }}
                </h2>
                <p class="text-sm text-gray-600 mt-1">Manage products, customers, billing, and reports for your shop.</p>
            </div>
        </div>
    </x-slot>

    <x-flash-message />

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="grid gap-6 lg:grid-cols-3">
                <div class="rounded-2xl bg-white p-6 shadow-sm border border-slate-200">
                    <h3 class="text-sm font-semibold text-slate-500">Daily Sales</h3>
                    <p class="mt-4 text-3xl font-semibold text-slate-900">₦{{ number_format($todaySales ?? 0, 2) }}</p>
                </div>
                <div class="rounded-2xl bg-white p-6 shadow-sm border border-slate-200">
                    <h3 class="text-sm font-semibold text-slate-500">Monthly Revenue</h3>
                    <p class="mt-4 text-3xl font-semibold text-slate-900">₦{{ number_format($monthSales ?? 0, 2) }}</p>
                </div>
                <div class="rounded-2xl bg-white p-6 shadow-sm border border-slate-200">
                    <h3 class="text-sm font-semibold text-slate-500">Total Revenue</h3>
                    <p class="mt-4 text-3xl font-semibold text-slate-900">₦{{ number_format($totalRevenue ?? 0, 2) }}</p>
                </div>
            </div>

            <div class="grid gap-6 xl:grid-cols-2">
                <section class="rounded-2xl bg-white p-6 shadow-sm border border-slate-200">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-slate-900">Recent Invoices</h3>
                        <a href="{{ route('invoices.index') }}" class="text-sm text-indigo-600 hover:text-indigo-500">View all</a>
                    </div>
                    <div class="mt-5 space-y-4">
                        @forelse($recentInvoices as $invoice)
                            <div class="rounded-xl border border-slate-200 p-4 flex items-center justify-between gap-4">
                                <div>
                                    <p class="text-sm font-semibold text-slate-900">{{ $invoice->invoice_number }}</p>
                                    <p class="text-sm text-slate-500">{{ optional($invoice->issued_at)->format('M d, Y H:i') }}</p>
                                </div>
                                <p class="text-right text-lg font-semibold text-slate-900">₦{{ number_format($invoice->total, 2) }}</p>
                            </div>
                        @empty
                            <p class="text-sm text-slate-500">No invoices yet.</p>
                        @endforelse
                    </div>
                </section>

                <section class="rounded-2xl bg-white p-6 shadow-sm border border-slate-200">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-slate-900">Low Stock Alerts</h3>
                        <a href="{{ route('products.index') }}" class="text-sm text-indigo-600 hover:text-indigo-500">Review inventory</a>
                    </div>
                    <div class="mt-5 space-y-4">
                        @forelse($lowStockProducts as $product)
                            <div class="rounded-xl border border-amber-200 bg-amber-50 p-4">
                                <p class="font-medium text-slate-900">{{ $product->name }}</p>
                                <p class="text-sm text-slate-600">Stock: {{ $product->stock_quantity }} | Threshold: {{ $product->low_stock_threshold }}</p>
                            </div>
                        @empty
                            <p class="text-sm text-slate-500">All products are stocked well.</p>
                        @endforelse
                    </div>
                </section>
            </div>

            <section class="rounded-2xl bg-white p-6 shadow-sm border border-slate-200">
                <h3 class="text-lg font-semibold text-slate-900">Shop Settings</h3>
                <div class="mt-4 text-sm text-slate-600 space-y-2">
                    <p><span class="font-semibold">Tax rate:</span> {{ $setting?->tax_rate ?? 0 }}%</p>
                    <p><span class="font-semibold">Low stock threshold:</span> {{ $setting?->low_stock_threshold ?? 5 }}</p>
                </div>
                <a href="{{ route('settings.edit') }}" class="inline-flex mt-4 items-center rounded-full bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">Edit settings</a>
            </section>
        </div>
    </div>
</x-app-layout>
