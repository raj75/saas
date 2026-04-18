<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Product Sales') }}</h2>
                <p class="text-sm text-gray-600">Sales history for {{ $product->name }}.</p>
            </div>
            <a href="{{ route('reports.index') }}" class="inline-flex items-center rounded-md bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-200">Back to reports</a>
        </div>
    </x-slot>

    <x-flash-message />

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-3xl bg-white shadow-sm border border-slate-200 p-6">
                <h3 class="text-lg font-semibold text-slate-900">{{ $product->name }}</h3>
                <p class="text-sm text-slate-600">SKU: {{ $product->sku }} · Category: {{ $product->category ?? 'Uncategorized' }}</p>
                <div class="mt-6 overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">Invoice</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">Date</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-600">Quantity</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-600">Revenue</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 bg-white">
                            @forelse($items as $item)
                                <tr>
                                    <td class="px-4 py-4 text-sm font-medium text-slate-900">{{ $item->invoice?->invoice_number }}</td>
                                    <td class="px-4 py-4 text-sm text-slate-600">{{ $item->invoice?->issued_at?->format('M d, Y') }}</td>
                                    <td class="px-4 py-4 text-right text-sm text-slate-600">{{ $item->quantity }}</td>
                                    <td class="px-4 py-4 text-right text-sm font-semibold text-slate-900">₦{{ number_format($item->total, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-6 text-center text-sm text-slate-500">No sales recorded for this product.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
