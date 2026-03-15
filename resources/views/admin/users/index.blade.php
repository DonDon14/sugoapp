<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Admin User Management
            </h2>

            <a class="inline-flex items-center rounded-md bg-gray-800 px-4 py-2 text-white hover:bg-gray-900" href="{{ route('admin.dashboard') }}">
                Back to Dashboard
            </a>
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

            <div class="grid gap-4 md:grid-cols-5">
                <a class="rounded-lg bg-white p-6 shadow-sm ring-1 {{ $selectedRole === null ? 'ring-indigo-500' : 'ring-gray-200' }}" href="{{ route('admin.users.index') }}">
                    <p class="text-sm font-medium text-gray-500">All Users</p>
                    <p class="mt-2 text-3xl font-semibold text-gray-900">{{ $roleCounts['all'] }}</p>
                </a>

                <a class="rounded-lg bg-white p-6 shadow-sm ring-1 {{ $selectedRole === 'client' ? 'ring-indigo-500' : 'ring-gray-200' }}" href="{{ route('admin.users.index', ['role' => 'client']) }}">
                    <p class="text-sm font-medium text-gray-500">Clients</p>
                    <p class="mt-2 text-3xl font-semibold text-gray-900">{{ $roleCounts['client'] }}</p>
                </a>

                <a class="rounded-lg bg-white p-6 shadow-sm ring-1 {{ $selectedRole === 'rider' ? 'ring-indigo-500' : 'ring-gray-200' }}" href="{{ route('admin.users.index', ['role' => 'rider']) }}">
                    <p class="text-sm font-medium text-gray-500">Riders</p>
                    <p class="mt-2 text-3xl font-semibold text-gray-900">{{ $roleCounts['rider'] }}</p>
                </a>

                <a class="rounded-lg bg-white p-6 shadow-sm ring-1 {{ $selectedRole === 'admin' ? 'ring-indigo-500' : 'ring-gray-200' }}" href="{{ route('admin.users.index', ['role' => 'admin']) }}">
                    <p class="text-sm font-medium text-gray-500">Admins</p>
                    <p class="mt-2 text-3xl font-semibold text-gray-900">{{ $roleCounts['admin'] }}</p>
                </a>

                <div class="rounded-lg bg-white p-6 shadow-sm ring-1 ring-gray-200">
                    <p class="text-sm font-medium text-gray-500">Suspended</p>
                    <p class="mt-2 text-3xl font-semibold text-red-600">{{ $roleCounts['banned'] }}</p>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Name</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Email</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Current Role</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Account Status</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Created</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Update Role</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Suspend / Restore</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @forelse ($users as $user)
                                <tr>
                                    <td class="px-4 py-3 text-sm text-gray-900">{{ $user->name }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-900">{{ $user->email }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-900">{{ ucfirst($user->role) }}</td>
                                    <td class="px-4 py-3 text-sm">
                                        <span class="inline-flex rounded-full px-3 py-1 text-xs font-medium {{ $user->is_banned ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' }}">
                                            {{ $user->is_banned ? 'Suspended' : 'Active' }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-900">{{ $user->created_at->format('M d, Y h:i A') }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-900">
                                        <form class="min-w-[160px]" method="POST" action="{{ route('admin.users.update-role', ['user' => $user->id, 'role' => $selectedRole]) }}">
                                            @csrf
                                            @method('PATCH')
                                            <select
                                                class="w-full rounded-md border-gray-300 text-sm shadow-sm"
                                                name="role"
                                                data-current-role="{{ $user->role }}"
                                                onchange="
                                                    const nextRole = this.value;
                                                    const currentRole = this.dataset.currentRole;
                                                    if (nextRole === currentRole) return;
                                                    if (confirm(`Change {{ $user->name }} from ${currentRole} to ${nextRole}?`)) {
                                                        this.form.submit();
                                                    } else {
                                                        this.value = currentRole;
                                                    }
                                                "
                                            >
                                                @foreach ($roles as $role)
                                                    <option value="{{ $role }}" @selected($user->role === $role)>{{ ucfirst($role) }}</option>
                                                @endforeach
                                            </select>

                                            <noscript>
                                                <button class="mt-2 inline-flex items-center justify-center rounded-md bg-indigo-600 px-3 py-2 text-white hover:bg-indigo-700" type="submit">
                                                    Save
                                                </button>
                                            </noscript>
                                        </form>
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-900">
                                        <form method="POST" action="{{ route('admin.users.toggle-ban', ['user' => $user->id, 'role' => $selectedRole]) }}">
                                            @csrf
                                            @method('PATCH')
                                            @if ($user->is_banned)
                                                <button
                                                    class="inline-flex min-w-[120px] items-center justify-center rounded-md px-3 py-2 font-medium"
                                                    style="background-color: #15803d; color: #ffffff;"
                                                    type="submit"
                                                    onclick="return confirm('Reactivate {{ $user->name }}?')"
                                                >
                                                    Reactivate
                                                </button>
                                            @else
                                                <button
                                                    class="inline-flex min-w-[120px] items-center justify-center rounded-md px-3 py-2 font-medium"
                                                    style="background-color: #dc2626; color: #ffffff;"
                                                    type="submit"
                                                    onclick="return confirm('Suspend {{ $user->name }}?')"
                                                >
                                                    Suspend
                                                </button>
                                            @endif
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="px-4 py-6 text-sm text-gray-500" colspan="7">No users found for this filter.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
