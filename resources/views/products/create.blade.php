<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Create Product') }}</h2>
                <p class="text-sm text-gray-600">Add a new item to your inventory.</p>
            </div>
            <a href="{{ route('products.index') }}" class="inline-flex items-center rounded-md bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-200">Back to products</a>
        </div>
    </x-slot>

    <x-flash-message />

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-3xl bg-white shadow-sm border border-slate-200 p-6">
                <form action="{{ route('products.store') }}" method="POST" class="space-y-6">
                    @csrf
                    <div>
                        <x-input-label for="name" :value="__('Product Name')" />
                        <x-text-input id="name" name="name" type="text" value="{{ old('name') }}" class="mt-1 block w-full" required />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="sku" :value="__('SKU')" />
                        <x-text-input id="sku" name="sku" type="text" value="{{ old('sku') }}" class="mt-1 block w-full" required />
                        <x-input-error :messages="$errors->get('sku')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="category" :value="__('Category')" />
                        <x-text-input id="category" name="category" type="text" value="{{ old('category') }}" class="mt-1 block w-full" />
                        <x-input-error :messages="$errors->get('category')" class="mt-2" />
                    </div>
                    <div class="grid gap-6 md:grid-cols-2">
                        <div>
                            <x-input-label for="price" :value="__('Price')" />
                            <x-text-input id="price" name="price" type="number" step="0.01" value="{{ old('price', 0) }}" class="mt-1 block w-full" required />
                            <x-input-error :messages="$errors->get('price')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="stock_quantity" :value="__('Stock Quantity')" />
                            <x-text-input id="stock_quantity" name="stock_quantity" type="number" value="{{ old('stock_quantity', 0) }}" class="mt-1 block w-full" required />
                            <x-input-error :messages="$errors->get('stock_quantity')" class="mt-2" />
                        </div>
                    </div>
                    <div class="grid gap-6 md:grid-cols-2">
                        <div>
                            <x-input-label for="low_stock_threshold" :value="__('Low stock threshold')" />
                            <x-text-input id="low_stock_threshold" name="low_stock_threshold" type="number" value="{{ old('low_stock_threshold', 5) }}" class="mt-1 block w-full" />
                            <x-input-error :messages="$errors->get('low_stock_threshold')" class="mt-2" />
                        </div>
                    </div>
                    <div class="flex justify-end">
                        <x-primary-button>{{ __('Save product') }}</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
