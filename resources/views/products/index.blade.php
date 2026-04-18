<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Products') }}</h2>
                <p class="text-sm text-gray-600">Manage your shop inventory and stock levels.</p>
            </div>
            <a href="{{ route('products.create') }}" class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">Add Product</a>
        </div>
    </x-slot>

    <x-flash-message />

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-3xl bg-white shadow-sm border border-slate-200">
                <div class="p-4 sm:p-6">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">Name</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">SKU</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">Category</th>
                                    <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-600">Stock</th>
                                    <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-600">Price</th>
                                    <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-600">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200 bg-white">
                                @forelse($products as $product)
                                    <tr>
                                        <td class="whitespace-nowrap px-4 py-4 text-sm text-slate-900">{{ $product->name }}</td>
                                        <td class="whitespace-nowrap px-4 py-4 text-sm text-slate-600">{{ $product->sku }}</td>
                                        <td class="whitespace-nowrap px-4 py-4 text-sm text-slate-600">{{ $product->category ?? 'Uncategorized' }}</td>
                                        <td class="whitespace-nowrap px-4 py-4 text-right text-sm text-slate-900">{{ $product->stock_quantity }}</td>
                                        <td class="whitespace-nowrap px-4 py-4 text-right text-sm text-slate-900">₦{{ number_format($product->price, 2) }}</td>
                                        <td class="whitespace-nowrap px-4 py-4 text-right text-sm text-slate-600 space-x-2">
                                            <a href="{{ route('products.edit', $product) }}" class="text-indigo-600 hover:text-indigo-500">Edit</a>
                                            <form action="{{ route('products.destroy', $product) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-500" onclick="return confirm('Remove this product?')">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-4 py-6 text-center text-sm text-slate-500">No products found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">{{ $products->links() }}</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
