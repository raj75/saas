<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Shop Settings') }}</h2>
                <p class="text-sm text-gray-600">Configure tax and inventory thresholds for your store.</p>
            </div>
            <a href="{{ route('dashboard') }}" class="inline-flex items-center rounded-md bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-200">Back to dashboard</a>
        </div>
    </x-slot>

    <x-flash-message />

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="rounded-3xl bg-white shadow-sm border border-slate-200 p-6">
                <form action="{{ route('settings.update') }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')
                    <div>
                        <x-input-label for="tax_rate" :value="__('Tax Rate (%)')" />
                        <x-text-input id="tax_rate" name="tax_rate" type="number" step="0.01" value="{{ old('tax_rate', $setting->tax_rate ?? 10) }}" class="mt-1 block w-full" required />
                        <x-input-error :messages="$errors->get('tax_rate')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="low_stock_threshold" :value="__('Low Stock Threshold')" />
                        <x-text-input id="low_stock_threshold" name="low_stock_threshold" type="number" value="{{ old('low_stock_threshold', $setting->low_stock_threshold ?? 5) }}" class="mt-1 block w-full" required />
                        <x-input-error :messages="$errors->get('low_stock_threshold')" class="mt-2" />
                    </div>
                    <div class="flex justify-end">
                        <x-primary-button>{{ __('Save settings') }}</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
