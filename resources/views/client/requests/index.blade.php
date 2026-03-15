<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                My Pasugo Requests
            </h2>

            <a class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-white hover:bg-indigo-700" href="{{ route('client.requests.create') }}">
                Create New Request
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                @if (session('success'))
                    <div class="mb-6 rounded-md bg-green-50 p-4 text-sm text-green-700">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-6 rounded-md bg-red-50 p-4 text-sm text-red-700">
                        {{ session('error') }}
                    </div>
                @endif

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">ID</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Item Details</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Budget</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Store</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Delivery Location</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Status</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Assigned Rider</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Payment</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Action</th>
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
                                    <td class="px-4 py-3 text-sm text-gray-900">
                                        <a class="text-indigo-600 hover:text-indigo-800" href="{{ route('requests.show', $request) }}">
                                            {{ $request->item_details }}
                                        </a>
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-900">{{ $request->item_budget }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-900">{{ $request->store_location }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-900">{{ $request->delivery_location }}</td>
                                    <td class="px-4 py-3 text-sm">
                                        <span class="inline-flex rounded-full px-3 py-1 text-xs font-medium {{ $statusBadgeClasses[$request->status] ?? 'bg-gray-100 text-gray-700' }}">
                                            {{ ucfirst($request->status) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-900">
                                        {{ $request->rider?->name ?? 'Waiting for rider' }}
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-900">
                                        {{ $request->payment_method }}
                                        @if ($request->rider)
                                            <div class="mt-1 text-xs text-gray-500">
                                                Rider has accepted this request.
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-900">
                                        @if ($request->status === 'pending' && is_null($request->rider_id))
                                            <div class="flex flex-wrap gap-2">
                                                <a class="inline-flex items-center rounded-md bg-amber-500 px-3 py-2 text-white hover:bg-amber-600" href="{{ route('client.requests.edit', $request) }}">
                                                    Edit
                                                </a>

                                                <form method="POST" action="{{ route('client.requests.cancel', $request) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button
                                                        class="inline-flex items-center rounded-md bg-red-600 px-3 py-2 text-white hover:bg-red-700"
                                                        type="submit"
                                                        onclick="return confirm('Cancel this request?')"
                                                    >
                                                        Cancel
                                                    </button>
                                                </form>
                                            </div>
                                        @else
                                            <span class="text-xs text-gray-500">No action available</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="px-4 py-6 text-sm text-gray-500" colspan="9">No requests found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
