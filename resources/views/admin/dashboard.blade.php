<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Admin Dashboard
            </h2>

            <div class="flex gap-3">
                <a class="inline-flex items-center rounded-md bg-gray-800 px-4 py-2 text-white hover:bg-gray-900" href="{{ route('admin.users.index') }}">
                    Manage Users
                </a>

                <a class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-white hover:bg-indigo-700" href="{{ route('admin.requests.index') }}">
                    View All Requests
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto space-y-6 sm:px-6 lg:px-8">
            <div class="grid gap-4 md:grid-cols-4">
                <div class="rounded-lg bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-gray-500">Total Requests</p>
                    <p class="mt-2 text-3xl font-semibold text-gray-900">{{ $requestCounts['total'] }}</p>
                </div>

                <div class="rounded-lg bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-gray-500">Pending</p>
                    <p class="mt-2 text-3xl font-semibold text-amber-600">{{ $requestCounts['pending'] }}</p>
                </div>

                <div class="rounded-lg bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-gray-500">Active</p>
                    <p class="mt-2 text-3xl font-semibold text-sky-600">{{ $requestCounts['active'] }}</p>
                </div>

                <div class="rounded-lg bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-gray-500">Completed</p>
                    <p class="mt-2 text-3xl font-semibold text-green-600">{{ $requestCounts['completed'] }}</p>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="mb-4 text-lg font-semibold text-gray-900">Recent Requests</h3>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">ID</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Client</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Assigned Rider</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Item</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Status</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Created</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @forelse ($recentRequests as $request)
                                <tr>
                                    <td class="px-4 py-3 text-sm text-gray-900">
                                        <a class="text-indigo-600 hover:text-indigo-800" href="{{ route('requests.show', $request) }}">
                                            #{{ $request->id }}
                                        </a>
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-900">{{ $request->client->name }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-900">{{ $request->rider?->name ?? 'Unassigned' }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-900">
                                        <a class="text-indigo-600 hover:text-indigo-800" href="{{ route('requests.show', $request) }}">
                                            {{ $request->item_details }}
                                        </a>
                                    </td>
                                    <td class="px-4 py-3 text-sm">
                                        <span class="inline-flex rounded-full px-3 py-1 text-xs font-medium {{ $statusBadgeClasses[$request->status] ?? 'bg-gray-100 text-gray-700' }}">
                                            {{ ucfirst($request->status) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-900">{{ $request->created_at->format('M d, Y h:i A') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="px-4 py-6 text-sm text-gray-500" colspan="6">No requests found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
