<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Team') }}</h2>
                <p class="text-sm text-gray-600">Manage shop staff accounts and roles.</p>
            </div>
            <a href="{{ route('staff.create') }}" class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">Add Staff</a>
        </div>
    </x-slot>

    <x-flash-message />

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-3xl bg-white shadow-sm border border-slate-200">
                <div class="p-4 sm:p-6 overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">Name</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">Email</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">Role</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-600">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 bg-white">
                            @forelse($users as $user)
                                <tr>
                                    <td class="px-4 py-4 text-sm font-medium text-slate-900">{{ $user->name }}</td>
                                    <td class="px-4 py-4 text-sm text-slate-600">{{ $user->email }}</td>
                                    <td class="px-4 py-4 text-sm text-slate-600">{{ ucfirst($user->role) }}</td>
                                    <td class="px-4 py-4 text-right text-sm text-slate-600 space-x-2">
                                        <a href="{{ route('staff.edit', $user) }}" class="text-indigo-600 hover:text-indigo-500">Edit</a>
                                        <form action="{{ route('staff.destroy', $user) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-500" onclick="return confirm('Remove this staff member?')">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-6 text-center text-sm text-slate-500">No staff members added yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
