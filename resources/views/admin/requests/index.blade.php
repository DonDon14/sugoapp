<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Admin Request Overview
            </h2>

            <a class="inline-flex items-center rounded-md bg-gray-800 px-4 py-2 text-white hover:bg-gray-900" href="{{ route('admin.dashboard') }}">
                Back to Dashboard
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto space-y-6 sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="GET" action="{{ route('admin.requests.index') }}" class="grid gap-4 md:grid-cols-4">
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700" for="status">Status</label>
                        <select class="block w-full rounded-md border-gray-300 shadow-sm" id="status" name="status">
                            <option value="">All statuses</option>
                            @foreach ($availableStatuses as $status)
                                <option value="{{ $status }}" @selected($selectedStatus === $status)>{{ ucfirst($status) }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700" for="assignment">Assignment</label>
                        <select class="block w-full rounded-md border-gray-300 shadow-sm" id="assignment" name="assignment">
                            <option value="">All requests</option>
                            <option value="assigned" @selected($selectedAssignment === 'assigned')>Assigned</option>
                            <option value="unassigned" @selected($selectedAssignment === 'unassigned')>Unassigned</option>
                        </select>
                    </div>

                    <div class="flex items-end gap-3 md:col-span-2">
                        <button class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-white hover:bg-indigo-700" type="submit">
                            Apply Filters
                        </button>

                        <a class="inline-flex items-center rounded-md bg-gray-200 px-4 py-2 text-gray-800 hover:bg-gray-300" href="{{ route('admin.requests.index') }}">
                            Reset
                        </a>
                    </div>
                </form>
            </div>

            <div class="rounded-lg bg-white p-6 shadow-sm">
                <p class="text-sm font-medium text-gray-500">Matching Requests</p>
                <p class="mt-2 text-3xl font-semibold text-gray-900">{{ $requests->count() }}</p>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">ID</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Client</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Rider</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Item Details</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Budget</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Payment</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Status</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Created</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @forelse ($requests as $request)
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
                                    <td class="px-4 py-3 text-sm text-gray-900">PHP {{ number_format($request->item_budget, 2) }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-900">{{ $request->payment_method }}</td>
                                    <td class="px-4 py-3 text-sm">
                                        <span class="inline-flex rounded-full px-3 py-1 text-xs font-medium {{ $statusBadgeClasses[$request->status] ?? 'bg-gray-100 text-gray-700' }}">
                                            {{ ucfirst($request->status) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-900">{{ $request->created_at->format('M d, Y h:i A') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="px-4 py-6 text-sm text-gray-500" colspan="8">No requests found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
