<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Rider Dashboard
            </h2>

            <span class="text-sm text-gray-500">
                Available jobs: {{ $availableRequests->count() }}
            </span>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto space-y-6 sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="rounded-md bg-green-50 p-4 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="rounded-md bg-red-50 p-4 text-sm text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="mb-4 text-lg font-semibold text-gray-900">Pending Requests</h3>

                <div class="space-y-4">
                    @forelse ($availableRequests as $request)
                        <div class="rounded-lg border border-gray-200 p-5">
                            <div class="grid gap-3 md:grid-cols-2">
                                <div>
                                    <p class="text-sm font-medium text-gray-500">Client</p>
                                    <p class="text-sm text-gray-900">{{ $request->client->name }}</p>
                                </div>

                                <div>
                                    <p class="text-sm font-medium text-gray-500">Budget</p>
                                    <p class="text-sm text-gray-900">PHP {{ number_format($request->item_budget, 2) }}</p>
                                </div>

                                <div class="md:col-span-2">
                                    <p class="text-sm font-medium text-gray-500">Item Details</p>
                                    <p class="text-sm text-gray-900">
                                        <a class="text-indigo-600 hover:text-indigo-800" href="{{ route('requests.show', $request) }}">
                                            {{ $request->item_details }}
                                        </a>
                                    </p>
                                </div>

                                <div>
                                    <p class="text-sm font-medium text-gray-500">Pickup</p>
                                    <p class="text-sm text-gray-900">{{ $request->store_location }}</p>
                                </div>

                                <div>
                                    <p class="text-sm font-medium text-gray-500">Dropoff</p>
                                    <p class="text-sm text-gray-900">{{ $request->delivery_location }}</p>
                                </div>
                            </div>

                            <div class="mt-4 flex items-center justify-between">
                                <div class="text-sm text-gray-500">
                                    Payment: {{ $request->payment_method }}
                                </div>

                                <form method="POST" action="{{ route('rider.requests.accept', $request) }}">
                                    @csrf
                                    <button class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-white hover:bg-indigo-700" type="submit">
                                        Accept Job
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="rounded-lg border border-dashed border-gray-300 p-6 text-sm text-gray-500">
                            No pending requests available right now.
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="mb-4 text-lg font-semibold text-gray-900">My Accepted Jobs</h3>

                <div class="space-y-4">
                    @forelse ($acceptedRequests as $request)
                        <div class="rounded-lg border border-gray-200 p-5">
                            <div class="grid gap-3 md:grid-cols-2">
                                <div>
                                    <p class="text-sm font-medium text-gray-500">Client</p>
                                    <p class="text-sm text-gray-900">{{ $request->client->name }}</p>
                                </div>

                                <div>
                                    <p class="text-sm font-medium text-gray-500">Status</p>
                                    <p class="text-sm text-gray-900">{{ ucfirst($request->status) }}</p>
                                </div>

                                <div class="md:col-span-2">
                                    <p class="text-sm font-medium text-gray-500">Item Details</p>
                                    <p class="text-sm text-gray-900">
                                        <a class="text-indigo-600 hover:text-indigo-800" href="{{ route('requests.show', $request) }}">
                                            {{ $request->item_details }}
                                        </a>
                                    </p>
                                </div>

                                <div>
                                    <p class="text-sm font-medium text-gray-500">Pickup</p>
                                    <p class="text-sm text-gray-900">{{ $request->store_location }}</p>
                                </div>

                                <div>
                                    <p class="text-sm font-medium text-gray-500">Dropoff</p>
                                    <p class="text-sm text-gray-900">{{ $request->delivery_location }}</p>
                                </div>
                            </div>

                            <div class="mt-4 flex flex-wrap gap-2">
                                @if ($request->status === 'accepted')
                                    <form method="POST" action="{{ route('rider.requests.update-status', $request) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="purchased">
                                        <button class="inline-flex items-center rounded-md bg-amber-500 px-4 py-2 text-white hover:bg-amber-600" type="submit">
                                            Mark as Purchased
                                        </button>
                                    </form>
                                @endif

                                @if ($request->status === 'purchased')
                                    <form method="POST" action="{{ route('rider.requests.update-status', $request) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="delivering">
                                        <button class="inline-flex items-center rounded-md bg-sky-600 px-4 py-2 text-white hover:bg-sky-700" type="submit">
                                            Start Delivery
                                        </button>
                                    </form>
                                @endif

                                @if ($request->status === 'delivering')
                                    <form method="POST" action="{{ route('rider.requests.update-status', $request) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="completed">
                                        <button class="inline-flex items-center rounded-md bg-green-600 px-4 py-2 text-white hover:bg-green-700" type="submit">
                                            Mark as Completed
                                        </button>
                                    </form>
                                @endif

                                @if (in_array($request->status, ['accepted', 'purchased', 'delivering'], true))
                                    <form method="POST" action="{{ route('rider.requests.update-status', $request) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="cancelled">
                                        <button class="inline-flex items-center rounded-md bg-red-600 px-4 py-2 text-white hover:bg-red-700" type="submit">
                                            Cancel Job
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="rounded-lg border border-dashed border-gray-300 p-6 text-sm text-gray-500">
                            You have not accepted any jobs yet.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
