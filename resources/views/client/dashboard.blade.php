<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Client Dashboard
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-gray-900">
                Welcome to Sugo.
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 space-y-3">
                <div>
                    <a class="text-indigo-600 hover:text-indigo-800" href="{{ route('client.requests.create') }}">
                        Create Pasugo Request
                    </a>
                </div>

                <div>
                    <a class="text-indigo-600 hover:text-indigo-800" href="{{ route('client.requests.index') }}">
                        View My Requests
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
