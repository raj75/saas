@if (session('success') || session('error'))
    <div class="mb-6 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="rounded-lg p-4 text-sm font-medium {{ session('success') ? 'bg-green-50 text-green-800' : 'bg-red-50 text-red-800' }}">
            {{ session('success') ?? session('error') }}
        </div>
    </div>
@endif
