<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Sales Reports') }}</h2>
                <p class="text-sm text-gray-600">View date-wise sales, product performance, and customer history.</p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('dashboard') }}" class="inline-flex items-center rounded-md bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-200">Dashboard</a>
            </div>
        </div>
    </x-slot>

    <x-flash-message />

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <form method="GET" action="{{ route('reports.index') }}" class="grid gap-4 sm:grid-cols-3">
                <div>
                    <x-input-label for="start" :value="__('From')" />
                    <x-text-input id="start" name="start" type="date" value="{{ $start }}" class="mt-1 block w-full" />
                </div>
                <div>
                    <x-input-label for="end" :value="__('To')" />
                    <x-text-input id="end" name="end" type="date" value="{{ $end }}" class="mt-1 block w-full" />
                </div>
                <div class="flex items-end">
                    <x-primary-button>{{ __('Filter') }}</x-primary-button>
                </div>
            </form>

            <section class="rounded-3xl bg-white p-6 shadow-sm border border-slate-200">
                <h3 class="text-lg font-semibold text-slate-900">Date-wise Sales</h3>
                <div class="mt-4 overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">Invoice</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">Customer</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">Issued</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-600">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 bg-white">
                            @forelse($sales as $invoice)
                                <tr>
                                    <td class="px-4 py-4 text-sm font-medium text-slate-900">{{ $invoice->invoice_number }}</td>
                                    <td class="px-4 py-4 text-sm text-slate-600">{{ $invoice->customer?->name ?? 'Walk-in' }}</td>
                                    <td class="px-4 py-4 text-sm text-slate-600">{{ $invoice->issued_at?->format('M d, Y') }}</td>
                                    <td class="px-4 py-4 text-right text-sm font-semibold text-slate-900">₦{{ number_format($invoice->total, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-6 text-center text-sm text-slate-500">No sales in this date range.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="rounded-3xl bg-white p-6 shadow-sm border border-slate-200">
                <h3 class="text-lg font-semibold text-slate-900">Product-wise Sales</h3>
                <div class="mt-4 overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">Product</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-600">Quantity Sold</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-600">Revenue</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-600">Details</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 bg-white">
                            @forelse($productSales as $item)
                                <tr>
                                    <td class="px-4 py-4 text-sm font-medium text-slate-900">{{ $item->product?->name ?? 'Unknown' }}</td>
                                    <td class="px-4 py-4 text-right text-sm text-slate-600">{{ $item->quantity_sold }}</td>
                                    <td class="px-4 py-4 text-right text-sm font-semibold text-slate-900">₦{{ number_format($item->revenue, 2) }}</td>
                                    <td class="px-4 py-4 text-right text-sm text-indigo-600 hover:text-indigo-500">
                                        <a href="{{ route('reports.products.show', $item->product_id) }}">View</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-6 text-center text-sm text-slate-500">No product sales recorded.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
