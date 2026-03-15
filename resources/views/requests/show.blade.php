<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Request #{{ $request->id }}
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Created {{ $request->created_at->format('M d, Y h:i A') }}
                </p>
            </div>

            <a class="inline-flex items-center rounded-md bg-gray-800 px-4 py-2 text-white hover:bg-gray-900" href="{{ url()->previous() }}">
                Back
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto space-y-6 sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="rounded-md bg-green-50 p-4 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            @if (auth()->user()?->role === 'client' && $request->status === 'pending' && is_null($request->rider_id) && (int) $request->client_id === (int) auth()->id())
                <div class="flex flex-wrap justify-end gap-3">
                    <a class="inline-flex items-center rounded-md bg-amber-500 px-4 py-2 text-white hover:bg-amber-600" href="{{ route('client.requests.edit', $request) }}">
                        Edit Request
                    </a>
                </div>
            @endif

            <div class="grid gap-6 md:grid-cols-3">
                <div class="rounded-lg bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-gray-500">Status</p>
                    <div class="mt-3">
                        <span class="inline-flex rounded-full px-3 py-1 text-xs font-medium {{ $statusBadgeClasses[$request->status] ?? 'bg-gray-100 text-gray-700' }}">
                            {{ ucfirst($request->status) }}
                        </span>
                    </div>
                </div>

                <div class="rounded-lg bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-gray-500">Budget</p>
                    <p class="mt-3 text-2xl font-semibold text-gray-900">PHP {{ number_format($request->item_budget, 2) }}</p>
                </div>

                <div class="rounded-lg bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-gray-500">Payment</p>
                    <p class="mt-3 text-2xl font-semibold text-gray-900">{{ $request->payment_method }}</p>
                </div>
            </div>

            <div class="grid gap-6 md:grid-cols-2">
                <div class="rounded-lg bg-white p-6 shadow-sm">
                    <h3 class="mb-4 text-lg font-semibold text-gray-900">Request Details</h3>

                    <dl class="space-y-4">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Item Details</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $request->item_details }}</dd>
                        </div>

                        <div>
                            <dt class="text-sm font-medium text-gray-500">Notes</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $request->notes ?: 'No notes provided.' }}</dd>
                        </div>

                        <div>
                            <dt class="text-sm font-medium text-gray-500">Contact Number</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $request->contact_number }}</dd>
                        </div>
                    </dl>
                </div>

                <div class="rounded-lg bg-white p-6 shadow-sm">
                    <h3 class="mb-4 text-lg font-semibold text-gray-900">Delivery Details</h3>

                    <dl class="space-y-4">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Store Location</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $request->store_location }}</dd>
                        </div>

                        <div>
                            <dt class="text-sm font-medium text-gray-500">Delivery Location</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $request->delivery_location }}</dd>
                        </div>

                        <div>
                            <dt class="text-sm font-medium text-gray-500">Delivery Fee</dt>
                            <dd class="mt-1 text-sm text-gray-900">PHP {{ number_format($request->delivery_fee, 2) }}</dd>
                        </div>
                    </dl>
                </div>
            </div>

            <div class="grid gap-6 md:grid-cols-2">
                <div class="rounded-lg bg-white p-6 shadow-sm">
                    <h3 class="mb-4 text-lg font-semibold text-gray-900">Client</h3>
                    <p class="text-sm text-gray-900">{{ $request->client->name }}</p>
                    <p class="mt-1 text-sm text-gray-500">{{ $request->client->email }}</p>
                </div>

                <div class="rounded-lg bg-white p-6 shadow-sm">
                    <h3 class="mb-4 text-lg font-semibold text-gray-900">Assigned Rider</h3>
                    @if ($request->rider)
                        <p class="text-sm text-gray-900">{{ $request->rider->name }}</p>
                        <p class="mt-1 text-sm text-gray-500">{{ $request->rider->email }}</p>
                    @else
                        <p class="text-sm text-gray-500">No rider assigned yet.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
