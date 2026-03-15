<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Pasugo Request
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                @if ($errors->any())
                    <div class="mb-6 rounded-md bg-red-50 p-4 text-sm text-red-700">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('client.requests.update', $request) }}" class="space-y-6">
                    @csrf
                    @method('PATCH')

                    <p class="rounded-lg bg-gray-50 p-4 text-sm text-gray-600">
                        You can edit this request only while it is still pending and unassigned.
                    </p>

                    <div>
                        <label class="block text-sm font-medium text-gray-700" for="item_details">Item Details</label>
                        <textarea class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" id="item_details" name="item_details" required>{{ old('item_details', $request->item_details) }}</textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700" for="item_budget">Item Budget</label>
                        <input class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" id="item_budget" type="number" step="0.01" name="item_budget" value="{{ old('item_budget', $request->item_budget) }}" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700" for="store_location">Store Location</label>
                        <input class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" id="store_location" type="text" name="store_location" value="{{ old('store_location', $request->store_location) }}" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700" for="delivery_location">Delivery Location</label>
                        <input class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" id="delivery_location" type="text" name="delivery_location" value="{{ old('delivery_location', $request->delivery_location) }}" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700" for="contact_number">Contact Number</label>
                        <input class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" id="contact_number" type="text" name="contact_number" value="{{ old('contact_number', $request->contact_number) }}" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700" for="notes">Notes</label>
                        <textarea class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" id="notes" name="notes">{{ old('notes', $request->notes) }}</textarea>
                    </div>

                    <div class="flex flex-wrap items-center justify-end gap-3 border-t border-gray-200 pt-4">
                        <a class="inline-flex items-center rounded-md bg-gray-200 px-4 py-2 text-gray-800 hover:bg-gray-300" href="{{ route('requests.show', $request) }}">
                            Back
                        </a>

                        <button
                            class="inline-flex items-center rounded-md px-4 py-2 font-medium"
                            style="background-color: #4f46e5; color: #ffffff;"
                            type="submit"
                        >
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
