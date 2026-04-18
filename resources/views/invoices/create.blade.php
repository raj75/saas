<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Create Invoice') }}</h2>
                <p class="text-sm text-gray-600">Select products, add discounts, and save a new invoice.</p>
            </div>
            <a href="{{ route('invoices.index') }}" class="inline-flex items-center rounded-md bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-200">Back to invoices</a>
        </div>
    </x-slot>

    <x-flash-message />

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <form action="{{ route('invoices.store') }}" method="POST" class="space-y-6 bg-white p-6 rounded-3xl shadow-sm border border-slate-200">
                @csrf
                <div class="grid gap-6 lg:grid-cols-2">
                    <div>
                        <x-input-label for="customer_id" :value="__('Customer')" />
                        <select id="customer_id" name="customer_id" class="mt-1 block w-full rounded-xl border-slate-300 bg-white px-3 py-2 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-indigo-500">
                            <option value="">Walk-in customer</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>{{ $customer->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <x-input-label for="discount" :value="__('Discount')" />
                        <x-text-input id="discount" name="discount" type="number" step="0.01" value="{{ old('discount', 0) }}" class="mt-1 block w-full" />
                        <x-input-error :messages="$errors->get('discount')" class="mt-2" />
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200 p-4">
                    <h3 class="text-base font-semibold text-slate-900">{{ __('Products') }}</h3>
                    <p class="text-sm text-slate-600">Select quantity for each product to add it to the invoice.</p>
                    <div class="mt-4 grid gap-4 lg:grid-cols-2">
                        @foreach($products as $product)
                            <div class="rounded-2xl border border-slate-200 p-4">
                                <div class="flex items-center justify-between gap-4">
                                    <div>
                                        <p class="font-semibold text-slate-900">{{ $product->name }}</p>
                                        <p class="text-sm text-slate-600">SKU: {{ $product->sku }}</p>
                                        <p class="text-sm text-slate-600">Price: ₦{{ number_format($product->price, 2) }}</p>
                                        <p class="text-sm text-slate-600">Stock: {{ $product->stock_quantity }}</p>
                                    </div>
                                    <div class="w-28">
                                        <x-input-label for="items[{{ $product->id }}][quantity]" :value="__('Qty')" />
                                        <x-text-input id="items[{{ $product->id }}][quantity]" name="items[{{ $product->id }}][quantity]" type="number" min="0" value="{{ old('items.' . $product->id . '.quantity', 0) }}" class="mt-1 block w-full" />
                                        <input type="hidden" name="items[{{ $product->id }}][product_id]" value="{{ $product->id }}" />
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="grid gap-6 lg:grid-cols-2">
                    <div>
                        <x-input-label for="tax_rate" :value="__('Tax Rate (%)')" />
                        <x-text-input id="tax_rate" name="tax_rate" type="number" step="0.01" value="{{ old('tax_rate', $setting?->tax_rate ?? 0) }}" class="mt-1 block w-full" />
                        <x-input-error :messages="$errors->get('tax_rate')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="notes" :value="__('Notes')" />
                        <textarea id="notes" name="notes" rows="3" class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('notes') }}</textarea>
                    </div>
                </div>

                <div class="flex justify-end">
                    <x-primary-button>{{ __('Save Invoice') }}</x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
