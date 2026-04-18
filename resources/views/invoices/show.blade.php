<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Invoice') }} {{ $invoice->invoice_number }}</h2>
                <p class="text-sm text-gray-600">Created on {{ $invoice->issued_at?->format('M d, Y H:i') }}</p>
            </div>
            <div class="space-x-2">
                <button onclick="window.print()" class="inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">Print</button>
                <a href="{{ route('invoices.index') }}" class="inline-flex items-center rounded-md bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-200">Back to invoices</a>
            </div>
        </div>
    </x-slot>

    <x-flash-message />

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-3xl bg-white shadow-sm border border-slate-200 p-6 print:border-none print:shadow-none">
                <div class="grid gap-6 lg:grid-cols-2">
                    <div>
                        <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-500">Billing</h3>
                        <p class="mt-2 text-lg font-semibold text-slate-900">{{ $invoice->customer?->name ?? 'Walk-in' }}</p>
                        <p class="text-sm text-slate-600">{{ $invoice->customer?->email }}</p>
                        <p class="text-sm text-slate-600">{{ $invoice->customer?->phone }}</p>
                    </div>
                    <div class="text-right">
                        <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-500">Totals</h3>
                        <p class="mt-2 text-lg font-semibold text-slate-900">Subtotal: ₦{{ number_format($invoice->subtotal, 2) }}</p>
                        <p class="text-sm text-slate-600">Tax: ₦{{ number_format($invoice->tax, 2) }}</p>
                        <p class="text-sm text-slate-600">Discount: ₦{{ number_format($invoice->discount, 2) }}</p>
                        <p class="mt-3 text-2xl font-semibold text-slate-900">Grand Total: ₦{{ number_format($invoice->total, 2) }}</p>
                    </div>
                </div>

                <div class="mt-8 overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">Product</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">Qty</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-600">Unit</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-600">Line Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 bg-white">
                            @foreach($invoice->items as $item)
                                <tr>
                                    <td class="px-4 py-4 text-sm text-slate-900">{{ $item->product?->name }}</td>
                                    <td class="px-4 py-4 text-sm text-slate-600">{{ $item->quantity }}</td>
                                    <td class="px-4 py-4 text-right text-sm text-slate-900">₦{{ number_format($item->unit_price, 2) }}</td>
                                    <td class="px-4 py-4 text-right text-sm font-semibold text-slate-900">₦{{ number_format($item->total, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if($invoice->notes)
                    <div class="mt-8 rounded-2xl bg-slate-50 p-4 text-sm text-slate-700">
                        <p class="font-semibold text-slate-900">Notes</p>
                        <p class="mt-2">{{ $invoice->notes }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
